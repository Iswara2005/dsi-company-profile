<?php

namespace Database\Seeders;

use App\Models\ContactPage;
use App\Services\ContactService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactPageSeeder extends Seeder
{
    // Tanpa event model: impor ini tidak dicatat sebagai aktivitas admin
    use WithoutModelEvents;

    public function run(): void
    {
        // Hanya mengisi jika tabel masih kosong, jadi isi yang sudah diubah lewat CMS tidak tertimpa
        ContactPage::firstOrCreate([], app(ContactService::class)->defaults());
    }
}
