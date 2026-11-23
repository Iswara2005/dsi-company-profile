<?php

namespace Database\Seeders;

use App\Models\HomePage;
use App\Services\HomeService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        // Hanya mengisi jika tabel masih kosong, jadi isi yang sudah diubah lewat CMS tidak tertimpa
        HomePage::firstOrCreate([], app(HomeService::class)->defaults());
    }
}
