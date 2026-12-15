# URL migration (live www.apcaindia.com -> new site)

## Decision (2026-12-15)
The client (academy takes admissions every 3 months, cannot afford even a month of organic-ranking dip) asked to keep the
**indexed URLs unchanged, including `.html`**. Google's own guidance says a 301 does not lose PageRank but rankings can
fluctuate while it recrawls, and says the file extension is not a ranking factor, so this is a risk decision, not an SEO
requirement. Implemented **locally, not yet deployed**:

- **30 `.html` pages are served as-is (HTTP 200, no redirect)**: `config/redirects.php` -> `html_pages_kept`
  (old `.html` => new page path). Middleware `app/Http/Middleware/KeepHtmlUrls.php` (global, runs before routing) rewrites the request
  to the target path, so the controller, views, `tbl_seo` title/description, banner and menu are exactly those of the target page.
- **Canonical + sitemap use the `.html` URL.** The clean URL (e.g. `/bangalore`) still works and its canonical points to the `.html`
  (the first `.html` listed for a page is its canonical). Two pairs have two live `.html` URLs for one page
  (`culinary-full-time` / `culinary-course`, `pastry-full-time` / `pastry-course`): both are served, each is its own canonical
  (same content on two URLs - client may want to pick one later).
- **Blog**: `/blog/slug/` (live format, with trailing slash) is served 200 and is the canonical + sitemap URL; `/blog/slug` also works.
  `public/.htaccess` no longer redirects trailing slashes under `/blog`. **Deploy note:** the demo's nginx also redirects trailing slashes
  - check/adjust it before expecting 200 on `/blog/slug/` there.
- Still 301 (`html_pages`, 46 entries): the merged pages below (chefs, awards, gallery, no-equivalent pages, external sites),
  the extra old URLs found by the crawl, and `degree-program.html` -> `/bachelor-degree.html` (the live site does the same).
- New pages that had no live URL keep clean URLs without `.html`.

Open client decision: the 38 merged / no-equivalent pages below still change URL (301). If any of them brings traffic, a real page is needed.

## Check of the 315 URLs in the live sitemap (before this change)
Checked 2026-12-15 by crawling the 315 URLs in the live sitemap against demo.karmatech.in. Nothing was assumed about traffic: Search Console / Analytics data was NOT available, so which URLs actually bring leads is unknown.

## Result

| Group | Count | Demo behaviour |
|---|---|---|
| `.html` pages, one live page -> one new page | 31 | 301 -> new URL (final 200) |
| `.html` chef pages merged into one list page | 14 | 301 -> /chef-educators |
| `.html` award pages merged into one page | 15 | 301 -> /awards-accolades |
| `.html` gallery pages (culinary / pastry / videos) | 3 | 301 -> /gallery |
| `.html` with no real equivalent page | 4 | 301 -> nearest page |
| `.html` pointing to other sites (Malaysia, Philippines) | 2 | 301 -> external site |
| Blog URLs with trailing slash (`/blog/slug/`) | 245 | 301 -> `/blog/slug` (same slug) |
| Home | 1 | 200 |

No live URL is a 404 on demo. All 69 `.html` and 245 blog URLs end on a 200 page after one redirect hop. None of them is served at the identical URL (that is what the client asks for).

## One live page -> one new page (31)

