# Go-live readiness check (2026-12-14, dobara check deploy39 ke baad)

**Nateeja: abhi ready NAHI.** Code aur demo server theek hain; baaki kaam zyadatar content, tracking IDs, ad landing pages aur live server ka hai.

## Jo pass hua
- Tests: 79 pass, 2 skip. `composer audit`: koi advisory nahi.
- Demo sitemap ke 301 URLs sab 200; 203 internal links mein koi toota nahi.
- Live sitemap ke 315 URLs demo par (redirect follow karke) sab 200.
- Purane `.html` links (10 sabse zyada use wale) sahi naye page par 301.
- Har page par title aur description; duplicate title nahi (top repeats check).
- `.env`, `.git/config` 403; `composer.json`, log, SQL dump, `vendor/`, docs 404. HTTP -> HTTPS redirect.
- Demo: `APP_ENV=production`, `APP_DEBUG=false`, secure cookie, LeadSquared key set, disk 16% used.
- Demo `laravel.log`: aaj koi error nahi (aakhri error 2026-12-07).
- Admin: save, image upload, edit, delete (deploy37). Cookie banner aur privacy policy (deploy39).

## A. Live se pehle zaroori

| # | Kya | Detail | Kaun |
|---|---|---|---|
| 1 | Ad landing pages 404 | `/brand-lp/`, `/pastry-intake-mum/`, `/pastry-diploma-ggn/` | Client / Dev |
| 2 | Tracking IDs aur verification nahi | `.env` mein `GTM_ID` (zaroorat ho to `GOOGLE_ADS_ID`, `META_PIXEL_ID`); Google / Facebook verification meta | Client haan bole, Dev |
| 3 | Online payment nahi | Live ka Pay Now Airpay par jaata hai; naya sirf enquiry save karta hai | Client |
| 4 | ~~`/courses` par Lorem ipsum~~ | Design mockup hata diya, `/apca-programs` par 301 (local aur demo, deploy40) | Ho gaya |
| 5 | Beet chuki intake dates | Delhi (saari), `/academy-resource` calendar (Feb / Aug 2026, "Februrary" typo bhi), Mumbai (Sep / Nov 2026), Bangalore (Nov 2026) | Client dates de |
| 6 | Lead form end-to-end test | Is check mein form submit nahi kiya (aakhri verify 2026-12-07) | Dev, client ki haan se |
| 7 | Live server | PHP 8.2+, access, backup, cutover plan (root `DEPLOYMENT.md`) | Client / Dev |

## B. Chhote kaam (Dev kar sakta hai)

| # | Kya |
|---|---|
| 8 | ~~`/blog` par 11 purani images missing~~ - demo par upload ho gayi (2026-12-14) |
| 9 | `/course/12-weeks-intensive-course` aur 3 aur jagah `default.png` 404 (bina photo wale chef) |
| 10 | `/international-paid-internship/france` par 1 image toot-i hai (`/kcfinder/...`) |
| 11 | ~~Footer "Copyright 2025"~~ - ab chalu saal apne aap (demo par chalu) |
| 12 | Demo Google mein index ho sakta hai (noindex nahi) |
| 13 | Security headers nahi (HSTS, X-Frame-Options, X-Content-Type-Options) |
| 14 | `laravel.log` 9 MB, rotation nahi |

## C. Aur dhyan dene wali baatein
- Lead email notification nahi; leads admin panel aur LeadSquared mein.
- Privacy policy ki wording ka legal review.
- Demo server "reboot required" bata raha hai.
- Content gaps: `LIVE_VS_DEMO_AUDIT.md` (chef Rubani, chef Shivani, 6 YouTube videos, kuch syllabus lines).

## Cutover ke din ki checklist
- [ ] Live server ka poora backup (files + database, WordPress samet).
- [ ] `public/assets/upload/` demo se copy (achievements aur blog photos git mein nahi).
- [ ] Demo database export; pehle test leads / test data saaf.
- [ ] `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.apcaindia.com`, naya `APP_KEY` / DB password, LeadSquared keys, tracking IDs.
- [ ] `composer install --no-dev`, `config:cache`, `route:cache`, `view:cache`.
- [ ] Admin users review; har admin ek baar login kare.
- [ ] Verify: home, courses, centres, blog, ek form (admin + CRM), admin login + image upload, `.html` redirects, `/sitemap.xml`, cookie banner.
- [ ] Search Console mein sitemap; ek hafte 404 log.
- [ ] Rollback: purana document root wapas.

## Check nahi hua
Live server ka setup, backup cron, Safari / Firefox, admin ke saare forms, load / performance test, accessibility.
