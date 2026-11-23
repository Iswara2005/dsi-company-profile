<?php

namespace Tests\Feature;

use App\Models\Gallery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Gallery::create(['title' => 'Foto Kedua', 'image' => 'https://example.com/b.jpg', 'sort_order' => 2]);
        Gallery::create(['title' => 'Foto Pertama', 'image' => 'https://example.com/a.jpg', 'sort_order' => 1]);
    }

    public function test_halaman_galeri_menampilkan_semua_foto(): void
    {
        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Foto Pertama')
            ->assertSee('Foto Kedua');
    }

    public function test_foto_tampil_sesuai_urutan_yang_diatur(): void
    {
        $this->get('/galeri')
            ->assertOk()
            ->assertSeeInOrder(['Foto Pertama', 'Foto Kedua']);
    }

    public function test_menu_memuat_galeri_dan_halaman_kontak_tetap_terbuka(): void
    {
        $this->get('/')->assertOk()->assertSee(route('gallery'));
        $this->get('/kontak')->assertOk();
    }
}
