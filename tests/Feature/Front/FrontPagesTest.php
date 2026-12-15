<?php

namespace Tests\Feature\Front;

use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Smoke test for the public (front-end) pages against the real local legacy DB (DB_* from .env, or TEST_MYSQL_DATABASE).
 *
 * A manual transaction (begun AFTER the mysql connection is configured) wraps
 * each test and is rolled back in tearDown, so the page_views inserts the front
 * controllers perform never pollute the database.
 */
class FrontPagesTest extends TestCase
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

    /** @return array<int, array<int, string>> */
    public static function publicUrls(): array
    {
        return array_map(fn ($u) => [$u], [
            '/', '/contact-us', '/about-us', '/faq', '/blog', '/blog-listing',
            '/apca-programs', '/gallery', '/apca-alumni', '/chef-educators',
            '/international-paid-internship', '/academy-resource',
            '/message-from-founder', '/terms-and-conditions',
            '/bangalore', '/gurgaon', '/mumbai', '/delhi',
        ]);
    }

    #[DataProvider('publicUrls')]
    public function test_public_page_renders(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_course_detail_renders(): void
    {
        $slug = DB::table('courses')->where('status', 1)->where('slug', '<>', '')->value('slug');

        if ($slug) {
            $this->get('/course/'.$slug)->assertOk();
        }
    }

    public function test_blog_detail_renders(): void
    {
        $slug = DB::table('tbl_blog')->where('status', 1)->where('slug', '<>', '')->value('slug');

        if ($slug) {
            $this->get('/blog/'.$slug)->assertOk();
        }
    }

    public function test_hidden_blog_post_is_not_reachable_by_url(): void
    {
        $slug = 'hidden-post-'.uniqid();
        DB::table('tbl_blog')->insert(['uniqueid' => $slug, 'title' => 'Hidden post', 'slug' => $slug, 'status' => 0]);

        $this->get('/blog/'.$slug)->assertNotFound();

        DB::table('tbl_blog')->where('slug', $slug)->update(['status' => 1]);

        $this->get('/blog/'.$slug)->assertOk();
    }

    public function test_old_courses_mockup_redirects_to_programs(): void
    {
        $this->get('/courses')->assertStatus(301)->assertRedirect('/apca-programs');
        $this->get('/sitemap.xml')->assertDontSee('/courses</loc>', false);
    }

    public function test_cookie_banner_and_privacy_policy(): void
    {
        config(['tracking.gtm_id' => 'GTM-TEST123']);
        $page = $this->get('/privacy-policy')->assertOk()
            ->assertSee('id="ccBanner"', false)->assertSee('data-cc-open', false)
            ->assertSee('Digital Personal Data Protection Act, 2023')
            ->assertDontSee('Personal Data Protection Act 2010');

        // The tag ID is only handed to the consent script; no tag is on the page before consent.
        $page->assertSee('GTM-TEST123')->assertDontSee('gtm.js?id=GTM', false)->assertDontSee('ns.html', false);
    }

    public function test_old_flyer_and_intake_pages_redirect_to_academy_resource(): void
    {
        foreach (['/program-flyers', '/academic-intake-calendar'] as $old) {
            $this->get($old)->assertStatus(301)->assertRedirect('/academy-resource');
        }

        $this->get('/sitemap.xml')->assertOk()->assertDontSee('program-flyers')->assertDontSee('academic-intake-calendar');
    }

    public function test_footer_has_admission_and_pay_now_links(): void
    {
        $this->get('/faq')->assertOk()->assertSee('/admission">Admission</a>', false)->assertSee('/pay-now">Pay Now</a>', false)
            ->assertSee('/career.html">Job Opportunities</a>', false);
    }
}
