<?php

namespace Database\Seeders;

use App\Models\BusinessGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessGroupSeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (config('company.business_groups') as $index => $row) {
            BusinessGroup::firstOrCreate(
                ['slug' => $row['slug']],
                [
                    'title' => $row['title'],
                    'summary' => $row['summary'],
                    'icon' => $row['icon'],
                    'image' => $row['image'],
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
