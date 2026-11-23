<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\HomePage;
use Illuminate\Http\UploadedFile;
use Throwable;

class HomeService
{
    // ---------- Admin ----------

    /**
     * Halaman Beranda (hanya satu data). Jika tabel masih kosong, yang dikembalikan adalah
     * isi awal dari config/company.php (belum tersimpan) agar website tidak kosong.
     */
    public function home(): HomePage
    {
        return HomePage::first() ?? new HomePage($this->defaults());
    }

    /**
     * @param  array<string, mixed>  $data  isian teks (hero_title, hero_description, hero_button_label, highlights_intro, highlights)
     */
    public function update(array $data, ?UploadedFile $image = null, bool $removeImage = false): HomePage
    {
        $home = $this->home();
        $oldPath = $home->hero_image;
        $newPath = null;

        try {
            if ($image) {
                $newPath = $data['hero_image'] = UploadHelper::store($image, 'home');
            } elseif ($removeImage) {
                $data['hero_image'] = null;
            }

            $home->fill($data)->save();
        } catch (Throwable $e) {
            UploadHelper::delete($newPath); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }

        // Hapus file lama hanya setelah DB berhasil
        if (array_key_exists('hero_image', $data)) {
            UploadHelper::delete($oldPath);
        }

        return $home;
    }

    /**
     * Isi awal halaman. Hero dan keunggulan diambil dari config/company.php; kalimat pengantar
     * keunggulan ditulis di sini karena belum ada di config. Dipakai seeder dan sebagai cadangan
     * selama tabel home_pages masih kosong.
     */
    public function defaults(): array
    {
        $hero = config('company.heroes.home');

        return [
            'hero_image' => $hero['image'],
            'hero_title' => $hero['title'],
            'hero_description' => $hero['description'],
            'hero_button_label' => $hero['button']['label'] ?? null,
            'highlights_intro' => config('company.highlights_intro'),
            'highlights' => config('company.highlights'),
        ];
    }

    // ---------- Halaman publik ----------

    /**
     * Isi Beranda untuk view publik. Bentuk: hero (image, title, description, button),
     * highlights_intro, highlights (icon, title, description, image).
     */
    public function content(): array
    {
        $home = $this->home();

        return [
            'hero' => [
                'image' => $home->hero_image_url,
                'title' => $home->hero_title,
                'description' => $home->hero_description,
                // Tombol selalu menuju halaman Bidang Usaha; admin hanya mengubah tulisannya
                'button' => $home->hero_button_label
                    ? ['label' => $home->hero_button_label, 'route' => 'business-lines']
                    : null,
            ],
            'highlights_intro' => $home->highlights_intro,
            'highlights' => $home->highlights,
        ];
    }
}
