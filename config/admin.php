<?php

use App\Models\AboutPage;
use App\Models\BusinessActivity;
use App\Models\BusinessGroup;
use App\Models\ContactPage;
use App\Models\Gallery;
use App\Models\HomePage;
use App\Models\PageHero;
use App\Models\User;

return [
    // Menu sidebar CMS, dikelompokkan per bagian. Tambahkan satu baris tiap modul baru.
    // 'route' = nama route; item otomatis disembunyikan jika route-nya belum ada.
    // 'pattern' = pola nama route yang membuat menu tampil aktif (mis. admin.galleries.*).
    // 'icon' = nama icon di resources/views/components/ui/icon.blade.php
    'menu' => [
        [
            'section' => 'Utama',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'squares'],
            ],
        ],
        [
            'section' => 'Konten Website',
            'items' => [
                ['label' => 'Beranda', 'route' => 'admin.home.edit', 'pattern' => 'admin.home.*', 'icon' => 'home'],
                ['label' => 'Tentang Kami', 'route' => 'admin.about.edit', 'pattern' => 'admin.about.*', 'icon' => 'user'],
                ['label' => 'Kelompok Usaha', 'route' => 'admin.business-groups.index', 'pattern' => 'admin.business-groups.*', 'icon' => 'squares'],
                ['label' => 'Layanan', 'route' => 'admin.business-activities.index', 'pattern' => 'admin.business-activities.*', 'icon' => 'building'],
                ['label' => 'Foto Galeri', 'route' => 'admin.galleries.index', 'pattern' => 'admin.galleries.*', 'icon' => 'photo'],
                ['label' => 'Kontak', 'route' => 'admin.contact.edit', 'pattern' => 'admin.contact.*', 'icon' => 'phone'],
            ],
        ],

    ],

    // Halaman yang hero-nya diatur lewat tabel page_heroes (Beranda dan Kontak punya tabel sendiri).
    // Kunci = nilai kolom page. 'edit_route' = halaman CMS tempat form hero berada,
    // 'button_route' = tujuan tombol hero di website, 'button_target' = nama tujuan itu untuk keterangan di form.
    'page_heroes' => [
        'about' => ['label' => 'Tentang Kami', 'edit_route' => 'admin.about.edit', 'button_route' => 'business-lines', 'button_target' => 'Bidang Usaha'],
        'business-lines' => ['label' => 'Layanan', 'edit_route' => 'admin.business-activities.index', 'button_route' => 'contact', 'button_target' => 'Kontak'],
        'gallery' => ['label' => 'Foto Galeri', 'edit_route' => 'admin.galleries.index', 'button_route' => 'contact', 'button_target' => 'Kontak'],
    ],

    // Nama data dalam bahasa Indonesia untuk daftar aktivitas (kunci = class model).
    // User::class dipakai oleh catatan login/logout: "Budi masuk ke panel admin".
    'subject_labels' => [
        HomePage::class => 'halaman Beranda',
        AboutPage::class => 'halaman Tentang Kami',
        ContactPage::class => 'halaman Kontak',
        PageHero::class => 'hero halaman',
        Gallery::class => 'foto galeri',
        BusinessActivity::class => 'layanan',
        BusinessGroup::class => 'kelompok usaha',
        User::class => 'panel admin',
    ],

    // Nama kolom dalam bahasa Indonesia untuk rincian "Yang diubah" di riwayat aktivitas.
    // Kolom yang tidak terdaftar di sini tetap tampil, dengan nama otomatis dari nama kolomnya.
    'field_labels' => [
        'title' => 'Judul',
        'slug' => 'Alamat halaman',
        'short' => 'Ringkasan',
        'summary' => 'Ringkasan',
        'description' => 'Deskripsi',
        'image' => 'Foto',
        'icon' => 'Ikon',
        'icon_image' => 'Ikon unggahan',
        'group_slug' => 'Kelompok usaha',
        'scope' => 'Cakupan layanan',
        'show_steps' => 'Langkah konsultasi',
        'sort_order' => 'Urutan tampil',
        'hero_image' => 'Foto hero',
        'hero_title' => 'Judul hero',
        'hero_description' => 'Deskripsi hero',
        'hero_button_label' => 'Tombol hero',
        'highlights_intro' => 'Pengantar keunggulan',
        'highlights' => 'Keunggulan',
        'profile' => 'Profil perusahaan',
        'vision' => 'Visi',
        'missions' => 'Misi',
        'advantages_intro' => 'Pengantar keunggulan',
        'advantages_image' => 'Foto keunggulan',
        'advantages' => 'Keunggulan',
        'address' => 'Alamat',
        'maps_url' => 'Link peta',
        'maps_embed_url' => 'Sematan peta',
        'phone' => 'Telepon',
        'whatsapp_number' => 'Nomor WhatsApp',
        'email' => 'Email',

    ],

    // Pilihan ikon bawaan untuk Kelompok Usaha: [nama ikon di ui/icon.blade.php => label].
    // Ikon baru: tambahkan dulu ke ui/icon.blade.php, lalu daftarkan di sini.
    'group_icons' => [
        'computer' => 'Komputer',
        'device-phone' => 'Ponsel',
        'home' => 'Rumah',
        'camera' => 'Kamera',
        'bolt' => 'Petir',
        'building' => 'Gedung',
        'globe' => 'Globe',
        'code' => 'Kode',
        'chat' => 'Obrolan',
        'phone' => 'Telepon',
        'envelope' => 'Surel',
        'map-pin' => 'Lokasi',
        'user' => 'Pengguna',
        'lock' => 'Gembok',
        'clock' => 'Jam',
        'photo' => 'Foto',
        'squares' => 'Kotak',
        'check-circle' => 'Centang',
    ],

    // Akun admin awal untuk `php artisan db:seed`. Ganti lewat .env, jangan pakai nilai bawaan di production.
    'seed_user' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],
];
