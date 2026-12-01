<?php

namespace Tests\Feature\Admin;

use App\Helpers\TitleHelper;
use App\Models\PageHero;
use App\Models\User;
use Database\Seeders\BusinessActivitySeeder;
use Database\Seeders\BusinessGroupSeeder;
use Database\Seeders\PageHeroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PageHeroTest extends TestCase
{
    use RefreshDatabase;

    // kunci halaman => [halaman admin tempat form hero, halaman publik, route edit]
    private const PAGES = [
        'about' => ['/admin/about', '/tentang-kami', 'admin.about.edit'],
        'business-lines' => ['/admin/business-activities', '/bidang-usaha', 'admin.business-activities.index'],
        'gallery' => ['/admin/galleries', '/galeri', 'admin.galleries.index'],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(BusinessGroupSeeder::class);
        $this->seed(BusinessActivitySeeder::class);
    }

    private function login(): void
    {
        $this->actingAs(User::factory()->create());
    }

    private function photo(string $name = 'foto.jpg'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 100, 'image/jpeg');
    }

    private function payload(array $overrides = []): array
    {
        return [
            'hero_title' => 'Judul Hero Baru',
            'hero_description' => 'Deskripsi hero baru.',
            'hero_button_label' => 'Tombol Baru',
            ...$overrides,
        ];
    }

    private function makeHero(string $page, array $attributes = []): PageHero
    {
        return PageHero::create([
            'page' => $page,
            'hero_title' => 'Judul lama',
            'hero_description' => 'Deskripsi lama.',
            ...$attributes,
        ]);
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->put('/admin/page-heroes/about', $this->payload())->assertRedirect(route('login'));
    }

    public function test_halaman_yang_tidak_terdaftar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/page-heroes/tidak-ada', $this->payload())->assertNotFound();
        $this->assertDatabaseCount('page_heroes', 0);
    }

    public function test_kartu_hero_tampil_di_halaman_cms_walau_tabel_masih_kosong(): void
    {
        $this->login();

        foreach (self::PAGES as $page => [$adminUrl]) {
            $this->get($adminUrl)
                ->assertOk()
                ->assertSee('Bagian Utama (Hero)')
                ->assertSee(TitleHelper::plain(config("company.heroes.$page.title")));
        }
    }

    public function test_halaman_publik_tetap_tampil_dari_isi_awal_saat_tabel_kosong(): void
    {
        foreach (self::PAGES as $page => [, $publicUrl]) {
            $this->get($publicUrl)
                ->assertOk()
                ->assertSee(config("company.heroes.$page.description"));
        }
    }

    public function test_simpan_pertama_membuat_satu_data_dan_halaman_publik_ikut_berubah(): void
    {
        $this->login();

        foreach (self::PAGES as $page => [, $publicUrl, $editRoute]) {
            $this->put("/admin/page-heroes/$page", $this->payload())
                ->assertRedirect(route($editRoute));

            $this->get($publicUrl)
                ->assertOk()
                ->assertSee('Judul Hero Baru')
                ->assertSee('Deskripsi hero baru.')
                ->assertSee('Tombol Baru');
        }

        $this->assertDatabaseCount('page_heroes', 3);
    }

    public function test_simpan_berikutnya_memperbarui_data_yang_sama_dan_tercatat(): void
    {
        $this->login();
        $this->seed(PageHeroSeeder::class);

        $this->put('/admin/page-heroes/about', $this->payload())->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseCount('page_heroes', 3);
        $this->assertSame('Judul Hero Baru', PageHero::where('page', 'about')->firstOrFail()->hero_title);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => PageHero::class,
            'subject_name' => 'Tentang Kami',
            'action' => 'updated',
        ]);
    }

    public function test_seeder_tidak_menimpa_isi_yang_sudah_diubah(): void
    {
        $this->makeHero('about', ['hero_title' => 'Judul dari CMS']);

        $this->seed(PageHeroSeeder::class);

        $this->assertDatabaseCount('page_heroes', 3);
        $this->assertSame('Judul dari CMS', PageHero::where('page', 'about')->firstOrFail()->hero_title);
    }

    public function test_judul_dan_deskripsi_wajib_diisi(): void
    {
        $this->login();

        $this->put('/admin/page-heroes/gallery', [])
            ->assertSessionHasErrors(['hero_title', 'hero_description']);

        $this->assertDatabaseCount('page_heroes', 0);
    }

    public function test_tombol_hero_boleh_dikosongkan(): void
    {
        $this->login();

        // Label unik, supaya tidak tertukar dengan tombol "Hubungi Kami" milik band ajakan di bawah halaman
        $this->put('/admin/page-heroes/business-lines', $this->payload(['hero_button_label' => 'Tombol Khusus Hero']));
        $this->get('/bidang-usaha')->assertOk()->assertSee('Tombol Khusus Hero');

        $this->put('/admin/page-heroes/business-lines', $this->payload(['hero_button_label' => '']))
            ->assertRedirect(route('admin.business-activities.index'));

        $this->assertNull(PageHero::where('page', 'business-lines')->firstOrFail()->hero_button_label);
        $this->get('/bidang-usaha')->assertOk()->assertDontSee('Tombol Khusus Hero');
    }

    public function test_mengganti_foto_hero_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('page-heroes/lama.jpg', 'isi');
        $this->makeHero('about', ['hero_image' => 'page-heroes/lama.jpg']);

        $this->put('/admin/page-heroes/about', $this->payload(['hero_image' => $this->photo('baru.jpg')]))
            ->assertRedirect(route('admin.about.edit'));

        $hero = PageHero::where('page', 'about')->firstOrFail();
        Storage::disk('public')->assertMissing('page-heroes/lama.jpg');
        Storage::disk('public')->assertExists($hero->hero_image);
    }

    public function test_update_tanpa_foto_baru_tidak_mengubah_foto(): void
    {
        $this->login();
        $this->makeHero('gallery', ['hero_image' => 'https://example.com/a.jpg']);

        $this->put('/admin/page-heroes/gallery', $this->payload())->assertRedirect(route('admin.galleries.index'));

        $this->assertSame('https://example.com/a.jpg', PageHero::where('page', 'gallery')->firstOrFail()->hero_image);
    }

    public function test_foto_hero_bisa_dikembalikan_ke_foto_bawaan_lewat_checkbox(): void
    {
        $this->login();
        Storage::disk('public')->put('page-heroes/hero.jpg', 'isi');
        $this->makeHero('about', ['hero_image' => 'page-heroes/hero.jpg']);

        $this->put('/admin/page-heroes/about', $this->payload(['remove_hero_image' => '1']))
            ->assertRedirect(route('admin.about.edit'));

        $this->assertNull(PageHero::where('page', 'about')->firstOrFail()->hero_image);
        Storage::disk('public')->assertMissing('page-heroes/hero.jpg');

        // Tanpa foto buatan admin, website memakai foto bawaan dari config.
        // Link berisi "&" yang di HTML menjadi "&amp;", jadi biarkan assertSee meng-escape sendiri.
        $this->get('/tentang-kami')->assertSee(config('company.heroes.about.image'));
    }

    public function test_file_selain_gambar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/page-heroes/about', $this->payload([
            'hero_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('hero_image');
    }

    public function test_foto_lebih_dari_2_mb_ditolak(): void
    {
        $this->login();

        $this->put('/admin/page-heroes/about', $this->payload([
            'hero_image' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ]))->assertSessionHasErrors('hero_image');
    }
}