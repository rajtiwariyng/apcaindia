@php
    // Shared <head> SEO tags for Header::header, header-home and header-fixed (2026-12-07).
    // Uses $seo_title / $seo_desc / $seo_keywords from tbl_seo (set by the including header).
    // Blog posts without a tbl_seo title/description fall back to the post's own meta fields,
    // then its title / a 155-character excerpt of its text. News items (/news/{slug}) likewise from tbl_news.
    $siteName = 'APCA India';
    $pageTitle = $seo_title;
    $pageDesc = $seo_desc;
    $ogImage = url('/assets/images/apca-india-blue.png');
    $ogType = 'website';

    if (Request::segment(1) === 'blog' && Request::segment(2) && ! Request::segment(3)) {
        $seoBlog = DB::table('tbl_blog')->where('slug', Request::segment(2))->where('status', 1)
            ->first(['title', 'metatitle', 'metadesc', 'blog_short_desc', 'description', 'image']);

        if ($seoBlog) {
            $ogType = 'article';
            if ($pageTitle === '') {
                $pageTitle = trim((string) $seoBlog->metatitle) !== '' ? trim($seoBlog->metatitle) : trim((string) $seoBlog->title).' | '.$siteName;
            }
            if ($pageDesc === '') {
                foreach ([$seoBlog->metadesc, $seoBlog->blog_short_desc, $seoBlog->description] as $candidate) {
                    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $candidate), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    if ($text !== '') {
                        $pageDesc = Str::limit($text, 155, '…');
                        break;
                    }
                }
            }
            if (trim((string) $seoBlog->image) !== '') {
                $ogImage = url('/assets/upload/blog/'.rawurlencode(trim($seoBlog->image)));
            }
        }
    }

    // News item pages (/news/{slug}, since 2026-12-07): same fallbacks from tbl_news.
    if (Request::segment(1) === 'news' && Request::segment(2) && ! Request::segment(3)) {
        $seoNews = DB::table('tbl_news')->where('slug', Request::segment(2))->where('status', 1)
            ->first(['title', 'metatitle', 'metadesc', 'metakeywords', 'short_desc', 'description', 'image']);

        if ($seoNews) {
            $ogType = 'article';
            if ($pageTitle === '') {
                $pageTitle = trim((string) $seoNews->metatitle) !== '' ? trim($seoNews->metatitle) : trim((string) $seoNews->title).' | '.$siteName;
            }
            if ($pageDesc === '') {
                foreach ([$seoNews->metadesc, $seoNews->short_desc, $seoNews->description, $seoNews->title.' at APCA India.'] as $candidate) {
                    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $candidate), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    if ($text !== '') {
                        $pageDesc = Str::limit($text, 155, '…');
                        break;
                    }
                }
            }
            if ($seo_keywords === '' && trim((string) $seoNews->metakeywords) !== '') {
                $seo_keywords = trim($seoNews->metakeywords);
            }
            if (trim((string) $seoNews->image) !== '') {
                $ogImage = url('/assets/upload/news/'.rawurlencode(trim($seoNews->image)));
            }
        }
    }

    if ($pageTitle === '') {
        $pageTitle = 'APCA India | Academy of Pastry and Culinary Arts';
    }
@endphp
    <title>{{ $pageTitle }}</title>
    @if($pageDesc !== '')<meta name="description" content="{{ $pageDesc }}">@endif
    @if($seo_keywords !== '')<meta name="keywords" content="{{ $seo_keywords }}">@endif
    @php
        // Canonical URL (2026-12-15): pages whose old live URL was *.html keep that URL; blog URLs keep the live site's trailing slash.
        $canonical = url()->current();
        $pagePath = trim(Request::path(), '/');
        $keptByTarget = [];
        foreach (config('redirects.html_pages_kept', []) as $oldHtml => $target) {
            $keptByTarget[trim($target, '/')] ??= $oldHtml; // the first .html listed for a page is its canonical
        }
        if (request()->attributes->get('html_alias')) {
            $canonical = url('/'.request()->attributes->get('html_alias'));
        } elseif (isset($keptByTarget[$pagePath])) {
            $canonical = url('/'.$keptByTarget[$pagePath]);
        } elseif ($pagePath === 'blog' || (Request::segment(1) === 'blog' && Request::segment(2) && ! Request::segment(3))) {
            $canonical = rtrim($canonical, '/').'/';
        }
    @endphp
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    @if($pageDesc !== '')<meta property="og:description" content="{{ $pageDesc }}">@endif
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
