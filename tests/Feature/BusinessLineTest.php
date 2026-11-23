<?php

namespace Tests\Feature;

use App\Models\BusinessActivity;
use App\Services\BusinessActivityService;
use Database\Seeders\BusinessActivitySeeder;
use Database\Seeders\BusinessGroupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessLineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Data awal kelompok dan layanan diambil dari config/company.php lewat seeder
        $this->seed(BusinessGroupSeeder::class);
        $this->seed(BusinessActivitySeeder::class);
    }

    public function test_halaman_bidang_usaha_menampilkan_semua_layanan(): void
    {
        $this->get('/bidang-usaha')
            ->assertOk()
            ->assertSee('Perdagangan Besar Piranti Lunak')
            ->assertSee('Perancangan Internet of Things');
    }

    public function test_filter_kelompok_hanya_menampilkan_layanan_di_kelompok_itu(): void
    {
        $this->get('/bidang-usaha?kelompok=konsultasi-iot')
            ->assertOk()
            ->assertSee('Perancangan Internet of Things')
            ->assertDontSee('Perdagangan Besar Piranti Lunak');
    }

    public function test_kelompok_tidak_dikenal_menampilkan_semua_layanan(): void
    {
        $this->get('/bidang-usaha?kelompok=tidak-ada')
            ->assertOk()
            ->assertSee('Perdagangan Besar Piranti Lunak');
    }

    public function test_halaman_detail_layanan_dapat_dibuka(): void
    {
        $this->get('/bidang-usaha/konsultasi-perancangan-iot')
            ->assertOk()
            ->assertSee('Konsultasi Kebutuhan');
    }

    public function test_halaman_detail_tidak_dikenal_mengembalikan_404(): void
    {
        $this->get('/bidang-usaha/tidak-ada')->assertNotFound();
    }

    public function test_layanan_baru_dari_cms_tampil_di_halaman_publik(): void
    {
        BusinessActivity::create([
            'group_slug' => 'komputer-piranti-lunak',
            'slug' => 'layanan-tambahan-uji',
            'title' => 'Layanan Tambahan Uji',
            'short' => 'Ringkasan uji.',
            'description' => "Paragraf satu.\n\nParagraf dua.",
            'sort_order' => 99,
        ]);

        $this->get('/bidang-usaha')->assertOk()->assertSee('Layanan Tambahan Uji');
        $this->get('/bidang-usaha/layanan-tambahan-uji')
            ->assertOk()
            ->assertSee('Paragraf satu.')
            ->assertSee('Paragraf dua.');
    }

    public function test_foto_sampul_unsplash_disesuaikan_ukurannya(): void
    {
        $activity = app(BusinessActivityService::class)->findActivity('piranti-lunak');

        $this->assertStringContainsString('w=800', $activity['cover_thumb']);
        $this->assertStringContainsString('w=1920', $activity['cover_hero']);
        $this->assertStringContainsString('w=2400', $activity['cover_full']);
    }

    public function test_layanan_tanpa_foto_memakai_foto_kelompok(): void
    {
        $activity = app(BusinessActivityService::class)->findActivity('konsultasi-perancangan-iot');

        $this->assertNull($activity['image']);
        $this->assertNotNull($activity['cover']);
    }
}
