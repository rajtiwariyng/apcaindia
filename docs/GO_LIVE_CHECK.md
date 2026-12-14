# Go-live readiness check (2026-12-14)

**Update (2026-12-14):** #1 (naya cutover plan: root `DEPLOYMENT.md`), #5 (security updates) aur #8 (hidden blog posts) ho gaye; #5 aur #8 demo par bhi (deploy36). Neeche ki table check ke samay ki haalat dikhati hai.

**Nateeja: abhi ready NAHI.** Site demo par theek chal rahi hai, par neeche ke blockers band hone ke baad hi live karein.

## Jo pass hua
- Tests: 75 pass, 2 skip.
- Demo sitemap ke 303 URLs sab 200.
- `.env`, `.git/config` 403; `composer.json`, logs, SQL dump, docs, `vendor/` 404.
- HTTP -> HTTPS redirect; session cookie `secure` + `httponly`.
- `/admin/dashboard` bina login ke login page par bhejta hai; galat URL par stack trace nahi.
- Public forms par spam protection (hidden field, time check, rate limit).
- Server response tez (HTML ~0.1 sec; poore page ka load time / Lighthouse check nahi kiya).

## A. Blockers

| # | Kya | Detail | Kaun |
|---|---|---|---|
| 1 | **Cutover plan purana hai** | Root `DEPLOYMENT.md` maanta hai ki live par legacy Laravel 7 app usi database par chal rahi hai, domain `apcachef.com`. Aaj `www.apcaindia.com` static `.html` pages, `process.php` forms aur WordPress blog hai. Naya plan chahiye: live server/PHP 8.2+, demo DB ka import, uploads copy, purana `/blog` WordPress folder hatana (warna wahi khulega), rollback | Dev |
| 2 | **Tracking tags nahi** | GTM `GTM-MWR3ZHHQ`, Google Ads `AW-740285614`, FB Pixel `533907317002969`, Google/Facebook verification | Client haan bole, Dev lagaye |
| 3 | **Ad landing pages 404** | `/brand-lp/`, `/pastry-intake-mum/`, `/pastry-diploma-ggn/`. Ads chal rahe hain to live ke in folders ko waise hi rakhna ya banana hoga | Client / Dev |
| 4 | **Online payment nahi** | Live ka Pay Now Airpay par jaata hai; naya sirf enquiry save karta hai | Client |
| 5 | **Security updates baaki** | `composer audit`: 13 packages mein advisories. `laravel/framework` 12.62.0 hai, >= 12.74.0 chahiye (ek "critical" token-guard auth bypass; admin session login use karta hai, to shayad asar nahi - verify nahi kiya). `symfony/*`, `guzzle`, `commonmark` bhi | Dev |
| 6 | **Public content galat** | `/courses` par Lorem ipsum; `/academic-intake-calendar` par "Upcoming Intakes (2025)" aur 2025 ki dates; Delhi page ke saare intake 2026 ke (beet chuke), kuch Gurgaon/Mumbai dates bhi; `/privacy-policy` Malaysia ka "Personal Data Protection Act 2010" bata raha hai | Client text de |

## B. Live se pehle karna chahiye

| # | Kya | Detail |
|---|---|---|
| 7 | Demo Google mein index ho sakta hai | `robots.txt` sab allow karta hai, noindex nahi, canonical demo ka. Demo par noindex lagayein (live par nahi) |
| 8 | Hidden blog posts URL se khulte hain | `status=0` post 200 deta hai (e.g. APCA Malaysia article) |
| 9 | Lead flow ka end-to-end test | Aaj form submit nahi kiya. Aakhri verify 2026-12-07 (admin + LeadSquared). Live par ek test lead bhej kar dekhein |
| 10 | Lead email notification nahi | Koi form email nahi bhejta; leads sirf admin panel aur LeadSquared mein. LeadSquared ka "Lead Source" bhi choose nahi hua |
| 11 | Security headers nahi | HSTS, X-Frame-Options, X-Content-Type-Options |
| 12 | Demo server maintenance | "System restart required" aur pending OS updates (agar live isi server par jayega) |
| 13 | Content gaps (audit) | Chef Rubani, Chef Shivani, 6 YouTube videos, kuch syllabus lines, 6-week intensive course (confirm). Dekhein `LIVE_VS_DEMO_AUDIT.md` |

## C. Cutover ke din ki checklist
- [ ] Live server par puri backup (files + database, WordPress samet).
- [ ] `public/assets/upload/` demo se copy (achievements aur blog photos git mein nahi hain).
- [ ] Demo database export; pehle test leads/test data saaf karein.
- [ ] `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.apcaindia.com`, naya `APP_KEY`/DB password, LeadSquared keys.
- [ ] `composer install --no-dev`, `config:cache`, `route:cache`, `view:cache`.
- [ ] Admin users ki list review; har admin ek baar login kare (md5 -> bcrypt apne aap).
- [ ] Verify: home, courses, centres, blog, ek form (lead admin + CRM mein), admin login + image upload, purane `.html` redirects, `/sitemap.xml`.
- [ ] Search Console mein sitemap submit; ek hafte 404 log dekhein.
- [ ] Rollback: purana document root wapas.

## Check nahi hua
Live server ka setup (PHP version, disk, backup cron), Safari/Firefox, admin panel ke saare forms aaj, load/performance test, accessibility.
