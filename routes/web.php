<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:public-web')->group(function (): void {
    Route::get('/sitemap.xml', SitemapController::class)
        ->name('sitemap');

    Route::get('/', HomeController::class)
        ->middleware('locale')
        ->name('root');

    Route::get('/{locale}', HomeController::class)
        ->whereIn('locale', ['id', 'en'])
        ->middleware('locale')
        ->name('home');
});
