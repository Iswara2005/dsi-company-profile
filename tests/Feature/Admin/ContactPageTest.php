<?php

namespace Tests\Feature\Admin;

use App\Models\ContactPage;
use App\Models\User;
use Database\Seeders\ContactPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContactPageTest extends TestCase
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
            'hero_title' => 'Judul Kontak Baru',
            'hero_description' => 'Deskripsi kontak baru.',
            'address' => 'Jalan Baru No. 1, Denpasar',
            'maps_url' => 'https://maps.app.goo.gl/abc123',
            'maps_embed_url' => 'https://www.google.com/maps/embed?pb=abc123',
            'phone' => '0812-3456-7890',
            'whatsapp_number' => '6281234567890',
            'email' => 'baru@example.com',
            ...$overrides,
        ];
    }

    private function makeContact(array $attributes = []): ContactPage
    {
        return ContactPage::create([
            'hero_title' => 'Judul lama',
            'hero_description' => 'Deskripsi lama.',
            'address' => 'Alamat lama',
            'maps_url' => 'https://maps.app.goo.gl/lama',
            'maps_embed_url' => 'https://www.google.com/maps/embed?pb=lama',
            'phone' => '0851-0042-9026',
            'whatsapp_number' => '6285100429026',
            'email' => 'lama@example.com',
            ...$attributes,
        ]);
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/contact')->assertRedirect(route('login'));
        $this->put('/admin/contact', $this->payload())->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_form_walau_tabel_masih_kosong(): void
    {
        $this->login();

        // Tabel kosong: form terisi dari isi awal di config/company.php
        $this->get('/admin/contact')
            ->assertOk()
            ->assertSee('Informasi Kontak')
            ->assertSee(config('company.phone'));
    }

    public function test_simpan_pertama_membuat_satu_data_dan_halaman_publik_ikut_berubah(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload())
            ->assertRedirect(route('admin.contact.edit'));

        $this->assertDatabaseCount('contact_pages', 1);

        // Judul tanpa penanda [[ ]]: kata terakhirnya dibungkus <span> merah oleh TitleHelper,
        // jadi yang dicek hanya bagian awalnya
        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Judul Kontak')
            ->assertSee('Deskripsi kontak baru.')
            ->assertSee('Jalan Baru No. 1, Denpasar')
            ->assertSee('0812-3456-7890')
            ->assertSee('tel:+6281234567890', false)
            ->assertSee('baru@example.com')
            ->assertSee('6281234567890')
            ->assertSee('https://www.google.com/maps/embed?pb=abc123');
    }

    public function test_footer_dan_ajakan_menghubungi_di_halaman_lain_ikut_berubah(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload())->assertRedirect(route('admin.contact.edit'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Jalan Baru No. 1, Denpasar')
            ->assertSee('0812-3456-7890')
            ->assertSee('baru@example.com');
    }

    public function test_halaman_kontak_tetap_tampil_dari_isi_awal_saat_tabel_kosong(): void
    {
        $this->get('/kontak')
            ->assertOk()
            ->assertSee(config('company.phone'))
            ->assertSee(config('company.email'));
    }

    public function test_simpan_berikutnya_memperbarui_data_yang_sama(): void
    {
        $this->login();
        $this->seed(ContactPageSeeder::class);

        $this->put('/admin/contact', $this->payload())->assertRedirect(route('admin.contact.edit'));

        $this->assertDatabaseCount('contact_pages', 1);
        $this->assertSame('Jalan Baru No. 1, Denpasar', ContactPage::firstOrFail()->address);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => ContactPage::class,
            'action' => 'updated',
        ]);
    }

    public function test_seeder_tidak_menimpa_isi_yang_sudah_diubah(): void
    {
        $this->makeContact(['address' => 'Alamat dari CMS']);

        $this->seed(ContactPageSeeder::class);

        $this->assertDatabaseCount('contact_pages', 1);
        $this->assertSame('Alamat dari CMS', ContactPage::firstOrFail()->address);
    }

    public function test_kolom_wajib_harus_diisi(): void
    {
        $this->login();

        $this->put('/admin/contact', [])
            ->assertSessionHasErrors([
                'hero_title', 'hero_description', 'address',
                'maps_url', 'maps_embed_url', 'phone', 'whatsapp_number',
            ]);

        $this->assertDatabaseCount('contact_pages', 0);
    }

    public function test_email_boleh_dikosongkan_dan_barisnya_disembunyikan(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload(['email' => '']))
            ->assertRedirect(route('admin.contact.edit'));

        $this->assertNull(ContactPage::firstOrFail()->email);
        $this->get('/kontak')->assertOk()->assertDontSee('mailto:', false);
    }

    public function test_format_email_yang_salah_ditolak(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload(['email' => 'bukan-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_nomor_whatsapp_dirapikan_menjadi_angka_saja(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload(['whatsapp_number' => '+62 851-0042 9026']))
            ->assertRedirect(route('admin.contact.edit'));

        $this->assertSame('6285100429026', ContactPage::firstOrFail()->whatsapp_number);
    }

    public function test_nomor_whatsapp_tanpa_angka_ditolak(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload(['whatsapp_number' => 'abc']))
            ->assertSessionHasErrors('whatsapp_number');
    }

    public function test_nomor_telepon_dengan_huruf_ditolak(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload(['phone' => '0812-abcd']))
            ->assertSessionHasErrors('phone');
    }

    public function test_link_peta_harus_https(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload([
            'maps_url' => 'http://maps.app.goo.gl/abc123',
            'maps_embed_url' => 'javascript:alert(1)',
        ]))->assertSessionHasErrors(['maps_url', 'maps_embed_url']);
    }

    public function test_link_telepon_dibuat_otomatis_dari_nomor_tampilan(): void
    {
        $this->assertSame('+6285100429026', $this->makeContact()->phone_link);
        $this->assertSame('+6281234567890', (new ContactPage(['phone' => '+62 812-3456-7890']))->phone_link);
    }

    public function test_mengganti_foto_hero_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('contact/lama.jpg', 'isi');
        $this->makeContact(['hero_image' => 'contact/lama.jpg']);

        $this->put('/admin/contact', $this->payload(['hero_image' => $this->photo('baru.jpg')]))
            ->assertRedirect(route('admin.contact.edit'));

        $contact = ContactPage::firstOrFail();
        Storage::disk('public')->assertMissing('contact/lama.jpg');
        Storage::disk('public')->assertExists($contact->hero_image);
    }

    public function test_update_tanpa_foto_baru_tidak_mengubah_foto(): void
    {
        $this->login();
        $this->makeContact(['hero_image' => 'https://example.com/a.jpg']);

        $this->put('/admin/contact', $this->payload())->assertRedirect(route('admin.contact.edit'));

        $this->assertSame('https://example.com/a.jpg', ContactPage::firstOrFail()->hero_image);
    }

    public function test_foto_hero_bisa_dihapus_lewat_checkbox(): void
    {
        $this->login();
        Storage::disk('public')->put('contact/hero.jpg', 'isi');
        $this->makeContact(['hero_image' => 'contact/hero.jpg']);

        $this->put('/admin/contact', $this->payload(['remove_hero_image' => '1']))
            ->assertRedirect(route('admin.contact.edit'));

        $this->assertNull(ContactPage::firstOrFail()->hero_image);
        Storage::disk('public')->assertMissing('contact/hero.jpg');
    }

    public function test_file_selain_gambar_ditolak(): void
    {
        $this->login();

        $this->put('/admin/contact', $this->payload([
            'hero_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('hero_image');
    }
}
