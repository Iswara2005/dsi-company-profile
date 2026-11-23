<?php

namespace Database\Seeders;

use App\Models\BusinessActivity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessActivitySeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (config('company.business_activities') as $index => $row) {
            BusinessActivity::firstOrCreate(
                ['slug' => $row['slug']],
                [
                    'group_slug' => $row['group'],
                    'title' => $row['title'],
                    'short' => $row['short'],
                    'description' => implode("\n\n", $row['description']),
                    'image' => $row['image'] ?? null,
                    'scope' => $row['scope'] ?? [],
                    'show_steps' => ! empty($row['steps']),
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
