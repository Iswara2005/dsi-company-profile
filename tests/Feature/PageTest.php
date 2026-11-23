<?php

namespace Tests\Feature;

use Database\Seeders\BusinessActivitySeeder;
use Database\Seeders\BusinessGroupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Data awal kelompok dan layanan diambil dari config/company.php lewat seeder
        $this->seed(BusinessGroupSeeder::class);
        $this->seed(BusinessActivitySeeder::class);
    }

    public function test_semua_halaman_publik_dapat_dibuka(): void
    {
        foreach (['/', '/tentang-kami', '/bidang-usaha', '/galeri', '/kontak'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_semua_halaman_detail_layanan_dapat_dibuka(): void
    {
        foreach (config('company.business_activities') as $activity) {
            $this->get(route('business-lines.show', $activity['slug']))->assertOk();
        }
    }

    public function test_halaman_solusi_iot_lama_sudah_tidak_ada(): void
    {
        $this->get('/solusi-iot')->assertNotFound();
    }

    public function test_beranda_menampilkan_kelompok_bidang_usaha(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Komputer & Piranti Lunak')
            ->assertSee('Konsultasi IoT');
    }
}
