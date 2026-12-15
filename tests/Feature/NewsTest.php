<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * News & Events (tbl_news, 2026-12-07): admin CRUD and the public /news pages.
 * Local DB from .env inside a rolled-back transaction; uploaded test files are deleted afterwards.
 */
class NewsTest extends TestCase
{
    private array $createdFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->useLocalMysqlDatabase();
        if (! DB::getSchemaBuilder()->hasTable('tbl_news')) {
            $this->markTestSkipped('tbl_news missing: run database/schema/2026-12-07_create_tbl_news.sql');
        }
        DB::connection('mysql')->beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::connection('mysql')->rollBack();
        foreach ($this->createdFiles as $file) {
            @unlink($file);
        }
        parent::tearDown();
    }

    private function asAdmin(): static
    {
        return $this->withSession(['sessionadmin' => ['userid' => 1, 'name' => 'Test Admin', 'email' => 'test@example.com']]);
    }

    private function insertNews(array $values): object
    {
        $values += ['uniqueid' => uniqid('t'), 'category' => 'Events', 'news_date' => '2026-01-15', 'status' => 1, 'created_at' => now()];
        DB::table('tbl_news')->insert($values);

        return DB::table('tbl_news')->where('slug', $values['slug'])->first();
    }

    public function test_admin_screens_need_login_and_render(): void
    {
        $this->get('/admin/news/listing')->assertRedirect('/admin-login');
        $this->post('/admin/news/addupdate', ['title' => 'x'])->assertRedirect('/admin-login');
        $this->asAdmin()->get('/admin/news/listing')->assertOk()->assertSee('News &amp; Events', false);
        $this->asAdmin()->get('/admin/news/create')->assertOk()->assertSee('In the News');
        $row = $this->insertNews(['title' => 'Test open day', 'slug' => 'test-open-day-'.uniqid(), 'description' => '<p>Text</p>']);
        $this->asAdmin()->get('/admin/news/create/'.$row->uniqueid)->assertOk()->assertSee('Test open day');
        $this->asAdmin()->get('/admin/news/create/no-such-id')->assertNotFound();
    }

    public function test_admin_creates_press_item_and_event_with_image(): void
    {
        // press item: external link, no image, no description needed
        $this->asAdmin()->post('/admin/news/addupdate', [
            'title' => 'Test press mention', 'slug' => '', 'category' => 'In the News', 'source' => 'Test Daily',
            'external_url' => 'https://example.com/article', 'news_date' => '2026-02-01', 'status' => '1',
        ])->assertJson(['status' => '200']);
        $press = DB::table('tbl_news')->where('title', 'Test press mention')->first();
        $this->assertSame('test-press-mention', $press->slug);
        $this->assertSame('Test Daily', $press->source);

        // same title again -> unique slug
        $this->asAdmin()->post('/admin/news/addupdate', [
            'title' => 'Test press mention', 'category' => 'In the News', 'external_url' => 'https://example.com/b', 'news_date' => '2026-02-01', 'status' => '1',
        ])->assertJson(['status' => '200', 'slug' => 'test-press-mention-2']);

        // own-page item needs a description; bad link and bad category are refused
        $base = ['title' => 'Test workshop', 'category' => 'Events', 'news_date' => '2026-02-02', 'status' => '1'];
        $this->asAdmin()->post('/admin/news/addupdate', $base)->assertJson(['status' => '401']);
        $this->asAdmin()->post('/admin/news/addupdate', $base + ['external_url' => 'javascript:alert(1)'])->assertJson(['status' => '401']);
        $this->asAdmin()->post('/admin/news/addupdate', ['category' => 'Gossip'] + $base + ['description' => '<p>x</p>'])->assertJson(['status' => '401']);

        $this->asAdmin()->post('/admin/news/addupdate', $base + [
            'description' => '<p>Students baked bread.</p>', 'image' => UploadedFile::fake()->image('workshop.jpg', 800, 500),
        ])->assertJson(['status' => '200']);
        $event = DB::table('tbl_news')->where('title', 'Test workshop')->first();
        $this->createdFiles[] = public_path('assets/upload/news/'.$event->image);
        $this->assertFileExists(public_path('assets/upload/news/'.$event->image));

        // edit keeps the image when none is sent
        $this->asAdmin()->post('/admin/news/addupdate', ['uniqueid' => $event->uniqueid, 'slug' => $event->slug, 'description' => '<p>Updated</p>'] + $base)
            ->assertJson(['status' => '200']);
        $this->assertSame($event->image, DB::table('tbl_news')->where('id', $event->id)->value('image'));

        // status toggle + delete (guarded by table name)
        $this->asAdmin()->post('/admin/news_status', ['id' => $event->uniqueid, 'status' => '0'])->assertOk();
        $this->assertSame(0, (int) DB::table('tbl_news')->where('id', $event->id)->value('status'));
        $this->asAdmin()->post('/admin/deletenews', ['useridd' => $event->uniqueid, 'table' => 'tbl_blog', 'colmn' => 'uniqueid'])->assertJson(['status' => '401']);
        $this->asAdmin()->post('/admin/deletenews', ['useridd' => $event->uniqueid, 'table' => 'tbl_news', 'colmn' => 'uniqueid'])->assertJson(['status' => '200']);
        $this->assertFalse(DB::table('tbl_news')->where('id', $event->id)->exists());
    }

    public function test_public_pages_show_only_published_items(): void
    {
        $slug = 'test-graduation-'.uniqid();
        $this->insertNews(['title' => 'Test graduation evening', 'slug' => $slug, 'short_desc' => 'A <b>short</b> summary', 'description' => '<p>Full story</p>']);
        $this->insertNews(['title' => 'Test hidden draft', 'slug' => 'test-draft-'.uniqid(), 'description' => '<p>x</p>', 'status' => 0]);
        $press = $this->insertNews(['title' => 'Test newspaper story', 'slug' => 'test-paper-'.uniqid(), 'category' => 'In the News', 'source' => 'Test Times', 'external_url' => 'https://example.com/story']);

        $this->get('/news')->assertOk()
            ->assertSee('Test graduation evening')->assertSee('Test newspaper story')->assertSee('Test Times')
            ->assertSee('href="https://example.com/story"', false)
            ->assertSee('A &lt;b&gt;short&lt;/b&gt; summary', false) // short text is escaped
            ->assertDontSee('Test hidden draft');

        $this->get('/news/'.$slug)->assertOk()->assertSee('<h1 class="page-h1 blog-detail-title">Test graduation evening</h1>', false)
            ->assertSee('<title>Test graduation evening | APCA India</title>', false)->assertSee('Full story');
        $this->get('/news/'.$press->slug)->assertRedirect('https://example.com/story');
        $this->get('/news/no-such-news-item')->assertNotFound();
        $this->get('/news-details')->assertRedirect('/news');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/news/'.$slug)->assertDontSee('/news/'.$press->slug);
    }

    public function test_newsletter_page_lists_published_issues_inline(): void
    {
        $slug = 'test-newsletter-'.uniqid();
        $this->insertNews(['title' => 'Test Newsletter', 'slug' => $slug, 'category' => 'Newsletter', 'news_date' => '2031-03-01',
            'external_url' => 'https://example.com/test-newsletter.pdf']);
        $hidden = $this->insertNews(['title' => 'Hidden Newsletter', 'slug' => 'hidden-newsletter-'.uniqid(), 'category' => 'Newsletter',
            'news_date' => '2031-04-01', 'external_url' => 'https://example.com/hidden.pdf', 'status' => 0]);

        $this->get('/newsletter')->assertOk()
            ->assertSee('March 2031')
            ->assertSee('id="'.$slug.'"', false)
            ->assertSee('src="https://example.com/test-newsletter.pdf#', false)
            ->assertDontSee('April 2031')
            ->assertDontSee($hidden->slug);
        $this->get('/news')->assertSee(url('newsletter').'#'.$slug, false);
        $this->get('/newsletter.html')->assertOk(); // kept as-is, no redirect (2026-12-15)
        $this->get('/sitemap.xml')->assertSee('/newsletter.html</loc>', false);
    }
}
