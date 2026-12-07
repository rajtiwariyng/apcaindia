{{-- Spam trap for public forms (2026-12-07), checked by App\Http\Middleware\ProtectPublicForm:
     "website_url" is hidden from people (bots fill it in); "form_ts" = encrypted time the page was shown. --}}
<div class="form-trap" aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden">
    <label>Leave this empty <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off"></label>
</div>
<input type="hidden" name="form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
