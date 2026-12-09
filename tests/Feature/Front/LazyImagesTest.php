<?php

namespace Tests\Feature\Front;

use Tests\TestCase;

/**
 * Public pages lazy-load images below the top of the page (App\Http\Middleware\LazyLoadImages, 2026-12-09).
 * Only HTML attributes change; the image files and their quality are untouched.
 */
class LazyImagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useLocalMysqlDatabase();
    }

    public function test_public_page_images_are_lazy_after_the_first_few(): void
    {
        $html = $this->get('/blog')->assertOk()->getContent();

        preg_match_all('/<img\b[^>]*>/i', $html, $m);
        $imgs = $m[0];
        $this->assertGreaterThan(10, count($imgs));

        foreach (array_slice($imgs, 0, 6) as $tag) {
            $this->assertStringNotContainsString('loading="lazy"', $tag, 'top-of-page images stay eager');
        }
        foreach (array_slice($imgs, 6) as $tag) {
            $this->assertStringContainsString('loading="lazy"', $tag);
        }
    }

    public function test_blog_list_shows_a_load_more_button_and_real_alt_text(): void
    {
        $html = $this->get('/blog')->assertOk()->getContent();

        $this->assertStringContainsString('id="blogLoadMore"', $html);
        $this->assertStringNotContainsString('alt="Blog Image"', $html);
    }

    public function test_admin_login_page_is_not_touched(): void
    {
        $html = $this->get('/admin-login')->assertOk()->getContent();

        $this->assertStringNotContainsString('loading="lazy"', $html);
    }
}
