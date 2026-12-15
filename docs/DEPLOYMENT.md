# Deployment

The original production cutover plan (Laravel 12 replacing the legacy Laravel 7 app, PHP 8.0 → 8.3 requirement, rollback) is in the **root file `DEPLOYMENT.md`**. This file records what was actually done and verified.

## Demo server (verified 2026-11-18)
| Item | Value |
|---|---|
| URL | https://demo.karmatech.in |
| Server | aaPanel (Ubuntu 24), 7 PHP sites on one host, Apache 2.4, PHP 8.3 |
| Site root | `/www/wwwroot/demo.karmatech.in` (no `.git`; files owned by `www`) |
| Database | `sql_demo_karmatech_in` (host 127.0.0.1) — credentials are in the site's `.env` (never copy them into docs/chat) |
| Panel access | aaPanel web login (session link in the URL, expires). A root terminal is available inside the panel. |
| Panel backup | the site had 1 older panel backup before 2026-11-18 |

## What was deployed on 2026-11-18 (all from local work of 2026-11-17)
Method: a small package built by `docs/deploy/build_demo_package.php` (insert-only SQL + image-fetch script + 4 views) uploaded as `deploy.zip` via the panel, then run in the panel terminal. Images were downloaded server-side from the live sites instead of uploading ~150 MB.
1. **Backups first** → `/root/apca_backup_20261118/tables.sql` (tbl_blog, tbl_blog_category, tbl_seo) and `/root/apca_backup_20261118/views/` (4 original views).
2. **DB (insert-only, `NOT EXISTS` guards):** +239 blog posts (published), +1 category (`Pastry School`), +264 `tbl_seo` rows. Result: tbl_blog 10 → 249 (242 live), categories 5 → 6, tbl_seo 15 → 279.
3. **Images:** 358 fetched (blog images into `public/assets/upload/blog/`, static images into `public/assets/images/`), 0 failed.
4. **Views replaced:** `header/header.blade.php`, `header-home`, `header-fixed` (title + meta tags), `footer/footer.blade.php` (white logo). View cache cleared as user `www` (`sudo -u www php artisan view:clear`).
5. **Cleanup:** `deploy.zip` removed from the site root.
6. **Verified over HTTP:** `/`, `/faq`, `/bangalore`, `/blog`, a blog post → 200 with expected titles; `/blog` lists 242 posts; logos/icons/blog image → 200.
Not done on demo: removal of the empty `blog/dummy-page` SEO row.

## Second deployment — 2026-11-18 (FAQs + centre pages + footer)
Package: `docs/deploy/build_demo_package_2.py` → `deploy2.zip` (22 KB; SQL + 7 code files + an image-fetch script), uploaded through the panel and run in the panel terminal.
1. **Backups first** → `/root/apca_backup_20261118_2/tbl_faqs.sql` and `/root/apca_backup_20261118_2/files/…` (the 5 files that were replaced). Before overwriting, the demo's 5 files were checksum-matched (CR-stripped md5) against the local baseline — identical, so nothing on the server was lost.
2. **DB (insert-only, `NOT EXISTS`):** `tbl_faqs` 13 → **40** (27 live-site FAQs, plain text); `home=1` still 4.
3. **Code copied** (owner `www`): `app/Http/Controllers/Front/AboutusController.php`, `config/centres.php` (new), `resources/views/aboutus/{bangalore,gurgaon,mumbai}.blade.php`, `resources/views/aboutus/partials/centre-body.blade.php` (new), `resources/views/footer/footer.blade.php`.
4. **Images:** 16 centre photos downloaded server-side into `public/assets/images/centres/{bangalore,gurgaon,mumbai}/` (16 ok, 0 failed).
5. `php -l` OK on the controller and config; `sudo -u www php artisan config:clear` + `view:clear`; `deploy2.zip` removed.
6. **Verified over HTTP:** `/`, `/faq`, `/bangalore`, `/gurgaon`, `/mumbai`, `/delhi`, `/blog` → 200 with expected titles; `/faq` lists items 1–40 (no double-escaped `&amp;amp;`); each centre page shows its course cards, intakes, gallery (Bangalore also the YouTube embed) and the APPLY NOW button; footer shows Bangalore/Gurugram/Mumbai/Delhi (internal) and Malaysia → apcamalaysia.com; centre images → 200.

## Third deployment — 2026-11-18 (Delhi page + blog redirects + sitemap)
Package: `docs/deploy/build_demo_package_3.py` -> `deploy3.zip` (14 KB, **code only: no database change, no new images**), uploaded through the panel, applied in the panel terminal.
1. **Backups first** -> `/root/apca_backup_20261118_3/files/…` (the 4 existing files that were replaced). Before overwriting, their CR-stripped md5 were compared with the git baseline: `routes/web.php` 284f66ea, `AboutusController.php` ec221afe, `config/centres.php` 294dc2fb, `delhi.blade.php` d46a0b97 — all identical, and the 2 new files did not exist.
2. **Files copied** (owner `www`): `routes/web.php`, `app/Http/Controllers/Front/AboutusController.php`, `app/Http/Controllers/Front/SitemapController.php` (new), `config/centres.php`, `config/redirects.php` (new), `resources/views/aboutus/delhi.blade.php`.
3. `php -l` OK on all 6; `sudo -u www php artisan route:clear`, `config:clear`, `view:clear`; `deploy3.zip` removed.
4. **Verified over HTTP:** `/`, `/delhi`, `/bangalore`, `/gurgaon`, `/mumbai`, `/faq`, `/blog` -> 200 with expected titles; `/delhi` shows the live content, intakes, gallery and APPLY NOW; the 13 old blog slugs and `/blog/category|author|page|tag/…` -> **301** to the right targets; old trailing-slash URLs take **2 hops** on Apache (slash, then redirect) and end at 200; `/sitemap.xml` -> 200 `application/xml`, **289 URLs, all 289 return 200 on the demo**.

