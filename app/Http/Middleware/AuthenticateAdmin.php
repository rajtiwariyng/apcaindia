<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin session guard.
 *
 * Single-point replacement for the `Session::get('sessionadmin')` check that
 * was copy-pasted into ~60 controller methods in the legacy app. The session
 * key `sessionadmin` is populated by Admin\AuthController::loginCheck() on a
 * successful login.
 *
 * Legacy redirect targets were inconsistent (AdminController -> /admin-login,
 * sub-controllers -> /). This unifies them to /admin-login (the login page).
 *
 * Inactivity (2026-12-07): after IDLE_MINUTES without an admin request the admin is signed out
 * (login page says why). `admin_last_seen` is set at login and refreshed on every admin request.
 */
class AuthenticateAdmin
{
    public const IDLE_MINUTES = 120;

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('sessionadmin')) {
            return $this->toLogin($request, false);
        }

        $last = (int) $request->session()->get('admin_last_seen', 0);
        if ($last > 0 && time() - $last > self::IDLE_MINUTES * 60) {
            $request->session()->flush();

            return $this->toLogin($request, true);
        }
        $request->session()->put('admin_last_seen', time());

        return $next($request);
    }

    private function toLogin(Request $request, bool $expired): Response
    {
        // Not logged in: legacy redirect. Expired during an AJAX call / save: JSON the page scripts can show.
        if ($expired && ($request->ajax() || $request->isMethod('post'))) {
            return response()->json(['status' => '401', 'msg' => 'You have been signed out. Please reload the page and log in again.'], $request->isMethod('post') ? 200 : 401);
        }

        return redirect('/admin-login'.($expired ? '?expired=1' : ''));
    }
}
