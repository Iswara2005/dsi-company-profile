<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\BusinessActivityController;
use App\Http\Controllers\Admin\BusinessGroupController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PageHeroController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Harus di atas resource galleries agar "reorder" tidak dianggap id foto
    Route::put('galleries/reorder', [GalleryController::class, 'updateOrder'])->name('galleries.reorder.update');
    Route::resource('galleries', GalleryController::class)->except('show');

    // Harus di atas resource business-groups agar "reorder" tidak dianggap id kelompok
    Route::put('business-groups/reorder', [BusinessGroupController::class, 'updateOrder'])->name('business-groups.reorder.update');
    Route::resource('business-groups', BusinessGroupController::class)->except('show');

    // Harus di atas resource business-activities agar "reorder" tidak dianggap id layanan
    Route::put('business-activities/reorder', [BusinessActivityController::class, 'updateOrder'])->name('business-activities.reorder.update');
    Route::resource('business-activities', BusinessActivityController::class)->except('show');

    // Halaman Tentang Kami hanya satu data (bukan daftar), jadi memakai edit + update, bukan resource
    Route::get('about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('about', [AboutController::class, 'update'])->name('about.update');

    // Halaman Beranda hanya satu data (bukan daftar), jadi memakai edit + update, bukan resource
    Route::get('home', [HomeController::class, 'edit'])->name('home.edit');
    Route::put('home', [HomeController::class, 'update'])->name('home.update');

    // Halaman Kontak hanya satu data (bukan daftar), jadi memakai edit + update, bukan resource
    Route::get('contact', [ContactController::class, 'edit'])->name('contact.edit');
    Route::put('contact', [ContactController::class, 'update'])->name('contact.update');

    // Hero Tentang Kami, Layanan, dan Galeri: satu route untuk ketiganya, {page} dibatasi ke kunci di config/admin.php
    Route::put('page-heroes/{page}', [PageHeroController::class, 'update'])
        ->whereIn('page', array_keys(config('admin.page_heroes')))
        ->name('page-heroes.update');
});
