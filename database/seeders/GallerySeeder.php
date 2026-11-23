<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (config('company.gallery_items') as $index => $row) {
            Gallery::firstOrCreate(
                ['title' => trim($row['title'])],
                ['image' => $row['image'], 'sort_order' => $index + 1],
            );
        }
    }
}
