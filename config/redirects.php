<?php

/*
|--------------------------------------------------------------------------
| Old-URL redirects (301)
|--------------------------------------------------------------------------
| Registered in routes/web.php. See docs/BLOG.md and docs/STATUS.md.
|
| blog_slugs : old WordPress post_name => new slug. The blog import removed underscores/odd
|              characters from these 13 slugs, so the old URLs would 404 without a redirect.
| blog_list_prefixes : old WordPress listing URLs with no equivalent on the new site -> /blog.
*/

return [

    'blog_slugs' => [
        'academy-of-culinary-arts-bangalore-blogs_cooking-with-your-heart' => 'academy-of-culinary-arts-bangalore-blogscooking-with-your-heart',
        'academy-of-culinary-arts-bangalore-blogs_features-of-a-topnotch-culinary-school' => 'academy-of-culinary-arts-bangalore-blogsfeatures-of-a-topnotch-culinary-school',
        'academy-of-culinary-arts-bangalore-blogspot_man-or-woman-whos-the-better-cook' => 'academy-of-culinary-arts-bangalore-blogspotman-or-woman-whos-the-better-cook',
        'academy-of-culinary-arts-bangalore-blogspot_learning-cooking-through-recipe-books' => 'academy-of-culinary-arts-bangalore-blogspotlearning-cooking-through-recipe-books',
        'academy-of-culinary-arts-bangalore-blogs_a-lot-can-happen-over-a-dinner' => 'academy-of-culinary-arts-bangalore-blogsa-lot-can-happen-over-a-dinner',
        'academy-of-culinary-arts-bangalore-blogs_some-seafood-on-my-platter' => 'academy-of-culinary-arts-bangalore-blogssome-seafood-on-my-platter',
        'academy-of-culinary-arts-bangalore-blogs_dhaba-the-understated-but-much-sought-after-indian-eatery' => 'academy-of-culinary-arts-bangalore-blogsdhaba-the-understated-but-much-sought-after-indian-eatery',
        'academy-of-culinary-arts-bangalore-blogs_the-tiffin-period-and-nostalgia-attached-to-it' => 'academy-of-culinary-arts-bangalore-blogsthe-tiffin-period-and-nostalgia-attached-to-it',
        'academy-of-culinary-arts-bangalore-blogs_my-first-cooking-class' => 'academy-of-culinary-arts-bangalore-blogsmy-first-cooking-class',
        'academy-of-culinary-arts-bangalore-blogs_-north-and-south-unity-in-diversity' => 'academy-of-culinary-arts-bangalore-blogs-north-and-south-unity-in-diversity',
        'academy-of-culinary-arts-bangalore-blogs-_-big-dreams-of-a-small-town-boy' => 'academy-of-culinary-arts-bangalore-blogs--big-dreams-of-a-small-town-boy',
        'academy-of-culinary-arts-bangalore-blogs_delicious-vegetarian-food-for-everyone' => 'academy-of-culinary-arts-bangalore-blogsdelicious-vegetarian-food-for-everyone',
        'academy-of-culinary-arts-bangalore-blogs_-how-culinary-schools-evolved-in-india' => 'academy-of-culinary-arts-bangalore-blogs-how-culinary-schools-evolved-in-india',
    ],

    'blog_list_prefixes' => ['category', 'author', 'page', 'tag'],

    /*
    | html_pages: the 69 *.html URLs in the live site's sitemap (www.apcaindia.com, checked
    | 2026-12-07) => closest page on the new site. Targets chosen from each old page's title;
    | pages with no direct equivalent go to the nearest listing page. See docs/GOLIVE_AUDIT.md.
    */

    /*
    | html_pages_kept: old *.html URLs that are served as-is (200, no redirect) because the client wants the
    | indexed URLs unchanged (2026-12-15). Each one runs the same controller as its target page; the <link rel=canonical>
    | and /sitemap.xml use the .html URL. The first .html listed for a target is its canonical.
    */
    'html_pages_kept' => [
        'bangalore.html' => '/bangalore',
        'gurgaon.html' => '/gurgaon',
        'mumbai.html' => '/mumbai',
        'delhi.html' => '/delhi',
        'culinary-full-time.html' => '/course/advanced-diploma-in-culinary-arts',
        'culinary-course.html' => '/course/advanced-diploma-in-culinary-arts',
        'pastry-full-time.html' => '/course/advanced-diploma-in-pastry-bakery-arts',
        'pastry-course.html' => '/course/advanced-diploma-in-pastry-bakery-arts',
        'bachelor-degree.html' => '/course/bachelor-degree-with-specialization-in-pastry-culinary-arts',
        'part-time.html' => '/course/weekend-part-time-pastry-program',
        'culinary-part-time.html' => '/course/weekend-part-time-culinary-program',
        '12-wk-intensive-course.html' => '/course/12-weeks-intensive-course',
        'eggless.html' => '/course/eggless-6-week-certificate',
        'alumni.html' => '/apca-alumni',
        'accomodation.html' => '/accomodation',
        'career.html' => '/career',
        'contact-us.html' => '/contact-us',
        'faq.html' => '/faq',
        'message-from-founder.html' => '/message-from-founder',
        'news.html' => '/news',
        'newsletter.html' => '/newsletter',
        'online-registration.html' => '/online-registration',
        'pay-now.html' => '/pay-now',
        'policy.html' => '/privacy-policy',
        'terms.html' => '/terms-and-conditions',
        'recipe-ebooks.html' => '/recipe-and-inspiration',
        'events.html' => '/news',
        'events-graduation-day.html' => '/news/graduation-day',
        'events-kids-workshop.html' => '/news/kids-workshop',
        'events_ChefChampCompetition.html' => '/news/chef-champ-competition',
    ],

    'html_pages' => [
        'degree-program.html' => '/bachelor-degree.html',   // the live site also redirects this one
        // Old pages found by the 2026-12-14 live crawl (not in the sitemap list)
        'index.html' => '/',
        'refund-policy.html' => '/privacy-policy',
        'pastry&culinaryinstitute.html' => '/course/advanced-diploma-in-culinary-arts',
        'dualprogram.html' => '/course/bachelor-degree-with-specialization-in-pastry-culinary-arts',
        'dual-program.html' => '/contact-us',
        'gallery.html' => '/gallery',
        'sponsors.html' => '/contact-us',
        // Campuses
        'center.html' => '/contact-us',               // "Our Centres" (campus list is on Contact Us)
        'malaysia.html' => 'https://www.apcamalaysia.com',
        'phillipines.html' => 'https://apcaphilippines.com',

        // Courses
        'intensive-pastry.html' => '/apca-programs',    // 6-week intensive pastry: no longer offered
        'master-class.html' => '/apca-programs',        // 2023 master class

        // About / info pages
        'chefs.html' => '/chef-educators',
        'pastry-culinary-institute.html' => '/industrial-visit',   // "Industrial Visit & Educational Tour"

        // Events and galleries
        'culinary-gallery.html' => '/gallery',
        'pastry-gallery.html' => '/gallery',
        'videos-gallery.html' => '/gallery',

        // Awards and competitions
        'award.html' => '/awards-accolades',
        'award-gold-medal-junior-pastry.html' => '/awards-accolades',
        'award-gold-medal-pastry-singapore.html' => '/awards-accolades',
        'award-gold-medal-pastry.html' => '/awards-accolades',
        'award_bestteamspirit.html' => '/awards-accolades',
        'award_mondialdeart.html' => '/awards-accolades',
        'award_mostpromisingtalent.html' => '/awards-accolades',
        'asian-pastry.html' => '/awards-accolades',
        'callebaut.html' => '/awards-accolades',
        'india-pastry-cup-17.html' => '/awards-accolades',
        'indiapastrycup.html' => '/awards-accolades',
        'junior-pastry-cup.html' => '/awards-accolades',
        'junior-world.html' => '/awards-accolades',
        'pastry-queen.html' => '/awards-accolades',
        'worldpastrycup.html' => '/awards-accolades',

        // Chef profiles (all listed on Chef Educators; Rubani/Shivani are no longer listed)
        'anirudh.html' => '/chef-educators',
        'charles.html' => '/chef-educators',
        'himanshu.html' => '/chef-educators',
        'khushi.html' => '/chef-educators',
        'latika.html' => '/chef-educators',
        'niklesh.html' => '/chef-educators',
        'nishant.html' => '/chef-educators',
        'pratyey.html' => '/chef-educators',
        'rubani.html' => '/chef-educators',
        'sakshi.html' => '/chef-educators',
        'sehaj.html' => '/chef-educators',
        'shivani.html' => '/chef-educators',
        'yashraj.html' => '/chef-educators',
    ],

];
