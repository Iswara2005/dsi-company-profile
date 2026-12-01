<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\BusinessActivity;
use App\Models\BusinessGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessGroupCrudTest extends TestCase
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

    private function icon(string $name = 'ikon.png'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 20, 'image/png');
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'title' => 'Kelompok Uji',
            'summary' => 'Ringkasan kelompok uji.',
            'icon' => 'bolt',
        ], $override);
    }

    private function makeGroup(array $override = []): BusinessGroup
    {
        return BusinessGroup::create(array_merge([
            'slug' => 'kelompok-contoh',
            'title' => 'Kelompok Contoh',
            'summary' => 'Ringkasan.',
            'icon' => 'squares',
            'image' => 'https://example.com/a.jpg',
            'sort_order' => 1,
        ], $override));
    }

    private function makeActivity(string $groupSlug): BusinessActivity
    {
        return BusinessActivity::create([
            'group_slug' => $groupSlug,
            'slug' => 'layanan-contoh',
            'title' => 'Layanan Contoh',
            'short' => 'Ringkasan.',
            'description' => 'Deskripsi.',
            'sort_order' => 1,
        ]);
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/business-groups')->assertRedirect(route('login'));
        $this->put('/admin/business-groups/reorder', ['ids' => [1]])->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_daftar_kelompok(): void
    {
        $this->login();
        $group = $this->makeGroup();
        $this->makeActivity($group->slug);

        $this->get('/admin/business-groups')
            ->assertOk()
            ->assertSee('Kelompok Contoh')
            ->assertSee('1 layanan');
    }

    public function test_admin_dapat_menambah_kelompok_dengan_ikon_bawaan(): void
    {
        $this->login();
        $this->makeGroup(['sort_order' => 3]);

        $this->post('/admin/business-groups', $this->payload(['image' => $this->photo()]))
            ->assertRedirect(route('admin.business-groups.index'));

        $group = BusinessGroup::where('title', 'Kelompok Uji')->firstOrFail();

        $this->assertSame('kelompok-uji', $group->slug);
        $this->assertSame('bolt', $group->icon);
        $this->assertSame(4, $group->sort_order);
        $this->assertNull($group->icon_image);
        Storage::disk('public')->assertExists($group->image);
    }

    public function test_admin_dapat_mengunggah_ikon_sendiri(): void
    {
        $this->login();

        $this->post('/admin/business-groups', $this->payload([
            'image' => $this->photo(),
            'icon_image' => $this->icon(),
        ]));

        $group = BusinessGroup::firstOrFail();
        Storage::disk('public')->assertExists($group->icon_image);
    }

    public function test_ikon_unggahan_hanya_boleh_png_atau_webp(): void
    {
        $this->login();

        $this->post('/admin/business-groups', $this->payload([
            'image' => $this->photo(),
            'icon_image' => UploadedFile::fake()->create('ikon.jpg', 20, 'image/jpeg'),
        ]))->assertSessionHasErrors('icon_image');

        $this->assertSame(0, BusinessGroup::count());
    }

    public function test_tambah_kelompok_wajib_mengisi_kolom_utama(): void
    {
        $this->login();

        $this->post('/admin/business-groups', [])
            ->assertSessionHasErrors(['title', 'summary', 'icon', 'image']);

        $this->post('/admin/business-groups', $this->payload(['icon' => 'tidak-ada', 'image' => $this->photo()]))
            ->assertSessionHasErrors('icon');

        $this->assertSame(0, BusinessGroup::count());
    }

    public function test_nama_yang_sama_menghasilkan_slug_yang_berbeda(): void
    {
        $this->login();

        $this->post('/admin/business-groups', $this->payload(['image' => $this->photo()]));
        $this->post('/admin/business-groups', $this->payload(['image' => $this->photo()]));

        $this->assertSame(
            ['kelompok-uji', 'kelompok-uji-2'],
            BusinessGroup::orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_update_tidak_mengubah_alamat_dan_foto(): void
    {
        $this->login();
        $group = $this->makeGroup();

        $this->put(route('admin.business-groups.update', $group), $this->payload(['title' => 'Nama Baru']))
            ->assertRedirect(route('admin.business-groups.index'));

        $group->refresh();
        $this->assertSame('Nama Baru', $group->title);
        $this->assertSame('kelompok-contoh', $group->slug);
        $this->assertSame('https://example.com/a.jpg', $group->image);
    }

    public function test_mengganti_foto_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('business-groups/lama.jpg', 'x');
        $group = $this->makeGroup(['image' => 'business-groups/lama.jpg']);

        $this->put(route('admin.business-groups.update', $group), $this->payload(['image' => $this->photo('baru.jpg')]));

        Storage::disk('public')->assertMissing('business-groups/lama.jpg');
        Storage::disk('public')->assertExists($group->fresh()->image);
    }

    public function test_mengganti_ikon_unggahan_menghapus_file_lama(): void
    {
        $this->login();
        Storage::disk('public')->put('business-groups/icons/lama.png', 'x');
        $group = $this->makeGroup(['icon_image' => 'business-groups/icons/lama.png']);

        $this->put(route('admin.business-groups.update', $group), $this->payload(['icon_image' => $this->icon('baru.png')]));

        Storage::disk('public')->assertMissing('business-groups/icons/lama.png');
        Storage::disk('public')->assertExists($group->fresh()->icon_image);
    }

    public function test_ikon_unggahan_bisa_dihapus_agar_memakai_ikon_bawaan(): void
    {
        $this->login();
        Storage::disk('public')->put('business-groups/icons/lama.png', 'x');
        $group = $this->makeGroup(['icon_image' => 'business-groups/icons/lama.png']);

        $this->put(route('admin.business-groups.update', $group), $this->payload(['remove_icon_image' => '1']));

        $this->assertNull($group->fresh()->icon_image);
        Storage::disk('public')->assertMissing('business-groups/icons/lama.png');
    }

    public function test_kelompok_tanpa_layanan_dapat_dihapus_beserta_filenya(): void
    {
        $this->login();
        Storage::disk('public')->put('business-groups/lama.jpg', 'x');
        Storage::disk('public')->put('business-groups/icons/lama.png', 'x');
        $group = $this->makeGroup(['image' => 'business-groups/lama.jpg', 'icon_image' => 'business-groups/icons/lama.png']);

        $this->delete(route('admin.business-groups.destroy', $group))
            ->assertRedirect(route('admin.business-groups.index'));

        $this->assertModelMissing($group);
        Storage::disk('public')->assertMissing('business-groups/lama.jpg');
        Storage::disk('public')->assertMissing('business-groups/icons/lama.png');
    }

    public function test_menghapus_kelompok_ikut_menghapus_layanan_di_dalamnya_beserta_filenya(): void
    {
        $this->login();
        Storage::disk('public')->put('business-activities/lama.jpg', 'x');
        $group = $this->makeGroup();
        $activity = $this->makeActivity($group->slug);
        $activity->update(['image' => 'business-activities/lama.jpg']);

        $this->delete(route('admin.business-groups.destroy', $group))
            ->assertRedirect(route('admin.business-groups.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($group);
        $this->assertModelMissing($activity);
        Storage::disk('public')->assertMissing('business-activities/lama.jpg');
    }

    public function test_menghapus_kelompok_tidak_menghapus_layanan_kelompok_lain(): void
    {
        $this->login();
        $group = $this->makeGroup();
        $this->makeActivity($group->slug);

        $other = $this->makeGroup(['slug' => 'kelompok-lain', 'title' => 'Kelompok Lain', 'sort_order' => 2]);
        $otherActivity = BusinessActivity::create([
            'group_slug' => $other->slug,
            'slug' => 'layanan-lain',
            'title' => 'Layanan Lain',
            'short' => 'Ringkasan.',
            'description' => 'Deskripsi.',
            'sort_order' => 2,
        ]);

        $this->delete(route('admin.business-groups.destroy', $group))
            ->assertRedirect(route('admin.business-groups.index'));

        $this->assertModelExists($other);
        $this->assertModelExists($otherActivity);
    }

    public function test_admin_dapat_menyimpan_urutan_baru(): void
    {
        $this->login();
        $a = $this->makeGroup(['slug' => 'a', 'title' => 'A', 'sort_order' => 1]);
        $b = $this->makeGroup(['slug' => 'b', 'title' => 'B', 'sort_order' => 2]);
        $c = $this->makeGroup(['slug' => 'c', 'title' => 'C', 'sort_order' => 3]);

        $this->put('/admin/business-groups/reorder', ['ids' => [$c->id, $a->id, $b->id]])
            ->assertRedirect(route('admin.business-groups.index'));

        $this->assertSame(
            [$c->id, $a->id, $b->id],
            BusinessGroup::ordered()->pluck('id')->all(),
        );
    }

    public function test_urutan_tidak_valid_ditolak(): void
    {
        $this->login();

        $this->put('/admin/business-groups/reorder', ['ids' => [999]])
            ->assertSessionHasErrors('ids.0');
    }

    public function test_kelompok_baru_langsung_tampil_di_halaman_publik(): void
    {
        $this->makeGroup([
            'title' => 'Kelompok Baru Publik',
            'icon_image' => 'business-groups/icons/ikon.png',
        ]);

        foreach (['/', '/bidang-usaha', '/kontak'] as $url) {
            $this->get($url)->assertOk()->assertSee('Kelompok Baru Publik');
        }

        // Ikon unggahan dipakai sebagai bentuk (mask), bukan ikon bawaan
        $this->get('/bidang-usaha')->assertSee('storage/business-groups/icons/ikon.png');
    }

    public function test_semua_ikon_bawaan_tersedia_di_ui_icon(): void
    {
        $iconFile = file_get_contents(resource_path('views/components/ui/icon.blade.php'));

        foreach (array_keys(config('admin.group_icons')) as $icon) {
            $this->assertStringContainsString("'{$icon}' =>", $iconFile, "Ikon '{$icon}' belum ada di ui/icon.blade.php.");
        }
    }

    public function test_penambahan_kelompok_tercatat_sebagai_aktivitas(): void
    {
        $this->login();

        $this->post('/admin/business-groups', $this->payload(['image' => $this->photo()]));

        $log = ActivityLog::firstOrFail();
        $this->assertSame(BusinessGroup::class, $log->subject_type);
        $this->assertSame('kelompok usaha', $log->subject_label);
    }
}