| Old URL | New URL |
|---|---|
| /12-wk-intensive-course.html | /course/12-weeks-intensive-course |
| /accomodation.html | /accomodation |
| /alumni.html | /apca-alumni |
| /bachelor-degree.html | /course/bachelor-degree-with-specialization-in-pastry-culinary-arts |
| /bangalore.html | /bangalore |
| /career.html | /career |
| /contact-us.html | /contact-us |
| /culinary-course.html | /course/advanced-diploma-in-culinary-arts |
| /culinary-full-time.html | /course/advanced-diploma-in-culinary-arts |
| /culinary-part-time.html | /course/weekend-part-time-culinary-program |
| /degree-program.html | /course/bachelor-degree-with-specialization-in-pastry-culinary-arts |
| /delhi.html | /delhi |
| /eggless.html | /course/eggless-6-week-certificate |
| /events-graduation-day.html | /news/graduation-day |
| /events-kids-workshop.html | /news/kids-workshop |
| /events.html | /news |
| /events_ChefChampCompetition.html | /news/chef-champ-competition |
| /faq.html | /faq |
| /gurgaon.html | /gurgaon |
| /message-from-founder.html | /message-from-founder |
| /mumbai.html | /mumbai |
| /news.html | /news |
| /newsletter.html | /newsletter |
| /online-registration.html | /online-registration |
| /part-time.html | /course/weekend-part-time-pastry-program |
| /pastry-course.html | /course/advanced-diploma-in-pastry-bakery-arts |
| /pastry-full-time.html | /course/advanced-diploma-in-pastry-bakery-arts |
| /pay-now.html | /pay-now |
| /policy.html | /privacy-policy |
| /recipe-ebooks.html | /recipe-and-inspiration |
| /terms.html | /terms-and-conditions |

## Merged / weak matches (38) - need a client decision

| Old URL | Live page was | Now goes to |
|---|---|---|
| /anirudh.html | Chef Aniruddh Date - APCA India | /chef-educators |
| /charles.html | Chef Charles Jayakumar - APCA India | /chef-educators |
| /chefs.html | Chefs @ APCA India | /chef-educators |
| /himanshu.html | Chef Himanshu Roye - APCA India | /chef-educators |
| /khushi.html | Chef Khushi Kaushal - APCA India | /chef-educators |
| /latika.html | Chef Latika - APCA India | /chef-educators |
| /niklesh.html | Chef Niklesh Sharma - APCA India | /chef-educators |
| /nishant.html | Chef Nishant - APCA India | /chef-educators |
| /pratyey.html | Chef Pratyay Keny - APCA India | /chef-educators |
| /rubani.html | Chef Rubani - APCA India | /chef-educators |
| /sakshi.html | Chef Sakshi - APCA India | /chef-educators |
| /sehaj.html | Chef Sehaj Ghuman - APCA India | /chef-educators |
| /shivani.html | Chef Shivani - APCA India | /chef-educators |
| /yashraj.html | Chef Yashraj Dharadhar - APCA India | /chef-educators |
| /asian-pastry.html | LOCATIONS | /awards-accolades |
| /award-gold-medal-junior-pastry.html | LOCATIONS | /awards-accolades |
| /award-gold-medal-pastry-singapore.html | LOCATIONS | /awards-accolades |
| /award-gold-medal-pastry.html | LOCATIONS | /awards-accolades |
| /award.html | Awards And Achievement - APCA India | /awards-accolades |
| /award_bestteamspirit.html | LOCATIONS | /awards-accolades |
| /award_mondialdeart.html | LOCATIONS | /awards-accolades |
| /award_mostpromisingtalent.html | LOCATIONS | /awards-accolades |
| /callebaut.html | LOCATIONS | /awards-accolades |
| /india-pastry-cup-17.html | LOCATIONS | /awards-accolades |
| /indiapastrycup.html | LOCATIONS | /awards-accolades |
| /junior-pastry-cup.html | LOCATIONS | /awards-accolades |
| /junior-world.html | LOCATIONS | /awards-accolades |
| /pastry-queen.html | LOCATIONS | /awards-accolades |
| /worldpastrycup.html | LOCATIONS | /awards-accolades |
| /culinary-gallery.html | Culinary Gallery - APCA India | /gallery |
| /pastry-gallery.html | Pastry Gallery - APCA India | /gallery |
| /videos-gallery.html | Videos Gallery - APCA India | /gallery |
| /intensive-pastry.html | Intensive Pastry Programmes For 6 Weeks - APCA India | /apca-programs |
| /master-class.html | Chocolate, Praline and Confections Master Class | /apca-programs |
| /center.html | Our Centres - APCA India | /contact-us |
| /pastry-culinary-institute.html | LOCATIONS | /industrial-visit |
| /malaysia.html | LOCATIONS | https://www.apcamalaysia.com |
| /phillipines.html | LOCATIONS | https://apcaphilippines.com |

Live `/degree-program.html` already 301s to `/bachelor-degree.html` on the live site itself.
