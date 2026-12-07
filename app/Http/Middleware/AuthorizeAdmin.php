<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role permission check for every authenticated admin request (alias `admin.can`, runs after `auth.admin`).
 * The permission comes from the request path (App\Support\AdminAccess::permissionForPath), so it covers page
 * views, AJAX list loads, saves, status toggles, deletes and the enquiry download alike.
 *
 * Refused: POST -> HTTP 200 JSON {"status":"403","msg":...} (the legacy scripts read `status` in their success
 * handler); AJAX GET -> HTTP 403 JSON; normal page -> the admin "not allowed" page with HTTP 403. A deactivated or deleted account is signed out on its next request.
 */
class AuthorizeAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        AdminAccess::flush();

        if (AdminAccess::installed()) {
            $user = AdminAccess::user();
            if ($user === null || (int) ($user->is_active ?? 1) !== 1) {
                $request->session()->flush();

                return AdminAccess::isAjax($request)
                    ? response()->json(['status' => '401', 'msg' => 'Your session has ended. Please log in again.'], 401)
                    : redirect('/admin-login');
            }
        }

        $permission = AdminAccess::permissionForPath($request->path());

        if ($permission === null) {
            Log::warning('Admin route without a permission mapping', ['path' => $request->path()]);
        }

        $allowed = $permission === null ? AdminAccess::isSuperAdmin() : AdminAccess::can($permission);

        View::share('adminPermission', $permission);
        View::share('adminBodyClass', $permission ? AdminAccess::bodyClassFor($permission) : '');

        if (! $allowed) {
            if (AdminAccess::isAjax($request)) {
                // POST: HTTP 200 so the legacy save/delete scripts (which read `status` in their success handler) show the message.
                return response()->json(['status' => '403', 'msg' => 'Your role does not allow this.'], $request->isMethod('post') ? 200 : 403);
            }

            return response()->view('Admin::forbidden', [], 403);
        }

        return $next($request);
    }
}
