<?php

namespace Tests\Feature\Admin;

use App\Models\HomePage;
use App\Models\User;
use Database\Seeders\HomePageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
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
            'hero_title' => 'Judul Beranda Baru',
            'hero_description' => 'Deskripsi beranda baru.',
            'hero_button_label' => 'Lihat Layanan',
            'highlights_intro' => 'Pengantar baru.',
            'highlights' => [['icon' => 'bolt', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.', 'image' => '']],
            ...$overrides,
        ];
    }

    private function makeHome(array $attributes = []): HomePage
    {
        return HomePage::create([
            'hero_title' => 'Judul lama',
            'hero_description' => 'Deskripsi lama.',
            'hero_button_label' => 'Tombol lama',
            'highlights_intro' => 'Pengantar lama.',
            'highlights' => [['icon' => 'squares', 'title' => 'Judul lama', 'description' => 'Deskripsi lama.', 'image' => null]],
            ...$attributes,
        ]);
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/home')->assertRedirect(route('login'));
        $this->put('/admin/home', $this->payload())->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_form_walau_tabel_masih_kosong(): void
    {
        $this->login();

        // Tabel kosong: form terisi dari isi awal di config/company.php
        $this->get('/admin/home')
            ->assertOk()
            ->assertSee('Bagian Utama (Hero)')
            ->assertSee(config('company.heroes.home.title'));
    }

    public function test_simpan_pertama_membuat_satu_data_dan_beranda_ikut_berubah(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload())
            ->assertRedirect(route('admin.home.edit'));

        $this->assertDatabaseCount('home_pages', 1);

        // Judul tanpa penanda [[ ]]: kata terakhirnya dibungkus <span> merah oleh TitleHelper,
        // jadi yang dicek hanya bagian awalnya
        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Beranda')
            ->assertSee('Deskripsi beranda baru.')
            ->assertSee('Lihat Layanan')
            ->assertSee('Pengantar baru.')
            ->assertSee('Layanan yang cepat.');
    }

    public function test_beranda_tetap_tampil_dari_isi_awal_saat_tabel_kosong(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('company.highlights.0.title'));
    }

    public function test_simpan_berikutnya_memperbarui_data_yang_sama(): void
    {
        $this->login();
        $this->seed(HomePageSeeder::class);

        $this->put('/admin/home', $this->payload())->assertRedirect(route('admin.home.edit'));

        $this->assertDatabaseCount('home_pages', 1);
        $this->assertSame('Judul Beranda Baru', HomePage::firstOrFail()->hero_title);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => HomePage::class,
            'action' => 'updated',
        ]);
    }

    public function test_seeder_tidak_menimpa_isi_yang_sudah_diubah(): void
    {
        $this->makeHome(['hero_title' => 'Judul dari CMS']);

        $this->seed(HomePageSeeder::class);

        $this->assertDatabaseCount('home_pages', 1);
        $this->assertSame('Judul dari CMS', HomePage::firstOrFail()->hero_title);
    }

    public function test_kolom_wajib_harus_diisi(): void
    {
        $this->login();

        $this->put('/admin/home', [])
            ->assertSessionHasErrors(['hero_title', 'hero_description', 'highlights']);

        $this->assertDatabaseCount('home_pages', 0);
    }

    public function test_tombol_hero_boleh_dikosongkan(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload(['hero_button_label' => '']))
            ->assertRedirect(route('admin.home.edit'));

        $this->assertNull(HomePage::firstOrFail()->hero_button_label);
    }

    public function test_baris_keunggulan_yang_kosong_dibuang(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload([
            'highlights' => [
                ['icon' => 'bolt', 'title' => '', 'description' => '', 'image' => ''],
                ['icon' => 'bolt', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.', 'image' => ''],
            ],
        ]))->assertRedirect(route('admin.home.edit'));

        $this->assertCount(1, HomePage::firstOrFail()->highlights);
    }

    public function test_keunggulan_tanpa_judul_ditolak(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload([
            'highlights' => [['icon' => 'bolt', 'title' => '', 'description' => 'Ada deskripsi', 'image' => '']],
        ]))->assertSessionHasErrors('highlights.0.title');
    }

    public function test_ikon_yang_tidak_terdaftar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload([
            'highlights' => [['icon' => 'tidak-ada', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.', 'image' => '']],
        ]))->assertSessionHasErrors('highlights.0.icon');
    }

    public function test_link_foto_keunggulan_harus_berupa_url(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload([
            'highlights' => [['icon' => 'bolt', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.', 'image' => 'bukan-url']],
        ]))->assertSessionHasErrors('highlights.0.image');
    }

    public function test_mengganti_foto_hero_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('home/lama.jpg', 'isi');
        $this->makeHome(['hero_image' => 'home/lama.jpg']);

        $this->put('/admin/home', $this->payload(['hero_image' => $this->photo('baru.jpg')]))
            ->assertRedirect(route('admin.home.edit'));

        $home = HomePage::firstOrFail();
        Storage::disk('public')->assertMissing('home/lama.jpg');
        Storage::disk('public')->assertExists($home->hero_image);
    }

    public function test_update_tanpa_foto_baru_tidak_mengubah_foto(): void
    {
        $this->login();
        $this->makeHome(['hero_image' => 'https://example.com/a.jpg']);

        $this->put('/admin/home', $this->payload())->assertRedirect(route('admin.home.edit'));

        $this->assertSame('https://example.com/a.jpg', HomePage::firstOrFail()->hero_image);
    }

    public function test_foto_hero_bisa_dihapus_lewat_checkbox(): void
    {
        $this->login();
        Storage::disk('public')->put('home/hero.jpg', 'isi');
        $this->makeHome(['hero_image' => 'home/hero.jpg']);

        $this->put('/admin/home', $this->payload(['remove_hero_image' => '1']))
            ->assertRedirect(route('admin.home.edit'));

        $this->assertNull(HomePage::firstOrFail()->hero_image);
        Storage::disk('public')->assertMissing('home/hero.jpg');
    }

    public function test_file_selain_gambar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/home', $this->payload([
            'hero_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('hero_image');
    }
}
