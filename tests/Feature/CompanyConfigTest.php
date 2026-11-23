<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CompanyConfigTest extends TestCase
{
    public function test_setiap_kegiatan_punya_kelompok_dan_slug_yang_valid(): void
    {
        $groupSlugs = collect(config('company.business_groups'))->pluck('slug');
        $activities = collect(config('company.business_activities'));

        $this->assertSame($groupSlugs->count(), $groupSlugs->unique()->count(), 'Slug kelompok harus unik.');
        $this->assertSame($activities->count(), $activities->pluck('slug')->unique()->count(), 'Slug kegiatan harus unik.');

        foreach ($activities as $activity) {
            $this->assertTrue(
                $groupSlugs->contains($activity['group']),
                "Kelompok '{$activity['group']}' pada kegiatan '{$activity['slug']}' tidak ditemukan."
            );
            $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $activity['slug']);
        }
    }

    public function test_semua_ikon_yang_dipakai_tersedia(): void
    {
        $iconFile = file_get_contents(resource_path('views/components/ui/icon.blade.php'));

        $icons = collect(config('company.business_groups'))->pluck('icon')
            ->merge(collect(config('company.highlights'))->pluck('icon'))
            ->merge(collect(config('company.about.advantages'))->pluck('icon'))
            ->unique();

        foreach ($icons as $icon) {
            $this->assertStringContainsString("'{$icon}' =>", $iconFile, "Ikon '{$icon}' belum ada di ui/icon.blade.php.");
        }
    }

    public function test_tombol_hero_dan_menu_mengarah_ke_route_yang_ada(): void
    {
        $routes = collect(config('company.heroes'))->pluck('button.route')->filter()
            ->merge(collect(config('company.menu'))->pluck('route'))
            ->merge(collect(config('company.footer_menu'))->pluck('route'))
            ->unique();

        foreach ($routes as $route) {
            $this->assertTrue(Route::has($route), "Route '{$route}' tidak terdaftar.");
        }
    }

    public function test_setiap_cakupan_kegiatan_punya_judul_dan_deskripsi(): void
    {
        foreach (config('company.business_activities') as $activity) {
            foreach ($activity['scope'] as $item) {
                $this->assertArrayHasKey('title', $item, "Ada cakupan pada '{$activity['slug']}' yang belum punya 'title'.");
                $this->assertArrayHasKey('description', $item, "Cakupan '{$item['title']}' belum punya 'description'.");
            }
        }
    }
}
