<?php

namespace App\Services;

class DashboardService
{
    public function __construct(
        private BusinessGroupService $businessGroupService,
        private BusinessActivityService $businessActivityService,
        private GalleryService $galleryService,
    ) {}

    /**
     * Tanggal hari ini dalam bahasa Indonesia, mis. "Selasa, 17 November 2026".
     */
    public function today(): string
    {
        return now()->locale('id')->translatedFormat('l, d F Y');
    }

    /**
     * Angka ringkasan untuk kartu statistik. 'icon' mengacu ke <x-ui.icon>.
     */
    public function stats(): array
    {
        return [
            ['label' => 'Kelompok Usaha', 'value' => $this->businessGroupService->count(), 'icon' => 'squares', 'hint' => 'Kategori layanan di website'],
            ['label' => 'Layanan', 'value' => $this->businessActivityService->count(), 'icon' => 'building', 'hint' => 'Layanan yang ditampilkan'],
            ['label' => 'Foto Galeri', 'value' => $this->galleryService->count(), 'icon' => 'photo', 'hint' => 'Foto di halaman galeri'],
        ];
    }
}
