<?php

namespace Tests\Feature\Admin;

use App\Enums\ActivityAction;
use App\Models\ActivityLog;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_login_berhasil_tercatat_di_riwayat(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => ActivityAction::Login->value,
            'subject_type' => User::class,
        ]);
    }

    public function test_login_gagal_tidak_tercatat(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah']);

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_logout_tercatat_di_riwayat(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => ActivityAction::Logout->value,
        ]);
    }

    public function test_perubahan_konten_tercatat_beserta_namanya(): void
    {
        $this->actingAs(User::factory()->create());

        Gallery::create(['title' => 'Foto Kantor', 'image' => 'https://example.com/a.jpg']);

        $this->assertDatabaseHas('activity_logs', [
            'action' => ActivityAction::Created->value,
            'subject_name' => 'Foto Kantor',
        ]);
    }

    public function test_perubahan_menyimpan_isi_sebelum_dan_sesudah(): void
    {
        $this->actingAs(User::factory()->create());
        $gallery = Gallery::create(['title' => 'Judul Lama', 'image' => 'https://example.com/a.jpg']);

        $gallery->update(['title' => 'Judul Baru']);

        $log = ActivityLog::where('action', ActivityAction::Updated->value)->firstOrFail();
        $this->assertSame(['title' => 'Judul Baru'], $log->changes);
        $this->assertSame(['title' => 'Judul Lama'], $log->old_values);
    }

    public function test_simpan_tanpa_perubahan_nyata_tidak_dicatat(): void
    {
        $this->actingAs(User::factory()->create());
        $gallery = Gallery::create(['title' => 'Foto Kantor', 'image' => 'https://example.com/a.jpg']);

        $gallery->touch();

        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_dashboard_menampilkan_judul_filter_dan_jumlah(): void
    {
        $user = User::factory()->create(['name' => 'Budi Admin']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $gallery = Gallery::create(['title' => 'Judul Lama', 'image' => 'https://example.com/a.jpg']);
        $gallery->update(['title' => 'Judul Baru']);

        // Filter berupa dropdown: angka jumlah ada di badge terpisah, jadi dicek lewat data yang dikirim ke view.
        // 3 aktivitas = login + tambah foto + ubah foto, dan 1 di antaranya berjenis "mengubah".
        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Riwayat Aktivitas')
            ->assertSee('Semua aktivitas')
            ->assertSee('Mengubah')
            ->assertSee('Keterangan')
            ->assertViewHas('counts', fn (array $counts) => $counts['all'] === 3 && $counts['updated'] === 1);
    }

    public function test_dashboard_menampilkan_baris_login(): void
    {
        $user = User::factory()->create(['name' => 'Budi Admin']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Budi Admin')
            ->assertSee('Masuk ke panel admin');
    }

    public function test_dashboard_menampilkan_baris_perubahan_konten(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $gallery = Gallery::create(['title' => 'Judul Lama', 'image' => 'https://example.com/a.jpg']);
        $gallery->update(['title' => 'Judul Baru']);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('logs', fn ($logs) => $logs->count() === 2)
            ->assertSee('Mengubah foto galeri')
            ->assertSee('Judul Baru');
    }

    public function test_dashboard_menampilkan_isi_perubahan(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $gallery = Gallery::create(['title' => 'Judul Lama', 'image' => 'https://example.com/a.jpg']);
        $gallery->update(['title' => 'Judul Baru']);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Bagian yang diubah: Judul')
            ->assertSee('Lihat isi perubahan')
            ->assertSee('Sebelum:')
            ->assertSee('Sesudah:');
    }

    public function test_riwayat_dapat_difilter_berdasarkan_jenis_aktivitas(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        Gallery::create(['title' => 'Foto Kantor', 'image' => 'https://example.com/a.jpg']);

        $this->get('/admin/dashboard?action=login')
            ->assertOk()
            ->assertSee('Masuk ke panel admin')
            ->assertDontSee('Foto Kantor');
    }

    public function test_filter_jenis_aktivitas_yang_tidak_valid_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/admin/dashboard')
            ->get('/admin/dashboard?action=ngawur')
            ->assertSessionHasErrors('action');
    }

    public function test_halaman_riwayat_aktivitas_lama_sudah_tidak_ada(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/activity-logs')
            ->assertNotFound();
    }
}