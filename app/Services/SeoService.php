<?php

namespace App\Services;

use App\Models\BusinessActivity;

class SeoService
{
    /**
     * Halaman tetap untuk sitemap. 'route' = nama route di routes/web.php.
     *
     * @return array<int, array{route: string, changefreq: string, priority: string}>
     */
    public function sitemapPages(): array
    {
        return [
            ['route' => 'home', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['route' => 'business-lines', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['route' => 'about', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'contact', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'gallery', 'changefreq' => 'weekly', 'priority' => '0.6'],
        ];
    }

    /**
     * Halaman detail layanan untuk sitemap, ikut bertambah otomatis saat admin menambah layanan.
     *
     * @return array<int, array{slug: string, lastmod: string|null}>
     */
    public function sitemapActivities(): array
    {
        return BusinessActivity::ordered()
            ->get(['slug', 'updated_at'])
            ->map(fn (BusinessActivity $activity) => [
                'slug' => $activity->slug,
                'lastmod' => $activity->updated_at?->toDateString(),
            ])
            ->all();
    }

    /**
     * Data terstruktur (JSON-LD) perusahaan dan website, dipasang di semua halaman publik.
     * Memakai data kontak yang sama dengan footer agar selalu sinkron dengan CMS.
     *
     * @param  array<string, mixed>  $contact  hasil ContactService::content()
     */
    public function organizationSchema(array $contact): array
    {
        $organization = array_filter([
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => config('company.name'),
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'description' => config('company.description'),
            'telephone' => $contact['phone_link'] ?? null,
            'email' => $contact['email'] ?? null,
            'address' => filled($contact['address'] ?? null) ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $contact['address'],
                'addressCountry' => 'ID',
            ] : null,
        ], fn ($value) => filled($value));

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organization,
                [
                    '@type' => 'WebSite',
                    'name' => config('company.name'),
                    'url' => url('/'),
                    'inLanguage' => 'id',
                    'publisher' => ['@id' => url('/').'#organization'],
                ],
            ],
        ];
    }

    /**
     * Data terstruktur (JSON-LD) jejak halaman, agar Google menampilkan "Beranda > Bidang Usaha > ..." di hasil pencarian.
     *
     * @param  array<int, array{name: string, url: string}>  $crumbs  urut dari Beranda sampai halaman saat ini
     */
    public function breadcrumbSchema(array $crumbs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)
                ->values()
                ->map(fn (array $crumb, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ])
                ->all(),
        ];
    }
}
