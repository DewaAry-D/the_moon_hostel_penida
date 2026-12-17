<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoPageController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:public-web')->group(function (): void {
    Route::get('/sitemap.xml', SitemapController::class)
        ->name('sitemap');

    Route::get('/', HomeController::class)
        ->middleware('locale')
        ->name('root');

    Route::get('/about', [InfoPageController::class, 'about'])
        ->middleware('locale')
        ->name('about.root');

    Route::get('/contact', [InfoPageController::class, 'contact'])
        ->middleware('locale')
        ->name('contact.root');

    Route::get('/terms', [LegalPageController::class, 'terms'])
        ->middleware('locale')
        ->name('terms.root');

    Route::get('/privacy', [LegalPageController::class, 'privacy'])
        ->middleware('locale')
        ->name('privacy.root');

    Route::get('/{locale}', HomeController::class)
        ->whereIn('locale', ['id', 'en'])
        ->middleware('locale')
        ->name('home');

    Route::get('/{locale}/about', [InfoPageController::class, 'about'])
        ->whereIn('locale', ['id', 'en'])
        ->middleware('locale')
        ->name('about');

    Route::get('/{locale}/contact', [InfoPageController::class, 'contact'])
        ->whereIn('locale', ['id', 'en'])
        ->middleware('locale')
        ->name('contact');

    Route::get('/{locale}/terms', [LegalPageController::class, 'terms'])
        ->whereIn('locale', ['id', 'en'])
        ->middleware('locale')
        ->name('terms');

    Route::get('/{locale}/privacy', [LegalPageController::class, 'privacy'])
        ->whereIn('locale', ['id', 'en'])
        ->middleware('locale')
        ->name('privacy');
});
