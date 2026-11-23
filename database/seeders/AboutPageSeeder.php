<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use App\Services\AboutService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        // Hanya mengisi jika tabel masih kosong, jadi isi yang sudah diubah lewat CMS tidak tertimpa
        AboutPage::firstOrCreate([], app(AboutService::class)->defaults());
    }
}
