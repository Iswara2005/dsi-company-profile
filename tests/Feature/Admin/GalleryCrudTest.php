<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryCrudTest extends TestCase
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

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/galleries')->assertRedirect(route('login'));
        $this->put('/admin/galleries/reorder', ['ids' => [1]])->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_daftar_foto(): void
    {
        $this->login();
        Gallery::create(['title' => 'Gedung Utama', 'image' => 'https://example.com/a.jpg']);

        $this->get('/admin/galleries')->assertOk()->assertSee('Gedung Utama');
    }

    public function test_admin_dapat_menambah_foto_dan_masuk_paling_akhir(): void
    {
        $this->login();
        Gallery::create(['title' => 'Pertama', 'image' => 'https://example.com/a.jpg', 'sort_order' => 1]);

        $this->post('/admin/galleries', [
            'title' => 'Ruang Meeting',
            'image' => $this->photo(),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Ruang Meeting')->firstOrFail();
        $this->assertSame(2, $gallery->sort_order);
        Storage::disk('public')->assertExists($gallery->image);
    }

    public function test_tambah_foto_wajib_mengisi_semua_kolom(): void
    {
        $this->login();

        $this->post('/admin/galleries', [])
            ->assertSessionHasErrors(['title', 'image']);

        $this->assertDatabaseCount('galleries', 0);
    }

    public function test_mengganti_foto_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('galleries/lama.jpg', 'isi');
        $gallery = Gallery::create(['title' => 'Lama', 'image' => 'galleries/lama.jpg']);

        $this->put("/admin/galleries/{$gallery->id}", [
            'title' => 'Baru',
            'image' => $this->photo('baru.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();
        $this->assertSame('Baru', $gallery->title);
        Storage::disk('public')->assertMissing('galleries/lama.jpg');
        Storage::disk('public')->assertExists($gallery->image);
    }

    public function test_update_tanpa_foto_baru_tidak_mengubah_foto(): void
    {
        $this->login();
        $gallery = Gallery::create(['title' => 'Lama', 'image' => 'https://example.com/a.jpg']);

        $this->put("/admin/galleries/{$gallery->id}", ['title' => 'Judul Baru'])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();
        $this->assertSame('Judul Baru', $gallery->title);
        $this->assertSame('https://example.com/a.jpg', $gallery->image);
    }

    public function test_admin_dapat_menghapus_foto_beserta_filenya(): void
    {
        $this->login();
        Storage::disk('public')->put('galleries/hapus.jpg', 'isi');
        $gallery = Gallery::create(['title' => 'Hapus', 'image' => 'galleries/hapus.jpg']);

        $this->delete("/admin/galleries/{$gallery->id}")->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseCount('galleries', 0);
        Storage::disk('public')->assertMissing('galleries/hapus.jpg');
    }

    public function test_admin_dapat_menyimpan_urutan_baru(): void
    {
        $this->login();
        $a = Gallery::create(['title' => 'A', 'image' => 'https://example.com/a.jpg', 'sort_order' => 1]);
        $b = Gallery::create(['title' => 'B', 'image' => 'https://example.com/b.jpg', 'sort_order' => 2]);
        $c = Gallery::create(['title' => 'C', 'image' => 'https://example.com/c.jpg', 'sort_order' => 3]);

        $this->put('/admin/galleries/reorder', ['ids' => [$c->id, $a->id, $b->id]])
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertSame(1, $c->fresh()->sort_order);
        $this->assertSame(2, $a->fresh()->sort_order);
        $this->assertSame(3, $b->fresh()->sort_order);
    }

    public function test_urutan_sebagian_foto_tidak_mengganggu_foto_lain(): void
    {
        $this->login();
        $a = Gallery::create(['title' => 'A', 'image' => 'https://example.com/a.jpg', 'sort_order' => 1]);
        $b = Gallery::create(['title' => 'B', 'image' => 'https://example.com/b.jpg', 'sort_order' => 2]);
        $c = Gallery::create(['title' => 'C', 'image' => 'https://example.com/c.jpg', 'sort_order' => 3]);

        // Hanya A dan C yang dikirim, ditukar posisinya; B tetap di nomor 2
        $this->put('/admin/galleries/reorder', ['ids' => [$c->id, $a->id]]);

        $this->assertSame(1, $c->fresh()->sort_order);
        $this->assertSame(2, $b->fresh()->sort_order);
        $this->assertSame(3, $a->fresh()->sort_order);
    }

    public function test_urutan_tidak_valid_ditolak(): void
    {
        $this->login();

        $this->put('/admin/galleries/reorder', ['ids' => [999]])
            ->assertSessionHasErrors('ids.0');

        $this->put('/admin/galleries/reorder', [])
            ->assertSessionHasErrors('ids');
    }
}
