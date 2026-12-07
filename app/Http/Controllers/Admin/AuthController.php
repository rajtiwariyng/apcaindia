<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin authentication + dashboard.
 *
 * Behavior ported verbatim from the legacy AdminController / Admin model:
 *  - Credentials are checked against the `users` table using md5() hashing.
 *    (md5 is insecure; replacing it requires a hash migration and is tracked as
 *    separate, confirmed security work — NOT changed here to preserve login.)
 *  - On success a `sessionadmin` array (userid/name/email) is stored in session.
 */
class AuthController extends Controller
{
    public function login()
    {
        return view('Admin::login');
    }

    public function loginCheck(Request $request)
    {
        $email = trim((string) $request->input('email'));
        $password = trim((string) $request->input('password'));

        if ($email === '' || $password === '') {
            return response()->json([
                'status' => '401',
                'msg' => 'All field are required',
            ]);
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status' => '401',
                'msg' => 'Invalid E-mail',
            ]);
        }

        $user = DB::table('users')
            ->where('email', '=', $email)
            ->where('password', '=', md5($password))
            ->first();

        if ($user === null) {
            return response()->json([
                'status' => '401',
                'msg' => 'Sorry! Entered Username or password is incorrect.',
            ]);
        }

        $request->session()->put('sessionadmin', [
            'userid' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);

        return response()->json([
            'status' => '200',
            'msg' => 'Successfully logged in, Redirecting...',
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();

        return redirect('/admin-login');
    }

    public function dashboard()
    {
        $blogsCount = DB::table('tbl_blog')->where('status', '=', 1)->count();
        $testimonial = DB::table('tbl_testimonial')->where('status', '=', 1)->count();
        $placementpartners = DB::table('tbl_placementpartners')->where('status', '=', 1)->count();
        $supportingbrands = DB::table('tbl_supportingbrands')->where('status', '=', 1)->count();
        $chefeducators = DB::table('tbl_chefeducators')->where('status', '=', 1)->count();
        $alumni = DB::table('tbl_alumni')->where('status', '=', 1)->count();
        $intprogram = DB::table('tbl_intprogram')->where('status', '=', 1)->count();
        $contactus = DB::table('contactus')->count();
        $newsCount = DB::table('tbl_news')->where('status', '=', 1)->count();

        // Leads (2026-12-07 dashboard): new = same window as the Enquiries page badge.
        $enquiriesNew = DB::table('contactus')->where('created_at', '>=', now()->subDays(ContactEnquiryController::NEW_DAYS))->count();
        $enquiriesMonth = DB::table('contactus')->where('created_at', '>=', now()->startOfMonth())->count();
        $recentEnquiries = DB::table('contactus')->select('full_name', 'program', 'page_name', 'created_at')
            ->orderByDesc('created_at')->limit(5)->get();

        // Enquiries per week, last 8 weeks (oldest first), for the trend bars.
        $weekStart = now()->startOfWeek()->subWeeks(7);
        $perWeek = DB::table('contactus')->where('created_at', '>=', $weekStart)->pluck('created_at')
            ->groupBy(fn ($d) => (int) floor($weekStart->diffInDays(\Carbon\Carbon::parse($d)) / 7));
        $enquiryWeeks = collect(range(0, 7))->map(fn ($i) => [
            'label' => $weekStart->copy()->addWeeks($i)->format('j M'),
            'count' => isset($perWeek[$i]) ? $perWeek[$i]->count() : 0,
        ]);

        // Site visits (page_views rows): last 30 days vs the 30 before.
        $views30 = DB::table('page_views')->where('created_at', '>=', now()->subDays(30))->count();
        $viewsPrev30 = DB::table('page_views')->whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])->count();

        $topPages = DB::table('page_views')
            ->select('url', DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('url')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        foreach ($topPages as $page) {
            $page->friendly_name = $this->convertUrlToTitle($page->url);
        }

        return view('Admin::dashboard', compact(
            'blogsCount',
            'testimonial',
            'contactus',
            'placementpartners',
            'supportingbrands',
            'chefeducators',
            'alumni',
            'intprogram',
            'topPages',
            'newsCount',
            'enquiriesNew',
            'enquiriesMonth',
            'recentEnquiries',
            'enquiryWeeks',
            'views30',
            'viewsPrev30'
        ));
    }

    private function convertUrlToTitle(string $url): string
    {
        $url = trim($url, '/');

        if ($url === '') {
            return 'Home';
        }

        $url = str_replace(['-', '/'], ' ', $url);

        return ucwords($url);
    }
}
