# Security — verified findings (2026-11-18)

Severity labels: CRITICAL / HIGH / MEDIUM / LOW. Each item was confirmed in code or config; nothing is guessed.

| # | Sev | Finding | Evidence | Recommended approach |
|---|---|---|---|---|
| 1 | HIGH | Admin passwords are hashed with **md5** (unsalted). A leaked `users` table is trivially crackable. | `AuthController@loginCheck`: `where('password', md5($password))` | Add a password migration: store `Hash::make`, accept md5 once then re-hash on successful login. Needs owner approval (changes login). |
| 2 | HIGH | **No login throttling** on `/admin/login_check` and no CAPTCHA anywhere (0 `throttle` and 0 captcha references in code). | grep of routes/bootstrap/app/resources | Add Laravel `throttle` middleware to login and the public POST endpoints. |
| 3 | MEDIUM | Public form endpoints (`/contact-us/store`, `/subscribe`) have no rate limit or spam protection; they store PII (name, email, phone) in `contactus` / `subscribed_user`. | routes + `ContactusController@submitForm` | Throttle + honeypot/CAPTCHA; retention policy for PII. |
| 4 | MEDIUM | Admin delete endpoint takes the **column name and value from the request**: `Model::where($colmn, $useridd)->delete()` (guarded only by `table === $this->table`). An authenticated admin could delete many rows at once, e.g. by sending `colmn=status`. | `Admin\Concerns\AdminCrudActions::deleteData` | Delete by `uniqueid` only; ignore client-supplied column. |
| 5 | MEDIUM | Upload checks use the **client-supplied extension** only (jpg/jpeg/png, pdf, mp4/mov/avi), not the real MIME type; files are stored under `public/assets/upload/` (publicly served; whether PHP execution is blocked there is **not verified**). | `ImageUploadService` | Verify MIME + re-encode images; block script execution in the upload folders (server config). |
| 6 | MEDIUM | `APP_DEBUG=true` and `APP_ENV=local` locally; the demo's values were **not verified**. Debug mode on a public host exposes stack traces. | `.env` (local) | Confirm `APP_DEBUG=false` on demo/production. |
| 7 | MEDIUM | Unknown slugs cause **500** errors (null row) instead of 404, leaking error behaviour/logs. | `/blog/x`, `/course/x` → 500 | Return 404 when the row is missing. |
| 8 | LOW | Page views log IP + user-agent for every hit (`page_views`, 57k+ rows) with no retention limit. | `record_page_view()` | Retention policy / anonymise IPs. |
| 9 | LOW | Hidden blog posts (`status=0`) are reachable by URL. | `BlogpageController@blogDetails` has no status check | Add `where status = 1` (or admin-preview rule). |
| 10 | LOW | Two admin tables (`users`, `tbl_admin`); only `users` is used. `tbl_admin` has 2 rows and a password column but no code reads it. | grep | Confirm and remove/lock the unused table (owner decision). |
| 11 | LOW | `storage/logs/laravel.log` is ~9 MB locally; logs may contain request data. | file size | Rotate logs. |

## Good practice already present
- Admin routes sit behind `auth.admin` middleware; session-based login. CSRF tokens are present in the 5 form views checked (`applynowpopup`, `apform`, `bookcampustourform`, `enquiry-form`, `pay-now-form`) and the admin login; `courses/appointment-form` has none **(not verified whether it submits)**. Blade output is escaped with `{{ }}` in the new partial/headers.
- Secrets are only in `.env` (not committed; `.gitignore` covers it).

## Rules when changing anything
Never weaken a control to make a feature work; never put keys/passwords in docs, commits or chat; get approval before touching authentication.

## Update 2026-12-07
- **#6 fixed on the demo:** `.env` now `APP_ENV=production`, `APP_DEBUG=false` — verified error pages show no stack trace (0 trace markers; before: 279 on one page). Production must use the same values.
- **#7 fixed:** unknown blog/course/international slugs now return 404 (themed page), not 500.
- **#9 fixed (2026-12-14, local + demo):** hidden posts return 404. The others are still open.
- **Dependencies (2026-12-14, local + demo):** `composer audit` clean after updating Laravel to 12.77.0. Re-run before each release.
- **#1 fixed (2026-12-07, owner-approved):** bcrypt passwords; a legacy md5 hash logs in once and is re-hashed. Local + demo.
- **#2 fixed for the admin (2026-12-07, local + demo):** login locked 15 min after 5 wrong passwords per e-mail + IP (20 per IP). Admin is signed out after 2 h without activity. Every admin URL is permission-checked per role.
- **#3 fixed (2026-12-07, local + demo):** public forms: hidden trap field, 3-second minimum, 10 posts / 10 min per IP (`ProtectPublicForm`). No CAPTCHA.
- **#5 partly fixed (2026-12-07, local + demo):** images must really be JPG/PNG (`getimagesize`), PDFs must start with `%PDF`; stored names are URL-safe; wide photos are re-encoded (which also drops anything hidden in them). Still open: blocking PHP execution in `public/assets/upload/` (server config, not verified).
