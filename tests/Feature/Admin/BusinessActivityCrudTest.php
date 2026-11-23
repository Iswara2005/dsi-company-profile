<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\BusinessActivity;
use App\Models\User;
use Database\Seeders\BusinessGroupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessActivityCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Kelompok dibutuhkan karena layanan wajib memilih kelompok yang ada di database
        $this->seed(BusinessGroupSeeder::class);
    }

    private function login(): void
    {
        $this->actingAs(User::factory()->create());
    }

    private function photo(string $name = 'foto.jpg'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 100, 'image/jpeg');
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'group_slug' => 'konsultasi-iot',
            'title' => 'Layanan Baru',
            'short' => 'Ringkasan layanan baru.',
            'description' => "Paragraf pertama.\n\nParagraf kedua.",
        ], $override);
    }

    private function makeActivity(array $override = []): BusinessActivity
    {
        return BusinessActivity::create(array_merge([
            'group_slug' => 'konsultasi-iot',
            'slug' => 'layanan-contoh',
            'title' => 'Layanan Contoh',
            'short' => 'Ringkasan.',
            'description' => 'Deskripsi.',
            'sort_order' => 1,
        ], $override));
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/business-activities')->assertRedirect(route('login'));
        $this->put('/admin/business-activities/reorder', ['ids' => [1]])->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_daftar_layanan(): void
    {
        $this->login();
        $this->makeActivity();

        $this->get('/admin/business-activities')
            ->assertOk()
            ->assertSee('Layanan Contoh')
            ->assertSee('Konsultasi IoT');
    }

    public function test_admin_dapat_menambah_layanan_beserta_cakupan(): void
    {
        $this->login();
        $this->makeActivity(['sort_order' => 3]);

        $this->post('/admin/business-activities', $this->payload([
            'show_steps' => '1',
            'scope' => [
                ['title' => 'Komputer', 'description' => 'Perangkat kerja.', 'items' => "Desktop\n\n Laptop \n"],
                ['title' => '', 'description' => '', 'items' => ''],
            ],
        ]))->assertRedirect(route('admin.business-activities.index'));

        $activity = BusinessActivity::where('title', 'Layanan Baru')->firstOrFail();

        $this->assertSame('layanan-baru', $activity->slug);
        $this->assertSame(4, $activity->sort_order);
        $this->assertTrue($activity->show_steps);
        $this->assertNull($activity->image);
        $this->assertCount(1, $activity->scope);
        $this->assertSame(['Desktop', 'Laptop'], $activity->scope[0]['items']);
    }

    public function test_judul_yang_sama_menghasilkan_slug_yang_berbeda(): void
    {
        $this->login();

        $this->post('/admin/business-activities', $this->payload());
        $this->post('/admin/business-activities', $this->payload());

        $this->assertSame(
            ['layanan-baru', 'layanan-baru-2'],
            BusinessActivity::orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_tambah_layanan_wajib_mengisi_kolom_utama(): void
    {
        $this->login();

        $this->post('/admin/business-activities', [])
            ->assertSessionHasErrors(['group_slug', 'title', 'short', 'description']);

        $this->post('/admin/business-activities', $this->payload(['group_slug' => 'tidak-ada']))
            ->assertSessionHasErrors('group_slug');

        $this->post('/admin/business-activities', $this->payload([
            'scope' => [['title' => '', 'description' => 'Tanpa judul', 'items' => '']],
        ]))->assertSessionHasErrors('scope.0.title');

        $this->assertSame(0, BusinessActivity::count());
    }

    public function test_admin_dapat_mengunggah_foto_layanan(): void
    {
        $this->login();

        $this->post('/admin/business-activities', $this->payload(['image' => $this->photo()]));

        $activity = BusinessActivity::firstOrFail();
        Storage::disk('public')->assertExists($activity->image);
    }

    public function test_update_tidak_mengubah_alamat_halaman(): void
    {
        $this->login();
        $activity = $this->makeActivity();

        $this->put(route('admin.business-activities.update', $activity), $this->payload(['title' => 'Judul Baru']))
            ->assertRedirect(route('admin.business-activities.index'));

        $activity->refresh();
        $this->assertSame('Judul Baru', $activity->title);
        $this->assertSame('layanan-contoh', $activity->slug);
    }

    public function test_mengganti_foto_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('business-activities/lama.jpg', 'x');
        $activity = $this->makeActivity(['image' => 'business-activities/lama.jpg']);

        $this->put(route('admin.business-activities.update', $activity), $this->payload(['image' => $this->photo('baru.jpg')]));

        Storage::disk('public')->assertMissing('business-activities/lama.jpg');
        Storage::disk('public')->assertExists($activity->fresh()->image);
    }

    public function test_update_tanpa_foto_baru_tidak_mengubah_foto(): void
    {
        $this->login();
        $activity = $this->makeActivity(['image' => 'https://example.com/a.jpg']);

        $this->put(route('admin.business-activities.update', $activity), $this->payload());

        $this->assertSame('https://example.com/a.jpg', $activity->fresh()->image);
    }

    public function test_foto_bisa_dihapus_agar_memakai_foto_kelompok(): void
    {
        $this->login();
        Storage::disk('public')->put('business-activities/lama.jpg', 'x');
        $activity = $this->makeActivity(['image' => 'business-activities/lama.jpg']);

        $this->put(route('admin.business-activities.update', $activity), $this->payload(['remove_image' => '1']));

        $this->assertNull($activity->fresh()->image);
        Storage::disk('public')->assertMissing('business-activities/lama.jpg');
    }

    public function test_admin_dapat_menghapus_layanan_beserta_filenya(): void
    {
        $this->login();
        Storage::disk('public')->put('business-activities/lama.jpg', 'x');
        $activity = $this->makeActivity(['image' => 'business-activities/lama.jpg']);

        $this->delete(route('admin.business-activities.destroy', $activity))
            ->assertRedirect(route('admin.business-activities.index'));

        $this->assertModelMissing($activity);
        Storage::disk('public')->assertMissing('business-activities/lama.jpg');
    }

    public function test_admin_dapat_menyimpan_urutan_baru(): void
    {
        $this->login();
        $a = $this->makeActivity(['slug' => 'a', 'title' => 'A', 'sort_order' => 1]);
        $b = $this->makeActivity(['slug' => 'b', 'title' => 'B', 'sort_order' => 2]);
        $c = $this->makeActivity(['slug' => 'c', 'title' => 'C', 'sort_order' => 3]);

        $this->put('/admin/business-activities/reorder', ['ids' => [$c->id, $a->id, $b->id]])
            ->assertRedirect(route('admin.business-activities.index'));

        $this->assertSame(
            [$c->id, $a->id, $b->id],
            BusinessActivity::ordered()->pluck('id')->all(),
        );
    }

    public function test_urutan_tidak_valid_ditolak(): void
    {
        $this->login();

        $this->put('/admin/business-activities/reorder', ['ids' => [999]])
            ->assertSessionHasErrors('ids.0');
    }

    public function test_penambahan_layanan_tercatat_sebagai_aktivitas(): void
    {
        $this->login();

        $this->post('/admin/business-activities', $this->payload());

        $log = ActivityLog::firstOrFail();
        $this->assertSame(BusinessActivity::class, $log->subject_type);
        $this->assertSame('layanan', $log->subject_label);
    }
}
