<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seo;
use Illuminate\Http\Request;

/**
 * Admin: SEO titles / descriptions / keywords per page (table `tbl_seo`). Added 2026-12-07.
 *
 * The site header looks a row up by a key built from the URL: "/" for the home page, else the
 * first one or two path segments ("faq", "course/advanced-diploma-in-culinary-arts",
 * "blog/<slug>"). This screen stores the key in exactly that form, so whatever the admin
 * types (full URL, leading/trailing slashes) is normalised first.
 * Add + edit only (no delete): removing a row would silently drop a page's title.
 * Blog posts / international program pages also write their row from their own editors.
 */
class SeoController extends Controller
{
    public function listing(Request $request)
    {
        $request->session()->put('search', $request->has('search')
            ? $request->get('search')
            : ($request->session()->has('search') ? $request->session()->get('search') : ''));

        $search = (string) $request->session()->get('search');

        $bannerifo = Seo::where(function ($q) use ($search) {
            $q->where('url_slug', 'like', '%'.$search.'%')
                ->orWhere('page_name', 'like', '%'.$search.'%')
                ->orWhere('seo_title', 'like', '%'.$search.'%');
        })
            ->orderByRaw("url_slug = '/' desc")
            ->orderByRaw("url_slug like 'blog/%' asc")
            ->orderBy('url_slug')
            ->paginate(25);

        if ($request->ajax()) {
            return view('Admin::seo_ajax', compact('bannerifo'));
        }

        return view('Admin::seo_listing', compact('bannerifo'));
    }

    public function create()
    {
        $seo = null;

        return view('Admin::seo_create', compact('seo'));
    }

    public function edit($id)
    {
        $seo = Seo::find($id);

        if (! $seo) {
            abort(404);
        }

        return view('Admin::seo_create', compact('seo'));
    }

    public function addupdate(Request $request)
    {
        $id = (int) $request->input('id');
        $slug = self::normaliseSlug((string) $request->input('url_slug'));
        $title = trim((string) $request->input('seo_title'));
        $desc = trim((string) $request->input('seo_desc'));
        $keywords = trim((string) $request->input('seo_keywords'));
        $pageName = trim((string) $request->input('page_name'));

        if ($slug === null) {
            return response()->json(['status' => '401', 'msg' => 'Page URL must be the home page or at most two parts, e.g. faq or course/advanced-diploma-in-culinary-arts.']);
        }
        if ($title === '') {
            return response()->json(['status' => '401', 'msg' => 'Please enter the SEO title.']);
        }

        // tbl_seo is latin1 (MySQL latin1 = Windows-1252): e.g. ’ – € save, ₹ and emoji are rejected.
        foreach (['page name' => $pageName, 'title' => $title, 'description' => $desc, 'keywords' => $keywords] as $label => $value) {
            $bad = self::unsupportedCharacters($value);
            if ($bad !== '') {
                return response()->json(['status' => '401', 'msg' => 'The '.$label.' contains characters that cannot be saved: '.$bad.' Please remove or replace them (e.g. write "Rs." instead of ₹).']);
            }
        }

        $duplicate = Seo::where('url_slug', $slug)->when($id > 0, fn ($q) => $q->where('id', '<>', $id))->exists();
        if ($duplicate) {
            return response()->json(['status' => '401', 'msg' => 'An SEO entry for "'.$slug.'" already exists. Edit that entry instead.']);
        }

        $values = [
            'url_slug' => $slug,
            'page_name' => $pageName !== '' ? $pageName : $slug,
            'seo_title' => $title,
            'seo_desc' => $desc,
            'seo_keywords' => $keywords,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        try {
            if ($id > 0) {
                if (! Seo::where('id', $id)->exists()) {
                    return response()->json(['status' => '401', 'msg' => 'This SEO entry no longer exists.']);
                }
                Seo::where('id', $id)->update($values);

                return response()->json(['status' => '200', 'msg' => 'SEO updated successfully.']);
            }

            Seo::insert($values + ['created_at' => date('Y-m-d H:i:s')]);

            return response()->json(['status' => '200', 'msg' => 'SEO created successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => '401', 'msg' => 'Something went wrong,please try again']);
        }
    }

    /** Characters that the latin1 (Windows-1252) column cannot store, de-duplicated; '' when all are fine. */
    public static function unsupportedCharacters(string $value): string
    {
        $bad = [];
        foreach (mb_str_split($value) as $char) {
            $back = @mb_convert_encoding(@mb_convert_encoding($char, 'Windows-1252', 'UTF-8'), 'UTF-8', 'Windows-1252');
            if ($back !== $char) {
                $bad[$char] = true;
            }
        }

        return implode(' ', array_keys($bad));
    }

    /**
     * "https://www.apcaindia.com/course/x/?a=1" -> "course/x"; "" or "/" -> "/".
     * Returns null when the path has more than two segments (the header never looks those up).
     */
    public static function normaliseSlug(string $input): ?string
    {
        $path = trim($input);
        if (preg_match('#^https?://#i', $path)) {
            $path = (string) parse_url($path, PHP_URL_PATH);
        }
        $path = trim(strtok($path, '?#') ?: '', " /");
        if ($path === '') {
            return '/';
        }
        $segments = explode('/', $path);

        return count($segments) <= 2 ? implode('/', $segments) : null;
    }
}
