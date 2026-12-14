<?php

use App\Http\Controllers\Front\AboutusController;
use App\Http\Controllers\Front\BlogpageController;
use App\Http\Controllers\Front\CategoriesController;
use App\Http\Controllers\Front\ContactusController;
use App\Http\Controllers\Front\CoursesController;
use App\Http\Controllers\Front\FooterController;
use App\Http\Controllers\Front\HeaderController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public (front-end) routes
|--------------------------------------------------------------------------
| Ported from the legacy per-module route files. URLs preserved exactly.
*/

Route::get('/', [HomeController::class, 'home']);

// XML sitemap (generated from live data)
Route::get('sitemap.xml', [SitemapController::class, 'index']);

// Header / footer partial endpoints + newsletter subscribe
Route::get('header', [HeaderController::class, 'welcome']);
Route::get('footer', [FooterController::class, 'welcome']);
Route::post('/subscribe', [FooterController::class, 'subscribe'])->middleware('form.protect')->name('subscribe');

// Contact us
Route::get('contact-us', [ContactusController::class, 'contactus']);
Route::post('/contact-us/store', [ContactusController::class, 'submitForm'])->middleware('form.protect')->name('submit.form');

// Blog
Route::get('blog', [BlogpageController::class, 'blog']);
Route::get('blog-listing', [BlogpageController::class, 'blog']);
Route::get('/search-posts', [BlogpageController::class, 'search'])->name('search.posts');
// Old WordPress blog URLs -> new URLs (301). Config: config/redirects.php. Must stay BEFORE blog/{slug}.
foreach (config('redirects.blog_slugs', []) as $oldSlug => $newSlug) {
    Route::permanentRedirect('blog/'.$oldSlug, '/blog/'.$newSlug);
}
foreach (config('redirects.blog_list_prefixes', []) as $prefix) {
    // /blog/category/x, /blog/author/x, /blog/page/2, /blog/tag/x have no equivalent page -> blog listing
    Route::permanentRedirect('blog/'.$prefix, '/blog');
    Route::get('blog/'.$prefix.'/{any}', fn () => redirect('/blog', 301))->where('any', '.*');
}
Route::get('blog/{slug}', [BlogpageController::class, 'blogDetails']);
// Old static-site *.html pages -> new pages (301). Config: config/redirects.php ('html_pages').
foreach (config('redirects.html_pages', []) as $oldPage => $target) {
    Route::permanentRedirect($oldPage, $target);
}
Route::get('international-paid-internship/{slug}', [BlogpageController::class, 'intprogrampageDetails']);

// Courses
// The old /courses page was an unfinished design mock-up (dummy text); the real list is APCA Programs.
Route::permanentRedirect('courses', '/apca-programs');
Route::get('course/{slug}', [CoursesController::class, 'courseDetails']);
Route::get('/track-pdf-download/{id}', [CoursesController::class, 'download'])->name('track.pdf.download');

// Categories (queries a table not present locally — see controller note)
Route::get('categories/{category}', [CategoriesController::class, 'getCategoryPage']);
Route::get('{currency}/categories/{category}', [CategoriesController::class, 'getCategoryPageCurrency']);

// About-us cluster
Route::get('about-us', [AboutusController::class, 'explore']);
Route::get('achivements', [AboutusController::class, 'achivements']);
Route::get('achivements-gallery', [AboutusController::class, 'achivementsGallery']);
Route::get('faculty', [AboutusController::class, 'faculty']);
Route::get('academy-resource', [AboutusController::class, 'academy']);
Route::get('international-paid-internship', [AboutusController::class, 'internationalPaidInternship']);
Route::get('faq', [AboutusController::class, 'faq']);
Route::get('career', [AboutusController::class, 'career']);
Route::get('accomodation', [AboutusController::class, 'accomodation']);
Route::get('online-registration', [AboutusController::class, 'onlineRegistration']);
Route::get('recipe-and-inspiration', [AboutusController::class, 'recipeAndInspiration']);
Route::get('pay-now', [AboutusController::class, 'paynow']);
Route::get('privacy-policy', [AboutusController::class, 'privacypolicy']);
Route::get('terms-and-conditions', [AboutusController::class, 'termsandconditions']);
Route::get('gallery', [AboutusController::class, 'gallery']);
Route::get('news', [AboutusController::class, 'news']);
// News (dynamic since 2026-12-07; table tbl_news). The old static /news-details placeholder -> /news.
Route::permanentRedirect('news-details', '/news');
Route::get('news/{slug}', [AboutusController::class, 'newsDetails']);
Route::get('newsletter', [AboutusController::class, 'newsletter']);
Route::get('message-from-founder', [AboutusController::class, 'messageFromFounder']);
Route::get('awards-accolades', [AboutusController::class, 'AwardsAccolades']);
Route::get('admission', [AboutusController::class, 'admission']);
Route::get('career-opportunities', [AboutusController::class, 'careerOpportunities']);
Route::get('industrial-visit', [AboutusController::class, 'industrialVisit']);
// Duplicate legacy URL with no view (was a 500 error) -> the real page.
Route::permanentRedirect('recipes-and-inspiration', '/recipe-and-inspiration');
Route::get('chef-educators', [AboutusController::class, 'chefEducator']);
Route::get('apca-alumni', [AboutusController::class, 'apcaAlumni']);
Route::get('apca-programs', [AboutusController::class, 'apcaPrograms']);
// Old static pages: the flyers and intake calendar now live on Academy Resources (admin-managed).
Route::permanentRedirect('program-flyers', '/academy-resource');
Route::permanentRedirect('academic-intake-calendar', '/academy-resource');
Route::get('program-application', [AboutusController::class, 'programApplication']);
Route::get('visit-the-academy', [AboutusController::class, 'visitTheAcademy']);
Route::get('bangalore', [AboutusController::class, 'bangalore']);
Route::get('gurgaon', [AboutusController::class, 'gurgaon']);
Route::get('mumbai', [AboutusController::class, 'mumbai']);
Route::get('delhi', [AboutusController::class, 'delhi']);
