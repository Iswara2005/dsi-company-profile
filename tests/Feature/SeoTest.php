<?php

namespace Tests\Feature;

use Database\Seeders\BusinessActivitySeeder;
use Database\Seeders\BusinessGroupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(BusinessGroupSeeder::class);
        $this->seed(BusinessActivitySeeder::class);
    }

    public function test_halaman_publik_memiliki_canonical_open_graph_dan_data_terstruktur(): void
    {
        foreach (['/', '/tentang-kami', '/bidang-usaha', '/galeri', '/kontak'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<link rel="canonical" href="'.url($url).'">', false)
                ->assertSee('property="og:title"', false)
                ->assertSee('property="og:image"', false)
                ->assertSee('"@type":"Organization"', false);
        }
    }

    public function test_deskripsi_meta_berbeda_di_tiap_halaman(): void
    {
        $descriptions = [];

        foreach (['/', '/tentang-kami', '/galeri', '/kontak'] as $url) {
            preg_match('/<meta name="description" content="([^"]+)"/', $this->get($url)->getContent(), $match);

            $this->assertNotEmpty($match[1] ?? null, "Deskripsi kosong di {$url}");
            $descriptions[] = $match[1];
        }

        $this->assertCount(4, array_unique($descriptions));
    }

    public function test_halaman_detail_layanan_memiliki_jejak_halaman_dan_judul_sendiri(): void
    {
        $activity = config('company.business_activities')[0];

        $this->get(route('business-lines.show', $activity['slug']))
            ->assertOk()
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<link rel="canonical" href="'.route('business-lines.show', $activity['slug']).'">', false);
    }

    public function test_robots_txt_memblokir_admin_dan_menunjuk_ke_sitemap(): void
    {
        $response = $this->get('/robots.txt')->assertOk();

        $this->assertStringContainsString('text/plain', $response->headers->get('Content-Type'));
        $response->assertSee('Disallow: /admin', false)
            ->assertSee('Disallow: /login', false)
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_sitemap_memuat_halaman_tetap_dan_semua_detail_layanan(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('<?xml', $response->getContent());

        foreach (['home', 'about', 'business-lines', 'gallery', 'contact'] as $name) {
            $response->assertSee('<loc>'.route($name).'</loc>', false);
        }

        foreach (config('company.business_activities') as $activity) {
            $response->assertSee('<loc>'.route('business-lines.show', $activity['slug']).'</loc>', false);
        }
    }

    public function test_sitemap_tidak_memuat_halaman_admin_dan_login(): void
    {
        $this->get('/sitemap.xml')
            ->assertDontSee('/admin', false)
            ->assertDontSee('/login', false);
    }

    public function test_halaman_login_tidak_diindeks_mesin_pencari(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('noindex', false);
    }

    public function test_file_fisik_robots_txt_jika_ada_harus_berisi_aturan_yang_benar(): void
    {
        $path = public_path('robots.txt');

        if (! file_exists($path)) {
            $this->assertTrue(true);

            return;
        }

        $isi = file_get_contents($path);

        $this->assertStringNotContainsString('@echo', $isi);
        $this->assertStringContainsString('User-agent: *', $isi);
        $this->assertStringContainsString('Disallow: /admin', $isi);
        $this->assertStringContainsString('Disallow: /login', $isi);
    }
}
