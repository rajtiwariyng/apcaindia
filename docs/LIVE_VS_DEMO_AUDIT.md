# Live vs Demo audit (2026-12-14)

**Update (2026-12-14):** #7 (9 blogs), #16 (YouTube link), #17 (footer call link) aur section D (redirects) local aur demo (deploy34) par fix ho gaye. Neeche ki table audit ke samay ki haalat dikhati hai.

**Kya compare kiya:** live `www.apcaindia.com` ke 910 khulne wale pages (76 `.html` pages + blog) ko `demo.karmatech.in` par check kiya. 894 URL demo par khulte hain (seedha ya redirect se), 16 par 404 aata hai.

**Tareeka:** automated crawl aur text/code comparison. Koi form submit nahi kiya.
**Check nahi hua:** design ko aankh se side-by-side, admin panel, live ke form ka lead kahan jaata hai, images ke andar likha text, JavaScript se load hone wala content. Demo ke course/centre pages redesign hue hain, isliye unka har line match nahi kiya.

## A. Cutover se pehle zaroori (High)

| # | Live par hai | Demo par | Asar |
|---|---|---|---|
| 1 | Google Tag Manager `GTM-MWR3ZHHQ` | Nahi (code mein bhi nahi) | Analytics aur GTM ke andar ke saare tags band ho jayenge |
| 2 | Google Ads tag `AW-740285614` | Nahi | Ads conversion tracking band |
| 3 | Facebook Pixel `533907317002969` | Nahi | Facebook/Instagram ads tracking band |
| 4 | `google-site-verification` aur `facebook-domain-verification` meta tags | Nahi | Search Console / Meta Business verification toot sakta hai (agar verification isi tag se hai) |
| 5 | 3 ad landing pages: `/brand-lp/`, `/pastry-intake-mum/`, `/pastry-diploma-ggn/` (enquiry form ke saath) | 404 | Chal rahe ads in par jaate hain to leads band |
| 6 | Pay Now form Airpay payment gateway par jaata hai (`sendtoairpay.php`) | Sirf enquiry save hoti hai, koi payment gateway nahi | Online payment nahi ho sakta |
| 7 | 9 naye blog posts (neeche list) | 404 | Content aur SEO ka nuksan |

Note: tracking tags demo par jaan-bujh kar na lagana theek hai, par live cutover mein lagne chahiye. Live par purana `UA-156257418-1` bhi hai; Universal Analytics band ho chuka hai, use le jaane ki zaroorat nahi.

### 9 missing blog posts

| Date (live) | Title | URL |
|---|---|---|
| 2026-12-14 | APCA India in Hindustan Times: Why Bakery Products Cost More | `/blog/apca-india-featured-hindustan-times-bakery-products-cost/` |
| 2026-12-04 | How to Start an Artisan Bakery Business in Mumbai | `/blog/artisan-bakery-business-in-mumbai/` |
| 2026-12-02 | Laminated Dough Techniques: Why Winter Works Best | `/blog/why-winter-is-ideal-for-laminated-dough/` |
| 2026-11-30 | Moving to Bangalore for Culinary School | `/blog/moving-to-bangalore-for-culinary-school/` |
| 2026-11-28 | Self-Taught Baker vs Trained Pastry Chef | `/blog/self-taught-baker-vs-trained-pastry-chef/` |
| 2026-11-26 | How to Choose the Best Culinary Course Before 2027 Admissions | `/blog/how-to-choose-culinary-course-2027/` |
| 2026-11-24 | Winter Baking in Gurgaon & Delhi NCR | `/blog/winter-baking-in-gurgaon-delhi-ncr/` |
| 2026-11-21 | Christmas Baking for Beginners | `/blog/christmas-baking-for-beginners/` |
| 2026-11-20 | Top 5 Baking Institutes in India | `/blog/top-5-baking-institutes-in-india/` |

## B. Content missing (Medium)

