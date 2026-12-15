<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

/**
 * /sitemap.xml — generated from the live data, so it never goes stale.
 *
 * Lists only URLs that return 200 (verified 2026-11-18). Deliberately NOT listed: /footer, /header, /search-posts,
 * /categories/*, /blog-listing (duplicate of /blog), /news-details (now a redirect to /news), /recipes-and-inspiration
 * (redirects to /recipe-and-inspiration). Hidden content (status != 1) is never listed.
 */
class SitemapController extends Controller
{
    /** Static public pages (path => priority). */
    private const STATIC_PAGES = [
        '' => '1.0',
        'bangalore' => '0.9', 'gurgaon' => '0.9', 'mumbai' => '0.9', 'delhi' => '0.9',
        'about-us' => '0.7', 'faculty' => '0.6', 'chef-educators' => '0.7', 'apca-alumni' => '0.6',
        'awards-accolades' => '0.6', 'message-from-founder' => '0.5', 'achivements' => '0.5', 'achivements-gallery' => '0.4',
        'gallery' => '0.6', 'news' => '0.5', 'newsletter' => '0.4', 'blog' => '0.8', 'faq' => '0.7', 'contact-us' => '0.8',
        'admission' => '0.7', 'online-registration' => '0.7', 'program-application' => '0.6',
        'apca-programs' => '0.6', 'academy-resource' => '0.6',
        'international-paid-internship' => '0.6', 'accomodation' => '0.5', 'career' => '0.5', 'career-opportunities' => '0.5',
        'industrial-visit' => '0.5', 'recipe-and-inspiration' => '0.4', 'visit-the-academy' => '0.6', 'pay-now' => '0.5',
        'privacy-policy' => '0.2', 'terms-and-conditions' => '0.2',
    ];

    public function index()
    {
        $base = rtrim(url('/'), '/');
        $urls = [];

        // Pages whose old live URL was *.html are listed under that URL (client request 2026-12-15); the first .html of a page wins.
        $kept = [];
        foreach (config('redirects.html_pages_kept', []) as $oldHtml => $target) {
            $kept[trim($target, '/')] ??= $oldHtml;
        }
        $page = fn (string $path) => $base.'/'.($kept[$path] ?? $path);

        foreach (self::STATIC_PAGES as $path => $priority) {
            $urls[] = [$path === '' ? $base.'/' : ($path === 'blog' ? $base.'/blog/' : $page($path)), null, $priority];
        }

        foreach (DB::table('courses')->where('status', 1)->get(['slug', 'updated_at']) as $c) {
            $urls[] = [$page('course/'.$c->slug), $c->updated_at, '0.8'];
        }
        foreach (DB::table('tbl_intprogram_page')->where('status', 1)->get(['slug', 'updated_at']) as $p) {
            $urls[] = [$base.'/international-paid-internship/'.$p->slug, $p->updated_at, '0.5'];
        }
        foreach (DB::table('tbl_blog')->where('status', 1)->orderByDesc('id')->get(['slug', 'updated_at', 'created_at']) as $b) {
            $urls[] = [$base.'/blog/'.$b->slug.'/', $b->updated_at ?: $b->created_at, '0.6']; // trailing slash = the live site's URL
        }
        // News items with their own page (press links / newsletters point elsewhere)
        foreach (DB::table('tbl_news')->where('status', 1)->whereNull('pdf')->where(fn ($q) => $q->whereNull('external_url')->orWhere('external_url', ''))->get(['slug', 'updated_at']) as $n) {
            $urls[] = [$page('news/'.$n->slug), $n->updated_at, '0.4'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as [$loc, $lastmod, $priority]) {
            $xml .= '  <url><loc>'.htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
            if ($lastmod) {
                $xml .= '<lastmod>'.date('Y-m-d', strtotime((string) $lastmod)).'</lastmod>';
            }
            $xml .= '<priority>'.$priority.'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