## Fourth deployment — 2026-12-07 (LeadSquared CRM)
Package: `docs/deploy/build_demo_package_4.py` -> `deploy4.zip` (5 KB, code only; **no keys inside** — the owner put the `LEADSQUARED_*` values in the server `.env` himself).
1. **Checks + backups first:** server `.env` has `LEADSQUARED_ACCESS_KEY` / `LEADSQUARED_SECRET_KEY` set (only lengths were printed), host `https://api-in21.leadsquared.com/v2/`, optional field mappings empty. Controllers backed up to `/root/apca_backup_20261207_crm/files/…`; their CR-stripped md5 matched the git baseline (`ContactusController` 0041e01c, `FooterController` d0a0e16c); the 2 new files did not exist.
2. **Files copied** (owner `www`): `app/Services/LeadSquaredService.php` (new), `config/leadsquared.php` (new), `app/Http/Controllers/Front/ContactusController.php`, `app/Http/Controllers/Front/FooterController.php`. `php -l` OK; `config:clear` + `route:clear` as `www`; the service reports `isConfigured() = yes`; `deploy4.zip` removed.
3. **End-to-end test (with the owner's OK):** one test Apply Now submission → HTTP 200 thank-you → saved as `contactus` id **24** → log `[LeadSquared] lead captured`, LeadSquared lead id `0b194f31-8833-4adf-843e-9d936834d4e6`, `created: true`. (Test rows #24–25 and the test lead were deleted on 2026-12-07.)
4. Observation: the demo logs as `local.INFO`, i.e. the demo `.env` has `APP_ENV=local` (see SECURITY.md #6 — check `APP_DEBUG` there).

## Fifth deployment — 2026-12-07 (LeadSquared field mapping)
1. Backups: `/root/apca_backup_20261207_crm2/LeadSquaredService.php` and `/root/apca_backup_20261207_crm2/env.bak` (chmod 600 — contains the keys; delete when no longer needed). The live service matched the committed version (md5 fdf8f79b).
2. Installed the updated `app/Services/LeadSquaredService.php` (several values may share one LeadSquared field → labelled lines); `php -l` OK.
3. Server `.env`: only the field-name lines changed — `LEADSQUARED_FIELD_PROGRAM=mx_Program`, `..._DATETIME=Notes`, `..._QUESTIONS=Notes`, `..._FORM=mx_Landing_Page` (keys untouched); `config:clear` as `www`.
4. Verified: a second test submission (contactus #25) → `[LeadSquared] lead captured`, `created: false` (existing test lead updated, no duplicate); in LeadSquared the lead (Lead Number 407307) shows Program, Notes (date + questions) and Landing Page as expected.

## Sixth deployment — 2026-12-07 (go-live blockers 1+2, Industrial Visit, missing titles)
Package: `docs/deploy/build_demo_package_6.py` -> `deploy6.zip` (5.1 MB: 9 code files, 26 photos, `apply_seo_missing_pages.sql`).
1. **Backups first:** `/root/apca_backup_20261207_golive/` — `files/…` (6 replaced files; CR-stripped md5 matched the git baseline: routes 2248bef4, Blogpage 3bdcaf97, Courses c87dbe82, Categories a6ece563, Footer 80229448, Sitemap 242da99a), `tbl_seo.sql` (279 rows), `env.bak` (chmod 600; contains keys — delete when done).
2. Files copied (owner `www`), `php -l` OK; SEO SQL applied (tbl_seo 279 → 302).
3. **`.env`: `APP_ENV=local` → `production`, `APP_DEBUG=true` → `false`**; `config:clear`, `route:clear`, `view:clear` as `www`; zip removed.
4. Verified over HTTP: fixed routes return 200/301/404 as intended; error pages contain no stack trace; blog search returns results; new titles render; **all 290 sitemap URLs → 200**.

## State of the demo vs local (2026-11-18)
The demo matches the local code and data except: the empty `blog/dummy-page` SEO row (still on demo) and `docs/` (not deployed). Production: untouched.

## Rollback (demo) — first deployment
```bash
cd /www/wwwroot/demo.karmatech.in
export MYSQL_PWD=<from .env>; mysql -h127.0.0.1 -u<user> sql_demo_karmatech_in < /root/apca_backup_20261118/tables.sql
cp /root/apca_backup_20261118/views/header*.php resources/views/header/ ; cp /root/apca_backup_20261118/views/footer.blade.php resources/views/footer/
sudo -u www php artisan view:clear
```
(Restoring `tables.sql` also removes the imported posts. Downloaded blog images can stay.)

## Seventh deployment — 2026-12-07 (go-live audit fixes: redirects, server settings, SEO)
Package: `docs/deploy/build_demo_package_13.py` -> `deploy13.zip` (37 files + `manifest.txt` with each file's committed CR-stripped md5; the install loop aborts if any file differs). Smaller one-file deploys earlier the same day (deploy9–12: campus list, header hover, form validation, date picker) are recorded in CHANGELOG.md.
1. Backups: `/root/apca_backup_20261207_seo/` (the 36 replaced files, same paths). New file: `resources/views/header/partials/seo.blade.php`.
2. **Server `.env` (demo):** `APP_URL` `http://localhost` → `https://demo.karmatech.in`, `LOG_LEVEL` `debug` → `error`, `SESSION_SECURE_COOKIE` empty → `true` (no `.env` copy made; old values are listed here for rollback).
3. **`config:cache` and `route:cache` are now ON** on the demo. ⚠ After ANY later change to `.env`, `config/*` or `routes/*`, run `sudo -u www php artisan config:cache && sudo -u www php artisan route:cache` (or `optimize:clear`), otherwise the old values/routes stay in effect.
4. Deleted `/root/apca_backup_20261207_crm2/env.bak` and `/root/apca_backup_20261207_golive/env.bak` (contained keys). Not touched: `/root/clicksthatmatter.env.bak*` (another project on the same server).
5. Verified: all 315 URLs of the live www.apcaindia.com sitemap → 200 on the demo (69 `.html` now 301 to their new page); page titles render identically (computed styles compared against the old markup at 1536px and 390px); 0 log errors after deploy.

**Rollback:** copy files back from `/root/apca_backup_20261207_seo/`, `rm resources/views/header/partials/seo.blade.php`, restore the three `.env` values above, then `sudo -u www php artisan optimize:clear`.

## Production
Not deployed. Before any production change: backup, dry run of importers, explicit approval. PHP on production was 8.0 per the root `DEPLOYMENT.md` — Laravel 12 needs 8.2+ **(not re-verified)**.

## Eighth deployment — 2026-12-07 (News & Events, admin SEO screen, enquiry columns, gallery paths, course menu)
Package: `docs/deploy/build_demo_package_14.py` -> `deploy14_part1.zip` + `deploy14_part2.zip` (111 files incl. 74 news images; split because the browser upload limit is 10 MB; manifest checked: 0 mismatches).
1. DB backup: `/root/apca_backup_20261207_news/db_before_deploy14.sql.gz` (full `mysqldump --single-transaction`).
2. SQL run in this order: `create_tbl_news.sql`, `seed_tbl_news.sql` (55 rows: 47 In the News, 3 Events, 5 Newsletter), `courses_menu_columns.sql` (5 courses in menu).
3. Files: replaced files backed up to `/root/apca_backup_20261207_news/files/` (same paths); then `view:clear`, `config:cache`, `route:cache`.
4. Verified: `/`, `/news`, `/news/graduation-day`, `/gallery` (images load), `/faq`, `/bangalore`, a course page → 200; unpublished course → 404; the 3 old event `.html` URLs → 301 to `/news/...`; `/news-details` → 301 `/news`; menu identical (5 items); admin News/SEO pages require login; 0 log entries after deploy.

**Rollback:** copy files back from `/root/apca_backup_20261207_news/files/`, delete the NEW files listed in the manifest (`/root/apca_pkg14/manifest.txt`, marked NEW), `sudo -u www php artisan view:clear && config:cache && route:cache`; DB: restore the dump, or `DROP TABLE tbl_news` (the extra `courses` columns are harmless to the old code).

## Ninth deployment — 2026-12-07 (/newsletter page)
Package: `docs/deploy/build_demo_package_15.py` -> `deploy15_part1.zip` (8 files; manifest check 0 problems). SQL: `2026-12-07_seo_newsletter.sql` (insert-only, 1 row). Backup of replaced files: `/root/apca_backup_20261207_newsletter/files/`. Then `view:clear`, `config:cache`, `route:cache`.
Verified: `/newsletter` 200 (5 issues, title "Newsletter - APCA India", PDF inline), `newsletter.html` 301 → `/newsletter`, 5 Newsletter cards on `/news` link to `/newsletter#…`, sitemap entry.
**Rollback:** copy files back from the backup, `rm resources/views/aboutus/newsletter.blade.php`, rebuild caches; optional `DELETE FROM tbl_seo WHERE url_slug='newsletter'`.

## Tenth deployment — 2026-12-07 (admin clean-up)
Package: `docs/deploy/build_demo_package_16.py` -> `deploy16_part1.zip` (19 admin files; manifest check 0 problems; no database change). Backup: `/root/apca_backup_20261207_admin/files/`. Then `view:clear` (no route/config change).
Verified on the demo: Enquiries / Leads page with filters + counts (18 enquiries, 4 forms), "Welcome, <name>", India logo in the admin header, renamed headings, login tab title "Admin Login - APCA India".
**Rollback:** copy files back from the backup, `sudo -u www php artisan view:clear`.

## Eleventh deployment — 2026-12-07 (admin pager + sidebar dropdowns)
Package: `docs/deploy/build_demo_package_17.py` -> `deploy17_part1.zip` (49 files; manifest check 0 problems; no database change), then `common-file/header.blade.php` once more (cache-busting `custom.css?v=<filemtime>`, so browsers load the new admin CSS). Backup: `/root/apca_backup_20261207_pager/files/`. Then `view:clear`.
Verified on the demo: "Home Page" dropdown opens; Chef Educators page 2 shows rows 11–20 and "Showing 11–20 of 51" with numbered buttons; no "Total Record" line left.
**Rollback:** copy files back from the backup, `rm -r resources/views/vendor/pagination`, `sudo -u www php artisan view:clear`.

## Twelfth deployment — 2026-12-07 (admin design: top bar, grouped sidebar, font/colours/icons, premium pass)
Package: `docs/deploy/build_demo_package_18.py` -> `deploy18_part1.zip` (52 files; manifest check 0 problems; no database change), then `public/admin_assets/css/custom.css` once more (sticky top bar). Backup: `/root/apca_backup_20261207_design/files/` (the first custom.css from deploy18 as `custom.css.deploy18`). Then `view:clear`.
Verified on the demo: dashboard cards, Chef Educators list (navy sidebar, orange active item, icon buttons, + Add button), News form (panel, Back/Add bar), Libre Franklin font, top bar stays on scroll.
**Rollback:** copy the files back from the backup, `sudo -u www php artisan view:clear`.

## Thirteenth deployment — 2026-12-07 (admin forms: titles, breadcrumb, two columns)
Package: `docs/deploy/build_demo_package_19.py` -> `deploy19_part1.zip` (26 files; manifest check 0 problems; no database change). Backup: `/root/apca_backup_20261207_forms/files/`. Then `view:clear`.
Verified on the demo: Add Blog and Add Home Program show the new title, breadcrumb and two-column layout.
**Rollback:** copy the files back from the backup, `sudo -u www php artisan view:clear`.

## Fourteenth deployment — 2026-12-07 (admin: breadcrumbs removed, text clean-up, one scrollbar)
Package: `docs/deploy/build_demo_package_20.py` -> `deploy20_part1.zip` (53 files; manifest check 0 problems; no database change). Backup: `/root/apca_backup_20261207_textclean/files/`. Then `view:clear`.
Verified on the demo: Blogs list titled "Blogs", no breadcrumb, "+ Add Blog", description plain text without "Read more", one scrollbar (wrapper no longer scrolls), 20px gap both sides.
**Rollback:** copy the files back from the backup, `sudo -u www php artisan view:clear`.

## Fifteenth deployment — 2026-12-07 (admin dashboard redesign)
Package: `docs/deploy/build_demo_package_21.py` -> `deploy21_part1.zip` (3 files: `Admin/AuthController.php`, `admin/dashboard.blade.php`, `admin_assets/css/custom.css`; manifest check 0 problems; `php -l` clean; no database change). Backup: `/root/apca_backup_20261207_dashboard/files/`. Then `view:clear`.
Verified on the demo: greeting + quick actions, key numbers (site visits 14,009 in 30 days, +132%), enquiries-per-week bars, latest enquiries, top pages (30 days), content tiles.
**Rollback:** copy the 3 files back from the backup, `sudo -u www php artisan view:clear`.

## Sixteenth deployment — 2026-12-07 (admin users, roles & permissions; bcrypt passwords; sidebar height)
Package: `docs/deploy/build_demo_package_22.py` -> `deploy22_part1.zip` (19 files, 11 new; manifest check 0 problems; `php -l` clean on all PHP files).
1. DB backup: `/root/apca_backup_20261207_roles/db_before_deploy22.sql.gz` (full `mysqldump --single-transaction`).
2. SQL: `database/schema/2026-12-07_admin_roles.sql` (run from the unpacked package, before the code). Result: 4 roles (permissions 0/27/13/11; Super Admin needs none), both demo users (superadmin, admin) → Super Admin, active.
3. Files: replaced files backed up to `/root/apca_backup_20261207_roles/files/`; then `view:clear`, `config:cache`, `route:cache` (5 `admin/users` routes listed).
4. Verified as superadmin: Settings → Users (2 users, Super Admin) and Roles & permissions (4 roles) render; dashboard, blog list, enquiries, SEO, role/user forms, news form, intake calendar, course pages → 200; the sidebar's last item (Roles & permissions) is on screen; public `/`, `/blog`, `/news`, `/faq`, `/contact-us` → 200; no new errors in the log.
Demo passwords stay md5 until each user's next login, then are upgraded to bcrypt automatically.
**Rollback:** copy files back from `/root/apca_backup_20261207_roles/files/`, delete the NEW files in `/root/apca_deploy22/manifest.txt`, `view:clear && config:cache && route:cache`. DB: the new tables/columns are harmless to the old code; to remove them restore the dump. Note: passwords already upgraded to bcrypt do not work with the old md5-only code — restore the `users` table from the dump if rolling back the code.

## Seventeenth deployment — 2026-12-07 (login limit, My account, idle sign-out, login page + India photo, jQuery once, upload checks, form spam protection, SEO label)
Package: `docs/deploy/build_demo_package_23.py` -> `deploy23_part1.zip` (46 files, 6 new incl. `public/bg-login-india.jpg`; manifest check 0 problems; `php -l` clean). No database change.
Demo cache checked first: `CACHE_STORE=file` works (needed by the login / form rate limits).
Backup of replaced files: `/root/apca_backup_20261207_security/files/`. Then `view:clear`, `config:cache`, `route:cache` (2 `admin/account` routes).
Verified: My account renders; dashboard, blog list/create (CKEditor 2), enquiries, users, SEO: jQuery 3.2.1 loaded once, Bootstrap modal present; sidebar "SEO"; login page shows the APCA India photo; `/` and `/bangalore` carry the form trap (2 forms each); `/faq.html` still redirects; no new log errors.
Note: the aaPanel "Confirm Upload" button moves with the window height; check the dialog before confirming (a first attempt did not upload).
**Rollback:** copy files back from the backup, delete the NEW files in `/root/apca_deploy23/manifest.txt`, `view:clear && config:cache && route:cache`.

## Eighteenth deployment: demo (2026-12-09), deploy24

Package `docs/deploy/build_demo_package_24.py` -> `deploy24_part1.zip` (10 files). Uploaded to `/root`; the zip md5 and every server file's md5 matched git before installing.

- **Files:** `responsive.css`, `style.css` (phone logo size, justified home text), 3 header templates (CSS `?v=` stamp), `footer.blade.php` (address removed), `home.blade.php` (empty LEARN MORE button removed), `program_home.blade.php` (line breaks), plus 2 new images in `public/assets/upload/homeprogram/`.
- **Database (3 updates, by `uniqueid`, run after the files):** `tbl_homeprogram` image of `4868406f062d151` and `2568406f2aae803` -> the two new image files; duration of `2668e49b1360580` -> `PART-TIME CERTIFICATE PROGRAM`. Live needs the same 3 updates (or re-select the images in admin Home -> Programs).
- **Backup:** `/root/apca_backup_20261209_homepage/` holds the old files (`files/`), `tbl_homeprogram_before.sql` and the zip.
- **Rollback:** copy the files from `files/` back to the site, delete the 2 new images, restore the table with `mysql ... < tbl_homeprogram_before.sql`, then `php artisan view:clear` as `www`.
- **Verified on demo:** footer address gone, empty LEARN MORE gone, phone logo 112x56 (ends at 65px in a 75px header), both new images load, labels correct, intro text justified.
- **Open question:** the two Malaysia photos carry a "City & Guilds Certification" badge; not verified whether APCA India offers it.

## Nineteenth deployment: demo (2026-12-09), deploy25

Package `docs/deploy/build_demo_package_25.py` -> `deploy25_part1.zip` (5 files). Zip md5 and every server file's md5 matched git before installing; `php -l` passed on the PHP files.

- **Files:** new `app/Http/Middleware/LazyLoadImages.php`, `bootstrap/app.php` (registers it in the `web` group), `public/assets/css/responsive.css`, `resources/views/blogpage/blog.blade.php` (Load more, alt text), `resources/views/footer/footer.blade.php` (floating ENQUIRE NOW hides over forms). Then `php artisan view:clear` as `www` (no route/config cache change needed).
- **Database:** 1 data update by `uniqueid` (`tbl_homeprogram.duration` "9 MONTHS PROGRAM (FULL TIME)" -> "9 MONTHS PROGRAM" for `4868406f062d151`, `2568406f2aae803`). Live needs the same 2 edits (or edit in admin Home -> Programs).
- **Backup:** `/root/apca_backup_20261209_phone/` holds the old files (`files/`), `tbl_homeprogram_before.sql` and the zip.
- **Rollback:** copy the files from `files/` back, delete `LazyLoadImages.php`, restore the table from the SQL, `view:clear`. Note `bootstrap/app.php` must go back together with deleting the middleware, otherwise the site errors.
- **Verified on demo:** /blog shows 12 of 242 posts and "Load more" shows 12 more; 256 of 262 blog images lazy; no "Blog Image" alt; home has lazy images, footer address gone, labels correct; /admin-login and /sitemap.xml untouched; 10 public pages return 200 without errors.
- **No image or video was compressed or resized.**

## Twentieth deployment: demo (2026-12-09), deploy26

Package `docs/deploy/build_demo_package_26.py` -> `deploy26_part1.zip` (1 file: `app/Services/ImageUploadService.php`). Zip md5 and the server file's md5 matched git before installing; `php -l` passed.

- **What:** admin uploads are stored exactly as sent (the resize/re-compress step was removed, owner request: image quality must not drop). No database change.
- **Demo check:** only 2 files on the demo were uploaded since 2026-12-07 with the admin naming pattern (the two Malaysia course photos, placed at full size by hand), so no demo image was optimised. /admin-login, /, /blog, /contact-us, /courses, /faq return 200.
- **Backup:** `/root/apca_backup_20261209_uploads/` (old file + zip). **Rollback:** copy `files/.../ImageUploadService.php` back. No view/config cache change needed.
- **Live:** include this file in the cutover; no extra step.

## Twenty-first deployment: demo (2026-12-09), deploy27 - intake dates

Package `docs/deploy/build_demo_package_27.py` -> `deploy27_part1.zip` (2 files: `config/centres.php`, `database/schema/2026-12-09_intake_dates.sql`). Zip md5 and the server's `centres.php` md5 matched git before installing; `php -l` passed.

- **Order on the server:** copy files -> `php artisan config:cache` + `view:clear` as `www` (the demo caches config, `centres.php` is a config file, so the cache MUST be rebuilt) -> back up the `courses` table -> run the SQL file (data only, re-runnable).
- **Dates:** copied from the live site's centre pages (www.apcaindia.com, read 2026-12-09); see CHANGELOG for the list. Delhi unchanged (live Delhi is outdated too). To confirm with the client: Gurgaon Full Time Culinary "24th May 2027", Delhi dates.
- **Backup:** `/root/apca_backup_20261209_intake/` (old `centres.php`, `courses_before.sql`, zip). Earlier the same day the "Fubruary" typo fix was applied to the demo with its own backup `/root/apca_backup_20261209_coursetypo/`.
- **Rollback:** copy the old `centres.php` back, `config:cache`, restore `courses` from `courses_before.sql`.
- **Verified on demo:** /gurgaon, /mumbai, /bangalore intake lists and the 5 course pages show the new dates; no "Fubruary" left.
- **Live:** run the same SQL file and deploy `centres.php` (then `config:cache`) at cutover, or edit in admin Course Pages.

## Twenty-second deployment: demo (2026-12-14), deploy28 - header logo, H1 headings

Package `docs/deploy/build_demo_package_28.py` -> `deploy28_part1.zip` (6 files: `style.css`, the 4 centre views, `database/schema/2026-12-09_h1_titles.sql`). Zip md5 and server file md5s matched git before installing; the demo's 3 old headings were as expected (nothing edited there was overwritten).

- **Server:** copy files (chown www) -> `view:clear` -> run the SQL with `--default-character-set=utf8mb4` (one heading has a curly apostrophe). No config change.
- **Backup:** `/root/apca_backup_20261214_h1logo/` (old files, `tables_before.sql` = `courses` + `tbl_content`, zip).
- **Rollback:** copy the old files back, `view:clear`, restore the two tables from `tables_before.sql`.
- **Verified on demo:** all 7 pages show the new H1; logo 156x81 ending at 91px in the 98px header, plain and scrolled.
- **Live:** same files + SQL at cutover.

## Twenty-third deployment: demo (2026-12-14), deploy29 - fixes from the all-pages test

Package `docs/deploy/build_demo_package_29.py` -> `deploy29_part1.zip` (19 files: views, `style.css`, `responsive.css`). Zip md5 matched; all 19 server files matched git before installing. No database or config change.

- **Server:** copy files (chown www) -> `view:clear`.
- **Backup / rollback:** old files in `/root/apca_backup_20261214_alltest/files/`; copy back and `view:clear`.
- **Verified on demo:** 12 pages return 200; Gurgaon/Delhi/Contact at 360 and 768px: no sideways scroll, H1 visible, hero buttons inside the banner.
- **Live:** same files at cutover.

## Twenty-fourth deployment: demo (2026-12-14), deploy30 - tablet banners, header readability

`docs/deploy/build_demo_package_30.py` -> `deploy30_part1.zip` (`public/assets/css/responsive.css` only). Server file matched git before installing. No database, config or cache step (the stylesheet link carries a file-time version).

- **Backup / rollback:** `/root/apca_backup_20261214_banners/files/`; copy the file back.
- **Verified on demo:** banners 360/480/540px at 768-990px; desktop header shade present.
- **Live:** same file at cutover.

## Twenty-fifth deployment: demo (2026-12-14), deploy31 - India wording, Accommodation spelling

`docs/deploy/build_demo_package_31.py` -> `deploy31_part1.zip` (7 views + `database/schema/2026-12-14_wording.sql`). The 7 server files matched git before installing.

- **Server:** copy files (chown www) -> run the SQL -> `view:clear`.
- **Backup:** `/root/apca_backup_20261214_wording/` (old views, `tables_before.sql` = `tbl_pages` + `tbl_seo`, zip). Rollback: copy views back, restore the two tables, `view:clear`.
- **Verified on demo:** 7 pages 200 with none of the old wording; founder heading says India.
- **Live:** same files + SQL at cutover.

## Twenty-sixth deployment: demo (2026-12-14), deploy32 - Achievements Gallery

`docs/deploy/build_demo_package_32.py` -> `deploy32_part1..9.zip` (view, `config/achievements.php`, 94 photos). No database change.

- **Server:** copy photos, config and view (chown www) -> `config:cache` -> `view:clear`.
- **Backup:** `/root/apca_backup_20261214_gallery/` (old view + zips). Rollback: copy the view back, delete `config/achievements.php` and `public/assets/upload/achievements/`, `config:cache`, `view:clear`.
- **Verified on demo:** 18 awards, 94 photos all load (63.0 MB), no lorem ipsum, viewer opens.
- **Photos are not in git.** For the live cutover (or any new checkout) copy `public/assets/upload/achievements/` separately, from the demo server or the zips; otherwise the page shows broken images.

## Twenty-seventh deployment: demo (2026-12-14), deploy33 - Achievements list page

`docs/deploy/build_demo_package_33.py` -> `deploy33_part1.zip` (`achivements.blade.php`, `achivements-gallery.blade.php`). Needs deploy32 (config and photos). No database change.

- **Server:** copy the two views (chown www) -> `view:clear`.
- **Backup:** `/root/apca_backup_20261214_achlist/` (old views + zip).
- **Verified on demo:** 18 rows, 13 "View Highlights", photos load, no lorem ipsum, a highlight link lands on that award in the gallery.

## Twenty-eighth deployment: demo (2026-12-14), deploy34 - footer links, redirects, 9 blog posts

`docs/deploy/build_demo_package_34.py` -> `deploy34_part1.zip` (footer view, `config/redirects.php`, `database/schema/2026-12-14_blog_posts.sql`, 9 blog images).

- **Server:** copy files (chown www) -> run the SQL (`--default-character-set=utf8mb4`) -> `config:cache` -> `route:cache` (routes are cached on the demo) -> `view:clear`.
- **Backup:** `/root/apca_backup_20261214_blogs/` (old files, `tables_before.sql` = `tbl_blog` + `tbl_seo`, zip).
- **Verified on demo:** 9 posts 200 with images, 7 redirects land on the right page, footer has the call link and the new YouTube link.
- **Live cutover:** run the same SQL and copy `public/assets/upload/blog/` (not in git).

## Twenty-ninth deployment: demo (2026-12-14), deploy35 - Achievements link in footer

`docs/deploy/build_demo_package_35.py` -> `deploy35_part1.zip` (footer view only). Copy (chown www) -> `view:clear`. Backup `/root/apca_backup_20261214_footerach/`. Verified: footer link opens `/achivements` (200).

## Thirtieth deployment: demo (2026-12-14), deploy36 - security updates, hidden blog fix

`docs/deploy/build_demo_package_36.py` -> `deploy36_part1.zip` (`BlogpageController.php`, `composer.lock`). No database change.

- **Server:** build the new `vendor/` in a staging folder (`composer install --no-dev --optimize-autoloader --no-scripts --no-plugins` with copies of `composer.json`, the new lock, `app/`, `database/`) -> swap it in -> delete `bootstrap/cache/packages.php` and `services.php` -> `package:discover`, `config:cache`, `route:cache`, `view:clear`.
- **Changed on the demo:** Laravel 12.62.0 -> 12.77.0; dev packages (phpunit, pint, ...) are no longer installed there (46 MB instead of 83 MB).
- **Backup:** `/root/apca_backup_20261214_security/` (old `vendor/`, `bootstrap_cache/`, old files). Rollback: move the old `vendor` back, restore the two files and the cache folder, `view:clear`.
- **Verified:** public pages 200, hidden post 404, `/admin-login` 200, no errors in the log. Not tested on demo: admin create/upload after the update.

## Thirty-first deployment: demo (2026-12-14), deploy37 - admin delete buttons

`docs/deploy/build_demo_package_37.py` -> `deploy37_part1.zip` (20 admin list views). Copy (chown www) -> `view:clear`. Backup `/root/apca_backup_20261214_delete/`.

Verified on the demo (owner logged in): placement partner create with image upload, edit, and delete with the real button; the test entry is gone (17 partners as before). The uploaded test image `public/assets/upload/placementpartners/*_test-partner.png` is left on disk. The other 19 delete buttons use the same change but were not clicked.

## Thirty-second deployment: demo (2026-12-14), deploy38 - redirect old flyer and intake pages

`docs/deploy/build_demo_package_38.py` -> `deploy38_part1.zip` (`routes/web.php`, `SitemapController.php`). Copy (chown www) -> `route:cache`. Backup `/root/apca_backup_20261214_redirect/`.

Verified on the demo: `/program-flyers` and `/academic-intake-calendar` answer 301 to `/academy-resource`; `/academy-resource` and `/courses` 200; neither old page in `sitemap.xml`.

## Thirty-third deployment: demo (2026-12-14), deploy39 - cookie banner and privacy policy

`docs/deploy/build_demo_package_39.py` -> `deploy39_part1.zip` (`config/tracking.php`, `cookie-consent.blade.php` new; `footer.blade.php`, `privacy-policy.blade.php`). `install` (owner www) -> `config:cache` + `view:clear`. Backup `/root/apca_backup_20261214_cookie/` (the two changed files; the two new ones are simply deleted to roll back).

Verified on the demo: banner present on `/`, `/privacy-policy`, `/courses`, `/contact-us` (200); policy shows the DPDP Act and no 2010 Act. No tracking IDs are set on the demo. Accept/Reject behaviour was tested locally.

## Thirty-fourth deployment: demo (2026-12-14), deploy40 - remove the /courses mock-up

`docs/deploy/build_demo_package_40.py` -> `deploy40_part1.zip` (5 changed files; `delete.txt` lists the two `courses.blade.php` views). Copy (chown www); move the two views into the backup folder -> `config:cache` + `route:cache` + `view:clear`. Backup `/root/apca_backup_20261214_courses/`.

Verified on the demo: `/courses` and `/intensive-pastry.html` 301 to `/apca-programs` (200); unknown page 404; `/course/12-weeks-intensive-course` 200; `/courses` not in `sitemap.xml`.

## Demo upload (2026-12-14): 11 missing blog images

Old imported post images present locally but not on the demo (`public/assets/upload/blog/6afc5b*`, not in git). Copied as `deploy41_blogimages.zip`; 11 installed, none overwritten. Verified: all 245 blog images on `/blog` load.

## Thirty-fifth deployment: demo (2026-12-15), deploy42 - footer links, gallery Videos, old .html URLs kept, blog trailing slash

`docs/deploy/build_demo_package_42.py` -> `deploy42_part1.zip` (11 changed files + new `app/Http/Middleware/KeepHtmlUrls.php` and `database/schema/2026-12-15_gallery_videos.sql`). Copy (chown www) -> `config:cache` + `route:cache` + `view:clear`. Backup `/root/apca_backup_20261215_urls/` (the changed files, plus `tbl_gallery_before.sql` = 30 rows). DB: `2026-12-15_gallery_videos.sql` run once (5 video rows, `tbl_gallery` 30 -> 35). nginx needed no change: `/blog/slug/` already answered 200 on the demo. Verified against the 315 live-sitemap URLs: 30 kept `.html` pages 200 (canonical = the same URL), 138 blog posts + `/blog/` 200 with slash canonical; 39 `.html` still 301 by design; 93 old WordPress author/category/page URLs 301 to `/blog`; 13 blog posts 301 (the import renamed their slugs). Admin "Videos (YouTube)" form not clicked through on the demo (needs the owner's login).
Rollback: copy the backup files back (delete `KeepHtmlUrls.php`), `config:cache` + `route:cache` + `view:clear`; `DELETE FROM tbl_gallery WHERE category='videos'`.

## Thirty-sixth deployment: demo (2026-12-15), deploy43 - footer Job Opportunities link, remove /career-opportunities

`docs/deploy/build_demo_package_43.py` -> `deploy43_part1.zip` (4 changed files; `delete.txt` lists `aboutus/career-opportunities.blade.php`). Copy (chown www); move the view into the backup folder -> `config:cache` + `route:cache` + `view:clear`. Backup `/root/apca_backup_20261215_career/`. Verified on the demo: `/career-opportunities` 404 (live is 404 too), `/career` and `/career.html` 200, footer shows `career.html` Job Opportunities, sitemap has no career-opportunities.

## At go-live: tracking tags
Set `GTM_ID` / `GOOGLE_ADS_ID` / `META_PIXEL_ID` in the server `.env`, then `php artisan config:cache`. Do not paste tag snippets into views: they would run before consent. If the Ads tag or Pixel is inside the GTM container, set only `GTM_ID`.

## Next deployment (template — kept for reference; deployed as the eighth deployment above)
Order matters: the code queries `tbl_news`, so create the table first.
1. Back up the database (`mysqldump`), as in earlier deployments.
2. `mysql ... < database/schema/2026-12-07_create_tbl_news.sql` (creates the empty table; touches nothing else).
3. `mysql --default-character-set=utf8mb4 ... < database/schema/2026-12-07_seed_tbl_news.sql` (55 items; `INSERT IGNORE`, safe to re-run).
3b. `mysql --default-character-set=utf8mb4 ... < database/schema/2026-12-07_courses_menu_columns.sql` (adds 3 menu columns to `courses` and fills them; run ONCE — a second run fails on the ALTER). Without it every page fails, because the header menu reads these columns.
4. Deploy the code including `public/assets/upload/news/` (74 images, 11 MB) and `config/news.php`; then `config:cache`, `route:cache`, `view:clear` (new routes + config).
5. Check `/news`, `/news/graduation-day`, `/gallery`, `/admin/news/listing`, `/admin/seo/listing`, `/sitemap.xml`.
Rollback: restore the replaced files from the backup (the old headers don't read the new `courses` columns, so they can stay); `DROP TABLE tbl_news` only if the News code is rolled back too (it holds nothing else).

## Deploy checklist (use every time)
1. Back up the tables/files you will touch. 2. Insert-only SQL with existence guards. 3. Copy changed files; `chown www:www`. 4. `sudo -u www php artisan view:clear`, then `config:cache` + `route:cache` (both are cached on the demo since 2026-12-07; stale caches hide new routes/config). 5. Verify URLs. 6. Log it in [CHANGELOG.md](CHANGELOG.md) and update this file.

## Rollback — second deployment
```bash
cd /www/wwwroot/demo.karmatech.in; export MYSQL_PWD=<from .env>
mysql -h127.0.0.1 -u<user> sql_demo_karmatech_in < /root/apca_backup_20261118_2/tbl_faqs.sql   # back to 13 FAQs
cp -r /root/apca_backup_20261118_2/files/* .                                                    # restore the 5 original files
rm -f config/centres.php; rm -rf resources/views/aboutus/partials                              # remove the new files
sudo -u www php artisan config:clear; sudo -u www php artisan view:clear
```

## Rollback — third deployment
```bash
cd /www/wwwroot/demo.karmatech.in
cp -r /root/apca_backup_20261118_3/files/* .                       # restore the 4 original files
rm -f app/Http/Controllers/Front/SitemapController.php config/redirects.php
sudo -u www php artisan route:clear; sudo -u www php artisan config:clear; sudo -u www php artisan view:clear
```

## Rollback — fourth deployment (LeadSquared)
```bash
cd /www/wwwroot/demo.karmatech.in
cp -r /root/apca_backup_20261207_crm/files/* .        # restore the 2 original controllers
rm -f app/Services/LeadSquaredService.php config/leadsquared.php
sudo -u www php artisan config:clear; sudo -u www php artisan route:clear
```
(Or keep the code and empty `LEADSQUARED_ACCESS_KEY` in `.env` + `config:clear` — the site then saves to the DB only.)

## Rollback — fifth deployment
```bash
cd /www/wwwroot/demo.karmatech.in
cp /root/apca_backup_20261207_crm2/LeadSquaredService.php app/Services/
# and/or empty the LEADSQUARED_FIELD_* lines in .env (or restore /root/apca_backup_20261207_crm2/env.bak)
sudo -u www php artisan config:clear
```

## Rollback — sixth deployment
```bash
cd /www/wwwroot/demo.karmatech.in; export MYSQL_PWD=<from .env>
cp -r /root/apca_backup_20261207_golive/files/* .
rm -rf resources/views/errors resources/views/aboutus/industrial-visit.blade.php
mysql -h127.0.0.1 -u<user> sql_demo_karmatech_in < /root/apca_backup_20261207_golive/tbl_seo.sql   # back to 279 rows
# debug back on only if needed for troubleshooting (never on production): APP_DEBUG=true in .env
sudo -u www php artisan config:clear; sudo -u www php artisan route:clear; sudo -u www php artisan view:clear
```
