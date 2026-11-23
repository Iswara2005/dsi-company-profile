<?php

namespace Tests\Feature\Admin;

use App\Models\AboutPage;
use App\Models\User;
use Database\Seeders\AboutPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutPageTest extends TestCase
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
            'profile' => "Paragraf satu.\n\nParagraf dua.",
            'vision' => 'Visi baru perusahaan.',
            'missions' => [['text' => 'Misi satu.'], ['text' => 'Misi dua.']],
            'advantages_intro' => 'Pengantar baru.',
            'advantages' => [['icon' => 'bolt', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.']],
            ...$overrides,
        ];
    }

    private function makeAbout(array $attributes = []): AboutPage
    {
        return AboutPage::create([
            'profile' => 'Profil lama.',
            'vision' => 'Visi lama.',
            'missions' => [['text' => 'Misi lama.']],
            'advantages_intro' => 'Pengantar lama.',
            'advantages' => [['icon' => 'squares', 'title' => 'Judul lama', 'description' => 'Deskripsi lama.']],
            ...$attributes,
        ]);
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/about')->assertRedirect(route('login'));
        $this->put('/admin/about', $this->payload())->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_form_walau_tabel_masih_kosong(): void
    {
        $this->login();

        // Tabel kosong: form terisi dari isi awal di config/company.php
        $this->get('/admin/about')
            ->assertOk()
            ->assertSee('Profil Perusahaan')
            ->assertSee(config('company.about.vision'));
    }

    public function test_simpan_pertama_membuat_satu_data_dan_halaman_publik_ikut_berubah(): void
    {
        $this->login();

        $this->put('/admin/about', $this->payload())
            ->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseCount('about_pages', 1);

        $about = AboutPage::firstOrFail();
        $this->assertSame('Visi baru perusahaan.', $about->vision);
        $this->assertSame([['text' => 'Misi satu.'], ['text' => 'Misi dua.']], $about->missions);
        $this->assertSame('Cepat', $about->advantages[0]['title']);

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Visi baru perusahaan.')
            ->assertSee('Paragraf dua.')
            ->assertSee('Misi satu.')
            ->assertSee('Layanan yang cepat.');
    }

    public function test_simpan_berikutnya_memperbarui_data_yang_sama(): void
    {
        $this->login();
        $this->seed(AboutPageSeeder::class);

        $this->put('/admin/about', $this->payload())->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseCount('about_pages', 1);
        $this->assertSame('Visi baru perusahaan.', AboutPage::firstOrFail()->vision);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => AboutPage::class,
            'action' => 'updated',
        ]);
    }

    public function test_seeder_tidak_menimpa_isi_yang_sudah_diubah(): void
    {
        $this->makeAbout(['vision' => 'Visi dari CMS.']);

        $this->seed(AboutPageSeeder::class);

        $this->assertDatabaseCount('about_pages', 1);
        $this->assertSame('Visi dari CMS.', AboutPage::firstOrFail()->vision);
    }

    public function test_kolom_wajib_harus_diisi(): void
    {
        $this->login();

        $this->put('/admin/about', [])
            ->assertSessionHasErrors(['profile', 'vision', 'missions', 'advantages']);

        $this->assertDatabaseCount('about_pages', 0);
    }

    public function test_baris_misi_dan_keunggulan_yang_kosong_dibuang(): void
    {
        $this->login();

        $this->put('/admin/about', $this->payload([
            'missions' => [['text' => '   '], ['text' => 'Misi A']],
            'advantages' => [
                ['icon' => 'bolt', 'title' => '', 'description' => ''],
                ['icon' => 'bolt', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.'],
            ],
        ]))->assertRedirect(route('admin.about.edit'));

        $about = AboutPage::firstOrFail();
        $this->assertSame([['text' => 'Misi A']], $about->missions);
        $this->assertCount(1, $about->advantages);
    }

    public function test_keunggulan_tanpa_judul_ditolak(): void
    {
        $this->login();

        $this->put('/admin/about', $this->payload([
            'advantages' => [['icon' => 'bolt', 'title' => '', 'description' => 'Ada deskripsi']],
        ]))->assertSessionHasErrors('advantages.0.title');
    }

    public function test_ikon_yang_tidak_terdaftar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/about', $this->payload([
            'advantages' => [['icon' => 'tidak-ada', 'title' => 'Cepat', 'description' => 'Layanan yang cepat.']],
        ]))->assertSessionHasErrors('advantages.0.icon');
    }

    public function test_mengganti_foto_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('about/lama.jpg', 'isi');
        $this->makeAbout(['image' => 'about/lama.jpg']);

        $this->put('/admin/about', $this->payload(['image' => $this->photo('baru.jpg')]))
            ->assertRedirect(route('admin.about.edit'));

        $about = AboutPage::firstOrFail();
        Storage::disk('public')->assertMissing('about/lama.jpg');
        Storage::disk('public')->assertExists($about->image);
    }

    public function test_update_tanpa_foto_baru_tidak_mengubah_foto(): void
    {
        $this->login();
        $this->makeAbout(['image' => 'https://example.com/a.jpg', 'advantages_image' => 'https://example.com/b.jpg']);

        $this->put('/admin/about', $this->payload())->assertRedirect(route('admin.about.edit'));

        $about = AboutPage::firstOrFail();
        $this->assertSame('https://example.com/a.jpg', $about->image);
        $this->assertSame('https://example.com/b.jpg', $about->advantages_image);
    }

    public function test_foto_bisa_dihapus_lewat_checkbox(): void
    {
        $this->login();
        Storage::disk('public')->put('about/profil.jpg', 'isi');
        $this->makeAbout(['image' => 'about/profil.jpg', 'advantages_image' => 'https://example.com/b.jpg']);

        $this->put('/admin/about', $this->payload(['remove_image' => '1', 'remove_advantages_image' => '1']))
            ->assertRedirect(route('admin.about.edit'));

        $about = AboutPage::firstOrFail();
        $this->assertNull($about->image);
        $this->assertNull($about->advantages_image);
        Storage::disk('public')->assertMissing('about/profil.jpg');
    }

    public function test_file_selain_gambar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/about', $this->payload([
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('image');
    }
}
