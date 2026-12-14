# APCA India — production cutover plan (rewritten 2026-12-14)

Replaces the current **www.apcaindia.com** with this Laravel 12 app. Demo deployment history is in [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md); open blockers are in [docs/GO_LIVE_CHECK.md](docs/GO_LIVE_CHECK.md).

The earlier version of this file assumed the live site was a Laravel 7 app on the same database (domain `apcachef.com`). That does not match what is live today, so it was replaced.

## 1. What is live today (seen from outside, 2026-12-14)

| Item | Finding |
|---|---|
| Site | Static `.html` pages at the root; forms post to `process.php`, `process1.php`, `sendtoairpay.php` |
| Blog | WordPress in `/blog/` |
| Ad landing pages | `/brand-lp/`, `/pastry-intake-mum/`, `/pastry-diploma-ggn/` (forms post to `save_details.php`) |
| Proxy | Cloudflare; `apcaindia.com` 301s to `www` |
| Server | **Not verified**: host, panel, PHP version, database, mail, cron, backups |

So the new site does **not** share a database with the live one. The data comes from the **demo database**, and rollback means putting the old files back.

## 2. Decide before the date (owner / client)

- [ ] Which server will run the new site (PHP **8.2+**, MySQL/MariaDB, Apache with `mod_rewrite`), and who has access.
- [ ] Tracking: GTM `GTM-MWR3ZHHQ`, Google Ads `AW-740285614`, FB Pixel `533907317002969`, Google/Facebook verification tags.
- [ ] Ad landing pages: keep or drop.
- [ ] Online payment (Airpay): needed or not.
- [ ] Corrected text: intake dates, `/courses`, intake calendar, privacy policy.
- [ ] Where the old WordPress admin's content work moves to (new posts go into the new admin from cutover day).

## 3. Server requirements

- PHP 8.2+ with `pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, bcmath, fileinfo, curl, gd`.
- Composer 2 (or upload a `vendor/` built from `composer.lock` with `--no-dev`).
- Disk: uploads are about 920 MB today (`bannervideo` alone 444 MB), `vendor/` about 66 MB, plus backups.
- Document root = the app's `public/` folder. The app folder, `.env` and `storage/` stay outside the web root.

## 4. Files that are NOT in git (copy them separately)

| What | From |
|---|---|
| `public/assets/upload/` (images, PDFs, banner videos, blog and achievement photos) | demo server |
| `.env` | written on the server, never copied from local |
| `/blog/wp-content/uploads/2023/07/India6-1-1024x684.jpg` | live server; 2 blog posts (ids 292, 347) point into `wp-content`. Keep that file at the same path, or edit the posts |
| Landing page folders, if kept | live server, into `public/` under the same names |

## 5. Preparation (days before, no effect on live)

1. Full backup of the live site: all files (including `/blog` and the landing pages) **and** the WordPress database. Download a copy off the server.
2. Set up the new app on the server under a temporary host name, protected by password or IP:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate        # after creating .env
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
3. Export the demo database and import it. Before the import or right after, remove test enquiries, test subscribers and test page views (check each row first; do not bulk delete blindly).
4. Copy the files from §4. Make `storage/`, `bootstrap/cache/` and `public/assets/upload/` writable by the web user.
5. `.env`:

| Key | Value |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_URL` | `https://www.apcaindia.com` |
| `DB_*` | the new database and its own user |
| `SESSION_DRIVER` / `CACHE_STORE` / `QUEUE_CONNECTION` | `file` / `file` / `sync` |
| `SESSION_SECURE_COOKIE` | `true` |
| `LOG_LEVEL` | `error` |
| `LEADSQUARED_*` | copy the values from the demo `.env` on the server ([docs/CRM.md](docs/CRM.md)) |
| `MAIL_*` | only needed if e-mail is added; no form sends e-mail today |

6. Block PHP execution inside `public/assets/upload/` (server config).
7. Test on the temporary host: home, courses, the four centres, blog list and one post, `/achivements`, one form (lead in admin **and** LeadSquared), admin login, one create/edit/delete, one image upload, `/sitemap.xml`, a few old `.html` URLs, a bad URL (themed 404, no stack trace).

## 6. Cutover day

Pick a low-traffic hour. Freeze content changes on live and demo first.

1. Take a fresh live backup.
2. Copy anything added since preparation (new live blog posts, new demo content/uploads).
3. Point the `www.apcaindia.com` document root at the new `public/`. The old WordPress `/blog` folder must **not** be inside the new document root (except the one image in §4), or WordPress will answer `/blog` instead of Laravel.
4. Set the real `APP_URL`, then `config:cache`, `route:cache`, `view:clear`.
5. Cloudflare: purge the cache; turn **Rocket Loader off** (the live pages show it is on; it can break the site's scripts).
6. Check the visitor IP reaches PHP (see §8, item 1).
7. Run the §5.7 test on the real domain. Send one real test lead with the owner's agreement, then remove it.
8. Submit `https://www.apcaindia.com/sitemap.xml` in Search Console.

## 7. Rollback

Point the document root back to the old site folder and purge Cloudflare. The old files and WordPress database are untouched, so this takes minutes. Leads received on the new site stay in the new database: export them before or after rolling back.

Roll back if: forms do not save, admin login fails, or key pages return 500 and cannot be fixed within 30 minutes.

## 8. Checks that depend on the live server

1. **Visitor IP behind Cloudflare.** The app has no trusted-proxy setting. If the server does not restore the real IP (`mod_remoteip` / `CF-Connecting-IP`), all visitors share a few Cloudflare IPs, and the form limit (10 posts per 10 minutes per IP) and admin lockout would hit real users. Verify by looking at the IP stored in `page_views`.
2. `/blog/<slug>/` (trailing slash, the old WordPress form) must 301 to `/blog/<slug>`.
3. HTTPS redirect and `apcaindia.com` -> `www` still work.
4. Add security headers (HSTS, `X-Frame-Options`, `X-Content-Type-Options`).
5. Set up a daily database + uploads backup.

## 9. First week

- Watch `storage/logs/laravel.log` and the web server's 404 log; add redirects in `config/redirects.php`.
- Compare enquiry volume with the previous week.
- Keep the old site backup for at least 30 days.
