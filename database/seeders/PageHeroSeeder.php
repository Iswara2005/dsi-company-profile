<?php

namespace Database\Seeders;

use App\Models\PageHero;
use App\Services\PageHeroService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageHeroSeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        // Hanya mengisi halaman yang belum ada, jadi isi yang sudah diubah lewat CMS tidak tertimpa
        foreach (array_keys(config('admin.page_heroes')) as $page) {
            PageHero::firstOrCreate(['page' => $page], app(PageHeroService::class)->defaults($page));
        }
    }
}