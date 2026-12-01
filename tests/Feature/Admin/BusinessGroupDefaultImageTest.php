<?php

namespace Tests\Feature\Admin;

use App\Models\BusinessGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessGroupDefaultImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    // Kelompok awal (slug sama dengan config/company.php) = punya foto bawaan
    private function makeGroup(array $attributes = []): BusinessGroup
    {
        return BusinessGroup::create([
            'slug' => config('company.business_groups.0.slug'),
            'title' => 'Komputer & Piranti Lunak',
            'summary' => 'Ringkasan kelompok.',
            'icon' => 'computer',
            'image' => 'business-groups/lama.jpg',
            'sort_order' => 1,
            ...$attributes,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return [
            'title' => 'Komputer & Piranti Lunak',
            'summary' => 'Ringkasan kelompok.',
            'icon' => 'computer',
            ...$overrides,
        ];
    }

    public function test_foto_bisa_dikembalikan_ke_foto_bawaan(): void
    {
        Storage::disk('public')->put('business-groups/lama.jpg', 'isi');
        $group = $this->makeGroup();

        $this->put(route('admin.business-groups.update', $group), $this->payload(['reset_image' => '1']))
            ->assertRedirect(route('admin.business-groups.index'));

        $this->assertSame(config('company.business_groups.0.image'), $group->fresh()->image);
        Storage::disk('public')->assertMissing('business-groups/lama.jpg');
    }

    public function test_kelompok_buatan_admin_tidak_punya_foto_bawaan(): void
    {
        Storage::disk('public')->put('business-groups/lama.jpg', 'isi');
        $group = $this->makeGroup(['slug' => 'kelompok-buatan-admin']);

        $this->put(route('admin.business-groups.update', $group), $this->payload(['reset_image' => '1']))
            ->assertRedirect(route('admin.business-groups.index'));

        $this->assertSame('business-groups/lama.jpg', $group->fresh()->image);
        Storage::disk('public')->assertExists('business-groups/lama.jpg');
    }

    public function test_pilihan_kembalikan_tampil_hanya_jika_foto_berbeda_dari_bawaan(): void
    {
        $group = $this->makeGroup();

        $this->get(route('admin.business-groups.edit', $group))
            ->assertOk()
            ->assertSee('Kembalikan ke foto bawaan');

        $group->update(['image' => config('company.business_groups.0.image')]);

        $this->get(route('admin.business-groups.edit', $group))
            ->assertOk()
            ->assertDontSee('Kembalikan ke foto bawaan');
    }

    public function test_halaman_tambah_kelompok_tidak_punya_pilihan_foto_bawaan(): void
    {
        $this->get(route('admin.business-groups.create'))
            ->assertOk()
            ->assertDontSee('Kembalikan ke foto bawaan');
    }
}