| # | Kya | Live page | Demo |
|---|---|---|---|
| 8 | **6 Weeks Intensive Pastry Course** | `/intensive-pastry.html` | Course nahi hai; URL `/courses` par redirect hota hai. `config/redirects.php` mein pehle se "no longer offered" likha hai, client se ek baar confirm karein |
| 9 | Chef profiles: **Chef Rubani**, **Chef Shivani Nayak** | `/rubani.html`, `/shivani.html` | `/chef-educators` par nahi |
| 10 | **6 YouTube videos**: student/testimonial videos course pages par (`Of_DKpnK2TA`, `U7lofWmwNXE`, `bB58xTY5l9s`) aur video gallery (`_M4oRbg0wIc`, `awi8qmCcPKM`, `n0R6LferKRQ`) | course pages, `/videos-gallery.html` | Demo par kahin nahi; `/gallery` mein videos nahi |
| 11 | Course menu/syllabus detail: culinary part-time ke dishes (jaise Chicken Kalimiri Tikka, Akuri on Toast), pastry part-time ke items (Spinach and corn quiche), eggless ka "Ice creams and Frozen Desserts" module | `/culinary-part-time.html`, `/part-time.html`, `/eggless.html` | Ye lines nahi mili. Client se confirm karein ki syllabus badla hai ya chhoot gaya |
| 12 | Bachelor Degree ke career options (Franchise manager, Gastropub, Consultant, etc.) | `/bachelor-degree.html` | Nahi mile |
| 13 | FAQ: "What is the APCA chef online program?" | `/faq.html` | Nahi |
| 14 | Home page: "International Exposure - Educational Trip to Paris" point | `/` | Nahi mila |
| 15 | Pay Now par "Standard Bank Charges Apply" note | `/pay-now.html` | Nahi |

## C. Contact / links (Medium)

| # | Kya | Detail |
|---|---|---|
| 16 | **Footer ka YouTube link galat** | Demo: `https://studio.youtube.com/channel/apcaindia` (studio/admin address). Live: `https://www.youtube.com/channel/UC0clnyOhgPGIYMmVgI8dN8Q` |
| 17 | **Phone number / Call button** | Live ke lagbhag har page par clickable phone `8448449002` hai. Demo par koi `tel:` link nahi; number sirf kuch pages par text mein (contact-us, career, accomodation, online-registration, 2 blogs) |
| 18 | Email link | Live har page par `info@apcaindia.com`; demo par sirf 2 pages par link |
| 19 | Chefs ke personal Instagram/LinkedIn links | Live chef pages par hain; demo par sirf 3 chefs ke |
| 20 | Placement Brochure (PDF, May 2022, ~11 MB) | Live par link hai, demo par nahi. Purana hai, client se poochein |

WhatsApp: demo par `917208644195` laga hai. Live ke HTML mein WhatsApp link nahi mila (ho sakta hai GTM se aata ho), isliye number client se confirm karein.

## D. Purane URLs jo 404 de rahe hain (Low, redirect laga sakte hain)

| URL | Live par kya hai | Sujhav |
|---|---|---|
| `/index.html` | Home page | `/` |
| `/refund-policy.html` | Privacy & Refund Policy | `/privacy-policy` |
| `/pastry&culinaryinstitute.html` | Culinary course ka duplicate | culinary course page |
| `/dualprogram.html` | Bachelor degree page (kahin se link nahi) | bachelor degree page |
| `/dual-program.html` | Contact page ki copy | `/contact-us` |
| `/gallery.html` | Contact page ki copy | `/gallery` |
| `/sponsors.html` | Contact page ki copy | `/contact-us` |

## E. Jo theek mila

- 894 URL demo par khulte hain; blog ke baaki posts, tags aur pagination maujood.
- News ke saare headlines demo par mile.
- Newsletter ke 5 issues (PDF) maujood.
- Demo ke har crawl hue page par meta description, canonical, Open Graph tags aur H1 hai (live par bahut pages par nahi).
- `sitemap.xml` aur `robots.txt` dono par hain.

## Confirm karne wali baatein (client)

1. Teeno ad landing pages abhi ads mein use ho rahe hain?
2. Online payment (Airpay) chahiye? Chahiye to merchant details client se aayenge.
3. Chef Rubani aur Chef Shivani abhi team mein hain?
4. 6-week intensive course abhi chalta hai?
5. Live ke form ki leads kahan jaati hain (email/CRM)? Demo admin mein save karta hai.
