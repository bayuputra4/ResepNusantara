<?php

use App\Http\Controllers\ResepController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ResepController::class, 'index']);
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::resource('resep', ResepController::class)->except(['show']);
Route::get('/resep/{slug}', [ResepController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('resep.show');
