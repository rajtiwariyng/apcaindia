# Go-live audit — 2026-12-07 (run against demo.karmatech.in)

Method: crawled all 290 sitemap URLs + 541 internal links/assets they reference; tested all 315 URLs from the **live** www.apcaindia.com sitemap against the demo; probed sensitive paths, headers, server `.env` settings (names/safe values only), Laravel log, page weight. Scripts: session scratchpad (`golive_crawl.py`), not committed.

## Passed
- All 290 sitemap pages return 200; no 500s. Unknown URLs → themed 404.
- `/.env`, `/.git`, `/storage`, logs, source files, `.sql`, `composer.*` → 403/404. HTTP → HTTPS 301. Admin pages redirect to `/admin-login` without a session.
- `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` set, PHP 8.3.36, storage link OK.
- Log: no new errors since the production switch except 2 date-format errors from form tests — bug fixed and deployed the same day (`7754e65`).
- Forms: all 6 save to `contactus` and push to LeadSquared; keys set on demo; empty submit shows field errors.
- All 245 live **blog** URLs resolve to 200 on the demo (139 in 1 redirect, 106 in 2; 94 tag/category/page URLs → `/blog`).
- No mixed `http://` content, no `localhost`/demo-domain links in pages, no `noindex`, gzip on, TTFB 0.1–0.2 s.

## Progress (2026-12-07, deploy13 — see DEPLOYMENT.md "Seventh deployment")
- **B1 done:** 69 `.html` → 301; all 315 live-sitemap URLs end in 200 on the demo.
- **B4 done on demo:** `APP_URL`, `LOG_LEVEL=error`, `SESSION_SECURE_COOKIE=true`, config + route cache. For production set `APP_URL=https://www.apcaindia.com` at cutover.
- **B5 done:** the 2 APCA `.env` backups deleted. The other 2 files found (`/root/clicksthatmatter.env.bak*`, 17 Oct) belong to another project — left alone; owner's decision.
- **S4 done (code part):** demo re-scan of 290 pages → 0 missing/generic titles, 0 missing descriptions, canonical on every page, OG tags on every page, 0 duplicate titles; `<h1>` on 289/290 (only `/news`, the lorem-ipsum page — S2). Shared images have alt text. Not done: alt text inside admin-entered content (uploaded images use their own fields).
- **S3 partly done (local, 2026-12-07):** `/gallery` photos, 2 `/about-us` images and the `/courses` banner fixed (wrong `/public/` prefix). Admin now has an SEO screen (`/admin/seo`). Other S3 items still open.
- **S2 `/news` done (local, 2026-12-07):** dynamic News & Events with the 55 items imported from the live site (news, events, newsletter). Admin > News.
- **S1 done (local, 2026-12-07):** menu built from the database (no more link to the missing chocolate course); unpublished courses return 404; 0 visible dead course links on 51 pages.
- Open: B2 (analytics IDs), B3 (banner video), S1–S3, S5–S7, client decisions.

## Blockers (fix before DNS switch)
| # | Issue | Detail |
|---|---|---|
| B1 | **69 live `.html` URLs return 404** | e.g. `/bangalore.html`, `/faq.html`, `/contact-us.html`, `/chefs.html`, `/pay-now.html`, `/policy.html`, `/terms.html`, 12 alumni/chef profile pages. Need 301 map in `config/redirects.php` (target for each needs a decision). |
| B2 | **No analytics / tracking** | 0 of 290 pages have Google Analytics/GTM or Meta pixel. Client must provide IDs (or confirm none). |
| B3 | **129 MB home banner video** | `assets/upload/bannervideo/698c5a14151e8_WhatsApp Video ….mp4` autoplays + loops on `/` (admin: banner videos). Compress to ≲10 MB (720p H.264) and re-upload. |
| B4 | **Production `.env` values** | `APP_URL=http://localhost` → `https://www.apcaindia.com`; `LOG_LEVEL=debug` → `error`; `SESSION_SECURE_COOKIE=true`; run `config:cache` + `route:cache` after deploy. |
| B5 | **4 `.env` backup files with keys** on the demo server (`*env*.bak*` under `/root` and the site) | delete after go-live. |

## Should fix (soon after, or before if time allows)
| # | Issue | Detail |
|---|---|---|
| S1 | Broken course links | `/course/weeks2-intensive-chocolate-program`, `/course/days-24-intensive-pastry-program`, `/course/advanced-diploma-dual-program` → 404 (not in `courses` table; also 404 on live). Linked from `header-fixed` menu (16 pages), home page (Dual Program ×2), `/international-paid-internship`. Remove links or add the courses. |
| S2 | Visible lorem ipsum | `/achivements` (4), `/achivements-gallery` (2), `/courses` (4), `/news` (13). |
| S3 | Broken images/files | `/gallery` 27 photos (`/public/assets/upload/photogallery/...` — wrong `/public/` prefix or missing files); `/blog` 12 thumbnails (`6afc5b…`); `/about-us` 2 images + Carpigiani logo; `/program-flyers` Asia-Pastry-Forum.pdf; `/course/{12-weeks,bachelor,eggless}` `default.png`; `/achivements` link to `achivements-gallery.html`; `/international-paid-internship/france` kcfinder image. |
| S4 | SEO meta | 160 blog posts have no meta description; 3 blog posts have generic title "APCA" (Mumbai/Gurgaon/Bangalore guides); no canonical tags; no Open Graph tags; 280/290 pages have no `<h1>`; 3,588 images without `alt`. |
| S5 | No rate limiting / spam protection | `POST /contact-us/store` (→ CRM) and `POST /admin/login_check` have no throttle or captcha. Suggest `throttle:10,1` on both (+ honeypot on forms). |
| S6 | Security headers | No HSTS, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`. Static assets have no `Cache-Control`/expiry. |
| S7 | Admin passwords stored as md5 | known; needs a planned migration (see SECURITY.md). |

## Content decisions pending (client)
- Privacy policy cites Malaysia's PDPA 2010 → Indian law reference.
- `/about-us`, `/message-from-founder` contain APCA Malaysia wording (admin content).
- Footer campus list still "APCA Indonesia" (home list now Jakarta/Bali/Chandigarh).
- LeadSquared Lead Source value for website leads.
- `/blog` shows 2 garbled characters (encoding in post data).
