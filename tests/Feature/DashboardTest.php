<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_dashboard(): void
    {
        $user = User::factory()->create(['name' => 'Budi Admin']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Selamat datang kembali')
            ->assertSee('Budi Admin')
            ->assertSee('Belum ada aktivitas');
    }

    public function test_dashboard_menampilkan_statistik_dari_data_website(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Kelompok Usaha')
            ->assertSee('Foto Galeri');
    }

    public function test_dashboard_tidak_lagi_menampilkan_kartu_informasi_perusahaan(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertDontSee('Informasi Perusahaan')
            ->assertDontSee('Halaman Website');
    }
}
