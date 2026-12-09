<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds loading="lazy" decoding="async" to the <img> tags of public HTML pages, so a phone only downloads the
 * images that scroll into view. The image files themselves are untouched: same files, same quality.
 *
 * The first EAGER_IMAGES images in the page (logos, first slide, banner) stay eager so the top of the page
 * is not delayed. Admin pages, non-HTML responses (sitemap, JSON) and images that already set `loading` are skipped.
 */
class LazyLoadImages
{
    private const EAGER_IMAGES = 6;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('admin', 'admin/*', 'admin-login') || ! $response instanceof \Illuminate\Http\Response) {
            return $response;
        }

        $type = (string) $response->headers->get('Content-Type');
        $html = $response->getContent();
        if (! is_string($html) || ! str_contains($type, 'text/html') || $response->getStatusCode() >= 300) {
            return $response;
        }

        $seen = 0;
        $html = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use (&$seen) {
            $seen++;
            $tag = $m[0];
            if ($seen <= self::EAGER_IMAGES || stripos($tag, 'loading=') !== false) {
                return $tag;
            }
            $extra = ' loading="lazy"'.(stripos($tag, 'decoding=') === false ? ' decoding="async"' : '');

            return preg_replace('/^<img\b/i', '<img'.$extra, $tag, 1);
        }, $html);

        if ($html !== null) {
            $response->setContent($html);
        }

        return $response;
    }
}
