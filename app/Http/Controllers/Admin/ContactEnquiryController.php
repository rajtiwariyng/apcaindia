<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contactus;
use Illuminate\Http\Request;

/**
 * Admin: enquiries / leads (table `contactus`, every site form) — list + Excel export.
 * Since 2026-12-07: filters (text search, form/page, date range on created_at) shared by
 * the list and the download; 25 per page; "New" = received in the last 7 days.
 * Before, the search box called routes that did not exist (admin/contact-us, admin/request-call).
 */
class ContactEnquiryController extends Controller
{
    public const NEW_DAYS = 7;

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $bannerifo = $this->query($filters)->orderByDesc('id')->paginate(25)->withQueryString();

        $forms = Contactus::query()->selectRaw('page_name, count(*) as total')
            ->whereNotNull('page_name')->where('page_name', '<>', '')
            ->groupBy('page_name')->orderBy('page_name')->get();
        $newCount = Contactus::where('created_at', '>=', now()->subDays(self::NEW_DAYS))->count();
        $allCount = Contactus::count();

        return view('Admin::contactus', compact('bannerifo', 'filters', 'forms', 'newCount', 'allCount'));
    }

    public function download(Request $request)
    {
        $bannerifo = $this->query($this->filters($request))->orderByDesc('id')->get();

        return view('Admin::downloadcontact', compact('bannerifo'));
    }

    /** Validated filter values; anything malformed is ignored. */
    private function filters(Request $request): array
    {
        $date = fn ($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : '';

        return [
            'search' => trim((string) $request->query('search', '')),
            'form' => trim((string) $request->query('form', '')),
            'from' => $date($request->query('from')),
            'to' => $date($request->query('to')),
        ];
    }

    private function query(array $f)
    {
        return Contactus::query()
            ->when($f['search'] !== '', function ($q) use ($f) {
                $like = '%'.addcslashes($f['search'], '%_\\').'%';
                $q->where(fn ($w) => $w->where('full_name', 'like', $like)->orWhere('email', 'like', $like)
                    ->orWhere('mobile', 'like', $like)->orWhere('questions', 'like', $like));
            })
            ->when($f['form'] !== '', fn ($q) => $q->where('page_name', $f['form']))
            ->when($f['from'] !== '', fn ($q) => $q->where('created_at', '>=', $f['from'].' 00:00:00'))
            ->when($f['to'] !== '', fn ($q) => $q->where('created_at', '<=', $f['to'].' 23:59:59'));
    }
}
