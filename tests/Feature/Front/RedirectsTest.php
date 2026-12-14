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
        $this->assertCount(76, $map); // 69 in the live sitemap (2026-12-07) + 7 found by the 2026-12-14 crawl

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
}
