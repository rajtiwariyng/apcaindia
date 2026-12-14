# Status — what is built, what is pending (read this first)

Updated 2026-12-07. Git: branch `main` → https://github.com/rajtiwariyng/apcaindia.git. Videos (`*.mp4/*.mov/*.avi`) are **not in git** (GitHub 100 MB limit) — they exist only on disk/servers.

## ✅ Built and working (local)
- **FAQ page:** 40 FAQs — the 27 missing live-site FAQs were imported as plain text on 2026-11-18 → [FAQ.md](FAQ.md). Local **and demo**.
- Laravel 12 site + admin ported from the legacy app; all public routes in [PAGES.md](PAGES.md); admin modules in [ADMIN.md](ADMIN.md).
- **Blog:** 249 posts (242 live) incl. 239 imported from WordPress with images, categories and SEO rows → [BLOG.md](BLOG.md).
- **SEO:** header templates print title/description/keywords from `tbl_seo`; 24 sheet rows + 25th alumni title + blog titles applied → [SEO.md](SEO.md).
- **Logos/icons/images:** header logos (white/blue), footer logo, social icons, WhatsApp button, "A" watermark, home/course/sponsor images restored (`public/assets/images`).
- **Footer:** campus column now links Bangalore/Gurugram/Mumbai/Delhi to the new pages; Malaysia → https://www.apcamalaysia.com. Local and demo.
- **Centre pages Bangalore / Gurgaon / Mumbai / Delhi** rebuilt in the new theme from the live site's content (`config/centres.php`, shared partial): intro (+video on Bangalore), detail sections, achievements, real course cards (images from Home Program), upcoming intakes, centre photo gallery, Apply Now button → modal (local only).
- **Demo server** (https://demo.karmatech.in) is up to date with local (blog import, SEO rows, header meta, logos, FAQs, centre pages, footer; since deploy14 on 2026-12-07 also News & Events, admin SEO screen, enquiry columns, gallery fix, course menu from the DB) → [DEPLOYMENT.md](DEPLOYMENT.md). Production: untouched.
- Docs (this folder).
- **Go-live blockers 1 + 2 fixed (2026-12-07, local + demo):** demo `.env` now `APP_ENV=production` / `APP_DEBUG=false` (no stack traces on error pages); themed **404 page** and standalone **500 page** (`resources/views/errors/`); unknown blog/course/international slugs → 404; blog search works (live posts only); `/categories/*`, `/footer` → 404; `/recipes-and-inspiration` → 301 `/recipe-and-inspiration`; **Industrial Visit page built** from the live site (text + 26 photos). Every public route and all 290 sitemap URLs verified (no 500 left).
- **Enquire Now = site form (2026-12-07, local + demo):** the APCA Malaysia Zoho popup was replaced (client chose option 1) by `footer/enquirynowpopup` — Full Name, Email, Mobile, Interested Program, Questions, consent (APCA India Privacy Policy/Terms); saved in `contactus` (page "Enquire Now") and sent to LeadSquared. Triggers: footer "Enquire Now", mobile "ENQUIRE NOW", header "Apply" on `Header::header`/`header-home` pages. Referral code and newsletter opt-in from the Zoho form were not carried over (no DB columns).
- **Legal entity (2026-12-07, local + demo):** privacy policy + terms now name Skipping Stones Entertainment Pvt Ltd, 94, Sunview Apartment, Pocket 4, Sector 11, Dwarka, New Delhi - 110075, email info@apcaindia.com.
- **Admin users, roles & permissions (2026-12-07, local + demo deploy22):** Settings → Users / Roles & permissions. 4 roles (Super Admin, Content Editor, Admissions / Marketing, Viewer), permissions per section × View / Add-Edit / Delete (+ Download for enquiries), enforced on the server for every admin URL; menu, buttons and dashboard follow the role. Passwords now bcrypt (md5 upgraded at next login). **Live: run `database/schema/2026-12-07_admin_roles.sql` before the code.**
- **Missing page titles added (2026-12-07, local + demo):** 18 public pages + 5 international program pages got a title + description; 3 pages got a description → [SEO.md](SEO.md).

- **Blog old-URL redirects:** 13 changed slugs + blog list URLs → 301 (`config/redirects.php`, tested). Local **and demo**.
- **Delhi page** rebuilt from live `delhi.html` (same partial/config as the other centres). Live Delhi intake dates are already in the past (copied as-is); the live Delhi photos are the Gurgaon ones. Local and demo.
- **`/sitemap.xml`** generated from live data (289 URLs, all 200). `robots.txt` not changed (production domain undecided). Local and demo (demo: 289 URLs, all 200).

## 🟡 Started / paused
| Item | State |
|---|---|
| **LeadSquared CRM** (2026-12-07) | All site forms save to the DB **and** push to LeadSquared after the response → [CRM.md](CRM.md). **Live on the demo** (keys in server `.env`; verified with a test lead). Program, preferred date, questions and form name are mapped and verified (lead 407307). Still open: choose the Lead Source for website leads (no "Website" option exists); the "Enquire Now" popup is now a site form (DB + LeadSquared) since 2026-12-07. |
| **"Apply Now"** | A modal already exists (header **Apply** button and the new city-page buttons open `#exampleModal`, posting to `contact-us/store`). Static pages `/online-registration`, `/admission`, `/program-application` also exist. **No separate `/apply-now` page** — decide whether one is wanted. |

## 🔲 Planned / not started (need owner decisions — don't assume)
1. ~~Old-URL redirects for the 69 `.html` pages~~ **Done** (commit 1a3a4c7, `config/redirects.php` `html_pages`, local + demo; re-checked 2026-12-07: old pages 301 to the nearest new page, unknown `.html` → 404). Pages without their own new page go to the nearest listing (awards → `/awards-accolades`, chef profiles → `/chef-educators`); building separate pages for them is still an option.
2. **Missing pages** (old URLs with no new page; all already 301 to the nearest page, see item 1): 14 award detail pages (`award_*`, `pastry-queen`, …), 13 chef profile pages (`niklesh`, `charles`, … — they are chef educators, not students), `events-*` (3), `malaysia`, `phillipines`, `master-class`, `degree-program`, `recipe-ebooks`, `center`, `intensive-pastry`. Choose per group: redirect to nearest page vs build a real page (content from the old site).
3. **SEO wording:** done for the pages (2026-12-07). Still open: 160 blog post descriptions, the 11 unmapped sheet rows → [SEO.md](SEO.md).
4. **Fix known bugs** (below).
5. **Sync centre config with live** when intake dates change (`config/centres.php` is static text). Synced with the live site on 2026-12-09 (Gurgaon, Mumbai; Bangalore already matched). Delhi still shows May 2026 dates because the live Delhi page is outdated too — needs the real dates from the client. Course-page "Next Intake" lines were updated the same day (`database/schema/2026-12-09_intake_dates.sql`).
6. **Production deployment** (PHP 8.2+, DB updates, `.env` with `APP_ENV=production`/`APP_DEBUG=false`, videos on server); **tests** that run locally ([TESTING.md](TESTING.md)).
7. **Content problems found 2026-12-07 (must fix before go-live, need owner text):** placeholder "Lorem ipsum" text on `/achivements`, `/achivements-gallery`, `/news-details` and the static `/courses` page; `/about-us` and `/message-from-founder` contain "APCA Malaysia" wording (admin `tbl_pages` content); `/privacy-policy` still cites the Malaysian "Personal Data Protection Act 2010" (Indian law reference to be confirmed by the client). Company name/address on privacy + terms fixed 2026-12-07.
8. ~~Form spam protection~~ **Done 2026-12-07 (local + demo deploy23):** hidden trap field + 3-second check + 10 posts / 10 min per IP on `contact-us/store` and `subscribe` (`ProtectPublicForm`). No CAPTCHA.

## 🐞 Known bugs (verified)
| # | Bug | Where | State |
|---|---|---|---|
| 1 | `/search-posts` → 500 | BlogpageController@search | **Fixed 2026-12-07** (also searches live posts only) |
| 2 | Unknown `/blog/{slug}`, `/course/{slug}`, `/international-paid-internship/{slug}` → 500 | Blogpage/Courses controllers | **Fixed 2026-12-07** (404) |
| 3 | `/categories/*` → 500 | CategoriesController | **Fixed 2026-12-07** (404; views/table never existed) |
| 4 | `/footer` → 500 | FooterController | **Fixed 2026-12-07** (404) |
| 5 | Hidden blog posts open by URL (no status check) | blogDetails | **Fixed 2026-12-14** (404) |
| 6 | Home page loads latest blogs but shows none | `home/home.blade.php` | open |
| 7 | International program SEO rows under the wrong key | tbl_seo | **Fixed 2026-12-07** (rows added under `international-paid-internship/<slug>`; old rows left untouched) |
| 8 | Tests can't run locally (DB `apca_india` missing) | tests/ | **fixed 2026-12-07** — tests use the local DB from `.env` (see TESTING.md) |
| 9 | Admin image upload rejects WebP | ImageUploadService | open |
| 10 | `/industrial-visit`, `/recipes-and-inspiration` → 500 | AboutusController | **Fixed 2026-12-07** (page built; duplicate URL redirects) |
| 11 | Debug mode on the demo showed full stack traces | demo `.env` | **Fixed 2026-12-07** (`APP_DEBUG=false`) |
| 12 | Security items | [SECURITY.md](SECURITY.md) | see file |

## Cleanup candidates (unused code — don't delete without approval)
18 unreferenced views listed in [PAGES.md](PAGES.md); empty/unused tables `tbl_admin`, `tbl_manage_banner`; unused upload folders `cakefondant`, `chefs`, `homebanner`, `news`.

## Uncommitted work
None after the 2026-12-07 push (go-live fixes, Industrial Visit page, error pages, missing page titles, WhatsApp number, Enquire Now site form, legal entity, campus list). Anything newer is in [CHANGELOG.md](CHANGELOG.md). Commit/push/deploy only on explicit request (see `AGENTS.md`).
