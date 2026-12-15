<?php

namespace Tests\Feature\Front;

use Tests\TestCase;

/**
 * Old WordPress blog URLs -> new URLs (config/redirects.php). No database needed: redirects are routes.
 */
class RedirectsTest extends TestCase
{
    public function test_changed_blog_slugs_redirect_permanently_to_the_new_slug(): void
    {
        $map = config('redirects.blog_slugs');
        $this->assertCount(13, $map);

        foreach ($map as $old => $new) {
            $this->get('/blog/'.$old)->assertStatus(301)->assertRedirect('/blog/'.$new);
        }
    }

    public function test_old_blog_listing_urls_redirect_to_the_blog_index(): void
    {
        foreach (['/blog/category/uncategorized', '/blog/author/admin', '/blog/page/2', '/blog/page/16', '/blog/tag/baking', '/blog/category/a/b'] as $url) {
            $this->get($url)->assertStatus(301)->assertRedirect('/blog');
        }
    }

    public function test_old_static_html_pages_redirect_permanently(): void
    {
        $map = config('redirects.html_pages');
        // 69 in the live sitemap (2026-12-07) + 7 found by the 2026-12-14 crawl; 30 of them are now served as-is (html_pages_kept)
        $this->assertCount(76, $map + config('redirects.html_pages_kept'));
        $this->assertCount(46, $map);

        foreach ($map as $old => $target) {
            $this->get('/'.$old)->assertStatus(301)->assertRedirect($target);
        }
    }

    public function test_html_redirect_targets_exist(): void
    {
        $this->useLocalMysqlDatabase();
        \Illuminate\Support\Facades\DB::connection('mysql')->beginTransaction(); // pages record views

        try {
            foreach (array_unique(config('redirects.html_pages')) as $target) {
                if (str_starts_with($target, '/')) {
                    $this->get($target)->assertOk();
                }
            }
        } finally {
            \Illuminate\Support\Facades\DB::connection('mysql')->rollBack();
        }
    }

    public function test_kept_html_urls_are_served_as_is_with_the_html_canonical(): void
    {
        $this->useLocalMysqlDatabase();
        \Illuminate\Support\Facades\DB::connection('mysql')->beginTransaction(); // pages record views

        try {
            $kept = config('redirects.html_pages_kept');
            $this->assertCount(30, $kept);

            foreach ($kept as $old => $target) {
                $page = $this->get('/'.$old);
                $page->assertOk()->assertSee('<link rel="canonical" href="'.url('/'.$old).'">', false);
                $this->assertSame(
                    $this->title($this->get($target)->getContent()),
                    $this->title($page->getContent()),
                    "$old must show the same SEO title as $target"
                );
                $this->head('/'.$old)->assertOk();
            }

            // the clean URL of a kept page points its canonical to the .html URL (first .html listed wins)
            $this->get('/bangalore')->assertSee('<link rel="canonical" href="'.url('/bangalore.html').'">', false);
            $this->get('/course/advanced-diploma-in-culinary-arts')->assertSee('<link rel="canonical" href="'.url('/culinary-full-time.html').'">', false);
            $this->get('/bangalore.html?utm_source=x')->assertOk();
            $this->get('/degree-program.html')->assertStatus(301)->assertRedirect('/bachelor-degree.html');

            $sitemap = $this->get('/sitemap.xml')->getContent();
            $this->assertStringContainsString('/bangalore.html</loc>', $sitemap);
            $this->assertStringNotContainsString('/bangalore</loc>', $sitemap);
        } finally {
            \Illuminate\Support\Facades\DB::connection('mysql')->rollBack();
        }
    }

    public function test_blog_urls_work_with_and_without_the_live_trailing_slash(): void
    {
        $this->useLocalMysqlDatabase();
        \Illuminate\Support\Facades\DB::connection('mysql')->beginTransaction();

        try {
            $slug = \Illuminate\Support\Facades\DB::table('tbl_blog')->where('status', 1)->value('slug');
            $this->assertNotNull($slug);

            $this->get('/blog/'.$slug.'/')->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog/'.$slug).'/">', false);
            $this->get('/blog/'.$slug)->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog/'.$slug).'/">', false);
            $this->get('/blog/')->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog').'/">', false);
            $this->assertStringContainsString('/blog/'.$slug.'/</loc>', $this->get('/sitemap.xml')->getContent());
        } finally {
            \Illuminate\Support\Facades\DB::connection('mysql')->rollBack();
        }
    }

    private function title(string $html): string
    {
        preg_match('~<title>(.*?)</title>~s', $html, $m);

        return $m[1] ?? '';
    }
}
