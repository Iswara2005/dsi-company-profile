<?php

use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\BusinessLineController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');
Route::get('/bidang-usaha', [BusinessLineController::class, 'index'])->name('business-lines');
Route::get('/bidang-usaha/{slug}', [BusinessLineController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('business-lines.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

// Untuk mesin pencari (Google dkk)
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
