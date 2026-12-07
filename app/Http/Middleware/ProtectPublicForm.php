<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Spam protection for the public form endpoints (alias `form.protect`, 2026-12-07): contact-us/store, subscribe.
 * Every enquiry form includes Footer::form-trap (hidden "website_url" field + encrypted "form_ts" page time).
 *
 *  - Hidden field filled, sent faster than MIN_SECONDS after the page was shown, or a link in the name:
 *    treated as a bot. It gets the normal success reply (so it does not retry differently) but nothing is
 *    saved and nothing goes to LeadSquared. Logged as "Form spam blocked".
 *  - More than MAX_PER_WINDOW posts from one IP within WINDOW_SECONDS: refused with a message under the
 *    e-mail field (the forms show 422 errors per field).
 *  - A form without form_ts (e.g. a page cached before this change) is still accepted, only rate-limited.
 */
class ProtectPublicForm
{
    public const MIN_SECONDS = 3;

    public const MAX_PER_WINDOW = 10;

    public const WINDOW_SECONDS = 600;

    public function handle(Request $request, Closure $next): Response
    {
        $reason = $this->botReason($request);
        if ($reason !== null) {
            Log::info('Form spam blocked', ['reason' => $reason, 'path' => $request->path(), 'ip' => $request->ip()]);

            return $this->fakeSuccess($request);
        }

        $key = 'public-form:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_WINDOW)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));
            $msg = 'Too many submissions from your connection. Please try again in '.$minutes.' minute'.($minutes > 1 ? 's' : '').'.';

            return $request->is('subscribe')
                ? response()->json(['status' => '401', 'msg' => $msg])
                : response()->json(['errors' => ['email' => [$msg]]], 422);
        }
        RateLimiter::hit($key, self::WINDOW_SECONDS);

        return $next($request);
    }

    private function botReason(Request $request): ?string
    {
        if (trim((string) $request->input('website_url')) !== '') {
            return 'hidden field filled';
        }
        if (preg_match('#https?://|www\.|\[url#i', (string) $request->input('full_name'))) {
            return 'link in name';
        }
        $ts = (string) $request->input('form_ts');
        if ($ts !== '') {
            try {
                $shown = (int) Crypt::decryptString($ts);
            } catch (\Throwable $e) {
                return 'invalid page time';
            }
            if (time() - $shown < self::MIN_SECONDS) {
                return 'sent too fast';
            }
        }

        return null;
    }

    private function fakeSuccess(Request $request): Response
    {
        return $request->is('subscribe')
            ? response()->json(['status' => '200', 'msg' => 'Thank You ! You have subscribed successfully for latest updates.'])
            : response()->json(['success' => 'Thank you. We’ve received your message and will reach out to you soon.'], 200);
    }
}
