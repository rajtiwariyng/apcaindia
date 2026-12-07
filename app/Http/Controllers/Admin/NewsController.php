<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ImageUploadException;
use App\Http\Controllers\Admin\Concerns\AdminCrudActions;
use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Admin: News CRUD (table `tbl_news`, added 2026-12-07). Modelled on the Blog module:
 * same layout, AJAX save with {status, msg} JSON, status toggle + delete via AdminCrudActions.
 * Unlike the legacy modules, every field is validated on the server and the slug is
 * made unique with -2, -3, ... instead of a fixed suffix.
 * Images go to public/assets/upload/news (jpg/jpeg/png, < 2 MB, via ImageUploadService);
 * PDFs (newsletters) to public/assets/upload/news/pdf (< 20 MB).
 * Card link on /news: the PDF, else the external link (press article), else the item's own page.
 * So the full description is required only when there is neither a PDF nor an external link.
 */
class NewsController extends Controller
{
    use AdminCrudActions;

    protected string $model = News::class;

    protected string $table = 'tbl_news';

    public function __construct(private readonly ImageUploadService $images) {}

    public function listing(Request $request)
    {
        $request->session()->put('search', $request->has('search')
            ? $request->get('search')
            : ($request->session()->has('search') ? $request->session()->get('search') : ''));

        $search = (string) $request->session()->get('search');

        $bannerifo = News::where(function ($q) use ($search) {
            $q->where('title', 'like', '%'.$search.'%')
                ->orWhere('category', 'like', '%'.$search.'%');
        })
            ->orderByDesc('news_date')
            ->orderByDesc('id')
            ->paginate(20);

        if ($request->ajax()) {
            return view('Admin::news_ajax', compact('bannerifo'));
        }

        return view('Admin::news_listing', compact('bannerifo'));
    }

    public function create()
    {
        $news = null;

        return view('Admin::news_create', compact('news'));
    }

    public function edit($uniqueid)
    {
        $news = News::where('uniqueid', $uniqueid)->first();
        if (! $news) {
            abort(404);
        }

        return view('Admin::news_create', compact('news'));
    }

    public function addupdate(Request $request)
    {
        $uniqueid = trim((string) $request->input('uniqueid'));
        $existing = $uniqueid !== '' ? News::where('uniqueid', $uniqueid)->first() : null;
        if ($uniqueid !== '' && ! $existing) {
            return response()->json(['status' => '401', 'msg' => 'This news item no longer exists.']);
        }

        $title = trim((string) $request->input('title'));
        $slug = Str::slug(trim((string) $request->input('slug')) ?: $title);
        $category = trim((string) $request->input('category'));
        $newsDate = trim((string) $request->input('news_date'));
        $shortDesc = trim((string) $request->input('short_desc'));
        $description = trim((string) $request->input('description'));
        $status = (string) $request->input('status');
        $externalUrl = trim((string) $request->input('external_url'));
        $removePdf = $request->input('remove_pdf') === '1';
        $hasPdf = $request->hasFile('pdf') || ($existing && $existing->pdf && ! $removePdf);

        $error = match (true) {
            $title === '' => 'Please enter the news title.',
            $slug === '' => 'Please enter a slug (letters or numbers).',
            ! in_array($category, config('news.categories', []), true) => 'Please select a category.',
            ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $newsDate) || ! strtotime($newsDate) => 'Please choose the news date.',
            $externalUrl !== '' && ! preg_match('#^https?://[^\s]+$#i', $externalUrl) => 'The link must start with http:// or https://',
            $externalUrl === '' && ! $hasPdf && trim(strip_tags($description)) === '' && ! str_contains($description, '<img')
                => 'Please enter the full description, or give a link / PDF for READ MORE.',
            ! in_array($status, ['0', '1'], true) => 'Please select the status.',
            default => null,
        };
        if ($error !== null) {
            return response()->json(['status' => '401', 'msg' => $error]);
        }

        // Unique slug: "graduation-day", then "graduation-day-2", "-3", ...
        $base = Str::limit($slug, 180, '');
        $slug = $base;
        for ($n = 2; News::where('slug', $slug)->when($existing, fn ($q) => $q->where('id', '<>', $existing->id))->exists(); $n++) {
            $slug = $base.'-'.$n;
        }

        $image = $existing?->image;
        if ($request->hasFile('image')) {
            try {
                // A non-matching name/path pair makes the service store the new file.
                $image = $this->images->resolve($request->file('image'), 'new', '', 'news');
            } catch (ImageUploadException $e) {
                return response()->json(['status' => '401', 'msg' => $e->getMessage()]);
            }
        }

        $pdf = $removePdf ? null : $existing?->pdf;
        if ($request->hasFile('pdf')) {
            try {
                $pdf = $this->images->store($request->file('pdf'), 'news/pdf', ['pdf', 'PDF'], 20480000, [
                    'ext' => 'Upload only a PDF file', 'size' => 'PDF size should be less than 20mb', 'move' => 'Unable to upload the PDF, please try again',
                ]);
            } catch (ImageUploadException $e) {
                return response()->json(['status' => '401', 'msg' => $e->getMessage()]);
            }
        }

        $values = [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'source' => trim((string) $request->input('source')),
            'external_url' => $externalUrl,
            'pdf' => $pdf,
            'news_date' => $newsDate,
            'short_desc' => $shortDesc,
            'description' => $description,
            'image' => $image,
            'img_alt' => trim((string) $request->input('img_alt')),
            'metatitle' => trim((string) $request->input('metatitle')),
            'metadesc' => trim((string) $request->input('metadesc')),
            'metakeywords' => trim((string) $request->input('metakeywords')),
            'status' => (int) $status,
            'updated_at' => date('Y-m-d H:i:s'),
            'ip' => $request->ip(),
        ];

        try {
            if ($existing) {
                News::where('id', $existing->id)->update($values);

                return response()->json(['status' => '200', 'msg' => 'News updated successfully.', 'slug' => $slug]);
            }

            News::insert($values + ['uniqueid' => random_unique_id(), 'created_at' => date('Y-m-d H:i:s')]);

            return response()->json(['status' => '200', 'msg' => 'News created successfully.', 'slug' => $slug]);
        } catch (\Exception $e) {
            return response()->json(['status' => '401', 'msg' => 'Something went wrong,please try again']);
        }
    }
}
