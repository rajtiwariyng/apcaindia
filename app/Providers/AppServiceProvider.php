<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ported views keep their legacy l5-modular namespaces (`Admin::`, `Home::`, …).
        View::addNamespace('Admin', resource_path('views/admin'));
        View::addNamespace('Header', resource_path('views/header'));
        View::addNamespace('Home', resource_path('views/home'));
        View::addNamespace('Footer', resource_path('views/footer'));
        View::addNamespace('Aboutus', resource_path('views/aboutus'));
        View::addNamespace('Blogpage', resource_path('views/blogpage'));
        View::addNamespace('Categories', resource_path('views/categories'));
        View::addNamespace('Courses', resource_path('views/courses'));
        View::addNamespace('Contactus', resource_path('views/contactus'));

        // Page links: the admin uses Bootstrap 3 (no Tailwind), so Laravel's default Tailwind links rendered as bare
        // "« Previous Next »" text. Only the admin lists call links() (the public pages don't), so this is admin-only in effect.
        Paginator::defaultView('pagination::admin');
    }
}
