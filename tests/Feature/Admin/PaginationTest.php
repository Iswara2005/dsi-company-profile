<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    // 65 foto = 65 catatan aktivitas; dashboard menampilkan 8 per halaman, jadi ada 9 halaman
    private function makeManyLogs(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 65) as $i) {
            Gallery::create(['title' => "Foto $i", 'image' => 'https://example.com/a.jpg']);
        }
    }

    public function test_halaman_pertama_hanya_menampilkan_nomor_1_sampai_5(): void
    {
        $this->makeManyLogs();

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('?page=5', false)
            ->assertDontSee('?page=6', false)
            ->assertDontSee('?page=9', false);
    }

    public function test_halaman_tengah_menampilkan_lima_nomor_di_sekitarnya(): void
    {
        $this->makeManyLogs();

        // Di halaman 5: yang tampil 3 4 [5] 6 7
        $this->get('/admin/dashboard?page=5')
            ->assertOk()
            ->assertSee('?page=3', false)
            ->assertSee('?page=7', false)
            ->assertDontSee('?page=2', false)
            ->assertDontSee('?page=8', false);
    }

    public function test_halaman_terakhir_menampilkan_lima_nomor_terakhir(): void
    {
        $this->makeManyLogs();

        // Di halaman 9: yang tampil 5 6 7 8 [9]
        $this->get('/admin/dashboard?page=9')
            ->assertOk()
            ->assertSee('?page=5', false)
            ->assertDontSee('?page=4', false);
    }
}