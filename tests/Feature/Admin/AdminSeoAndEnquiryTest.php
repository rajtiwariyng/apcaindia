<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\SeoController;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Admin SEO screen (tbl_seo) and the enquiry list's Form/Question columns (2026-12-07).
 * Runs against the local DB from .env inside a rolled-back transaction.
 */
class AdminSeoAndEnquiryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useLocalMysqlDatabase();
        DB::connection('mysql')->beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::connection('mysql')->rollBack();
        parent::tearDown();
    }

    private function asAdmin(): static
    {
        return $this->withSession(['sessionadmin' => ['userid' => 1, 'name' => 'Test Admin', 'email' => 'test@example.com']]);
    }

    public function test_slug_is_normalised_to_the_header_lookup_key(): void
    {
        $this->assertSame('/', SeoController::normaliseSlug(''));
        $this->assertSame('/', SeoController::normaliseSlug('https://www.apcaindia.com/'));
        $this->assertSame('faq', SeoController::normaliseSlug('/faq/'));
        $this->assertSame('course/x', SeoController::normaliseSlug('https://demo.karmatech.in/course/x?utm=1'));
        $this->assertNull(SeoController::normaliseSlug('a/b/c'));
    }

    public function test_seo_screens_require_login(): void
    {
        $this->get('/admin/seo/listing')->assertRedirect('/admin-login');
        $this->get('/admin/seo/create')->assertRedirect('/admin-login');
    }

    public function test_listing_and_forms_render(): void
    {
        $id = DB::table('tbl_seo')->value('id');
        $this->asAdmin()->get('/admin/seo/listing')->assertOk()->assertSee('<h1 class="info-box-text">SEO', false);
        $this->asAdmin()->get('/admin/seo/create')->assertOk();
        $this->asAdmin()->get('/admin/seo/create/'.$id)->assertOk();
        $this->asAdmin()->get('/admin/seo/create/999999999')->assertNotFound();
    }

    public function test_create_then_update_changes_the_page_title(): void
    {
        $slug = 'test-seo-page-'.uniqid();

        $this->asAdmin()->post('/admin/seo/addupdate', [
            'url_slug' => 'https://www.apcaindia.com/'.$slug.'/', 'seo_title' => 'First title', 'seo_desc' => 'First description',
        ])->assertJson(['status' => '200']);

        $row = DB::table('tbl_seo')->where('url_slug', $slug)->first();
        $this->assertNotNull($row);
        $this->assertSame('First title', $row->seo_title);

        // a second entry for the same page is refused
        $this->asAdmin()->post('/admin/seo/addupdate', ['url_slug' => $slug, 'seo_title' => 'Dup'])->assertJson(['status' => '401']);

        $this->asAdmin()->post('/admin/seo/addupdate', [
            'id' => $row->id, 'url_slug' => $slug, 'seo_title' => 'Second title', 'seo_desc' => '',
        ])->assertJson(['status' => '200']);
        $this->assertSame('Second title', DB::table('tbl_seo')->where('id', $row->id)->value('seo_title'));

        // a title is required; deeper paths are refused
        $this->asAdmin()->post('/admin/seo/addupdate', ['url_slug' => $slug.'-2', 'seo_title' => ''])->assertJson(['status' => '401']);
        $this->asAdmin()->post('/admin/seo/addupdate', ['url_slug' => 'a/b/c', 'seo_title' => 'x'])->assertJson(['status' => '401']);

        // the column is latin1: ’ and – save, ₹ / emoji get a clear message instead of a DB error
        $this->asAdmin()->post('/admin/seo/addupdate', ['id' => $row->id, 'url_slug' => $slug, 'seo_title' => 'Chef’s course – 2026'])->assertJson(['status' => '200']);
        $this->assertSame('Chef’s course – 2026', DB::table('tbl_seo')->where('id', $row->id)->value('seo_title'));
        $this->asAdmin()->post('/admin/seo/addupdate', ['id' => $row->id, 'url_slug' => $slug, 'seo_title' => 'Fees ₹ 5000'])
            ->assertJson(['status' => '401'])->assertJsonFragment(['msg' => 'The title contains characters that cannot be saved: ₹ Please remove or replace them (e.g. write "Rs." instead of ₹).']);
    }

    public function test_existing_page_title_comes_from_the_admin_entry(): void
    {
        DB::table('tbl_seo')->where('url_slug', 'faq')->update(['seo_title' => 'Admin edited FAQ title']);
        $this->get('/faq')->assertOk()->assertSee('<title>Admin edited FAQ title</title>', false);
    }

    public function test_enquiry_list_shows_form_and_question_and_escapes_visitor_input(): void
    {
        DB::table('contactus')->insert([
            'full_name' => '<script>alert(1)</script>Test Visitor', 'email' => 'visitor@example.com', 'mobile' => '9999999999',
            'program' => 'Test Program', 'questions' => 'Do you offer hostel?', 'page_name' => 'Campus Tour',
            'privacy' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        foreach (['/admin/contactus', '/admin/contact-download'] as $url) {
            $this->asAdmin()->get($url)->assertOk()
                ->assertSee('Form / Page')->assertSee('Campus Tour')->assertSee('Do you offer hostel?')
                ->assertDontSee('<script>alert(1)</script>', false)
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;Test Visitor', false);
        }
    }

    public function test_enquiry_filters_apply_to_list_and_download(): void
    {
        $tag = 'Filter'.uniqid();
        $rows = [
            ['full_name' => $tag.' Recent', 'page_name' => $tag.' Form A', 'created_at' => now()->subDay()],
            ['full_name' => $tag.' Older', 'page_name' => $tag.' Form B', 'created_at' => now()->subDays(40)],
        ];
        foreach ($rows as $r) {
            DB::table('contactus')->insert($r + ['email' => 'filter@example.com', 'mobile' => '9999999999', 'program' => 'Test Program',
                'questions' => 'Test question', 'privacy' => 1, 'updated_at' => now()]);
        }

        $this->asAdmin()->get('/admin/contactus')->assertOk()->assertSee('Enquiries / Leads')->assertSee($tag.' Form A (1)');
        $this->asAdmin()->get('/admin/contactus?search='.$tag)->assertOk()
            ->assertSee($tag.' Recent')->assertSee($tag.' Older')->assertSee('badge-new', false);
        $this->asAdmin()->get('/admin/contactus?search='.$tag.'&form='.urlencode($tag.' Form B'))->assertOk()
            ->assertSee($tag.' Older')->assertDontSee($tag.' Recent');
        $from = now()->subDays(10)->format('Y-m-d');
        $this->asAdmin()->get('/admin/contactus?search='.$tag.'&from='.$from)->assertOk()
            ->assertSee($tag.' Recent')->assertDontSee($tag.' Older')
            ->assertSee('/admin/contact-download?search='.$tag.'&amp;from='.$from, false);
        $this->asAdmin()->get('/admin/contact-download?search='.$tag.'&from='.$from)->assertOk()
            ->assertSee($tag.' Recent')->assertDontSee($tag.' Older');
        $this->asAdmin()->get('/admin/contactus?from=not-a-date&search='.$tag)->assertOk()->assertSee($tag.' Older');
    }

    public function test_dashboard_shows_leads_visits_and_content(): void
    {
        $this->asAdmin()->get('/admin/dashboard')->assertOk()
            ->assertSee('New enquiries')->assertSee('Enquiries per week')->assertSee('Latest enquiries')
            ->assertSee('Top pages')->assertSee('Website content')
            ->assertDontSee('chart.min.js'); // no external chart library any more
    }
}
