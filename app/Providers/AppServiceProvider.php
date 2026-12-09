<?php

namespace App\Providers;

use App\Listeners\LogAuthActivity;
use App\Services\BusinessGroupService;
use App\Services\ContactService;
use App\Services\SeoService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Event;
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
        // Kelompok usaha dipakai navbar, beranda, daftar layanan, dan form kontak.
        // Dikirim dari satu tempat ini agar tidak ditulis ulang di setiap controller halaman publik.
        View::composer(['layouts.public', 'web.*'], function (ViewContract $view) {
            $view->with('businessGroups', app(BusinessGroupService::class)->groups());
        });

        // Data kontak dipakai halaman Kontak, footer (layouts.public), dan kartu kontak di <x-web.cta-band>.
        // Sama seperti di atas: dikirim dari satu tempat agar tidak ditulis ulang di setiap controller.
        View::composer(['layouts.public', 'web.*', 'components.web.cta-band'], function (ViewContract $view) {
            $view->with('contact', app(ContactService::class)->content());
        });

        // Data terstruktur (JSON-LD) perusahaan untuk <head> semua halaman publik.
        // Memakai $contact dari composer di atas; fallback ke ContactService jika urutan composer berubah.
        View::composer('layouts.public', function (ViewContract $view) {
            $contact = $view->getData()['contact'] ?? app(ContactService::class)->content();

            $view->with('schema', app(SeoService::class)->organizationSchema($contact));
        });

        // Login dan logout admin dicatat ke riwayat aktivitas
        Event::listen(Login::class, [LogAuthActivity::class, 'onLogin']);
        Event::listen(Logout::class, [LogAuthActivity::class, 'onLogout']);
    }
}
