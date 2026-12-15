<?php

use App\Http\Middleware\AuthenticateAdmin;
use App\Http\Middleware\AuthorizeAdmin;
use App\Http\Middleware\KeepHtmlUrls;
use App\Http\Middleware\LazyLoadImages;
use App\Http\Middleware\ProtectPublicForm;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(KeepHtmlUrls::class); // old *.html URLs served as-is (config/redirects.php html_pages_kept)
        $middleware->web(append: [LazyLoadImages::class]); // public pages: lazy-load images below the fold (no quality change)
        $middleware->alias([
            'auth.admin' => AuthenticateAdmin::class,
            'form.protect' => ProtectPublicForm::class, // public form spam protection
            'admin.can' => AuthorizeAdmin::class, // role permissions, App\Support\AdminAccess
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
