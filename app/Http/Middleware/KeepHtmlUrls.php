<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Serves the old *.html URLs exactly as indexed (HTTP 200, no redirect).
 *
 * Client request 2026-12-15 (keep the indexed URLs; see docs/URL_MIGRATION.md). config('redirects.html_pages_kept') maps
 * 'bangalore.html' => '/bangalore'. This global middleware rewrites the request to the target path BEFORE routing, so the
 * controller, the views, the tbl_seo lookup, the banner lookup and the menu all behave exactly as on the target page.
 * The URL the visitor asked for is kept in the request attribute `html_alias`; the canonical link and sitemap use it.
 */
class KeepHtmlUrls
{
    public function handle(Request $request, Closure $next)
    {
        $path = ltrim($request->getPathInfo(), '/');
        $target = (config('redirects.html_pages_kept') ?? [])[$path] ?? null; // not config('a.b'): the key contains a dot

        if ($path === '' || $target === null || ! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $query = $request->server->get('QUERY_STRING');
        $server = array_merge($request->server->all(), [
            'REQUEST_URI' => $target.($query !== null && $query !== '' ? '?'.$query : ''),
        ]);
        $rewritten = $request->duplicate(null, null, null, null, null, $server);
        $rewritten->attributes->set('html_alias', $path);
        app()->instance('request', $rewritten);

        return $next($rewritten);
    }
}
