<?php

namespace App\Services;

use App\Helpers\TitleHelper;
use App\Helpers\UploadHelper;
use App\Models\PageHero;
use Illuminate\Http\UploadedFile;
use Throwable;

class PageHeroService
{
    // ---------- Admin ----------

    /**
     * Hero satu halaman. Jika belum tersimpan, yang dikembalikan adalah isi awal
     * dari config/company.php (belum tersimpan) agar website tidak kosong.
     */
    public function hero(string $page): PageHero
    {
        return PageHero::where('page', $page)->first() ?? new PageHero($this->defaults($page));
    }

    /**
     * @param  array<string, mixed>  $data  isian teks (hero_title, hero_description, hero_button_label)
     * @param  bool  $removeImage  true = buang foto buatan admin sehingga hero kembali memakai foto bawaan
     */
    public function update(string $page, array $data, ?UploadedFile $image = null, bool $removeImage = false): PageHero
    {
        $hero = $this->hero($page);
        $oldPath = $hero->hero_image;
        $newPath = null;

        try {
            if ($image) {
                $newPath = $data['hero_image'] = UploadHelper::store($image, 'page-heroes');
            } elseif ($removeImage) {
                $data['hero_image'] = null;
            }

            $hero->fill($data)->save();
        } catch (Throwable $e) {
            UploadHelper::delete($newPath); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }

        // Hapus file lama hanya setelah DB berhasil
        if (array_key_exists('hero_image', $data)) {
            UploadHelper::delete($oldPath);
        }

        return $hero;
    }

    /**
     * Isi awal dari config/company.php. Dipakai seeder dan sebagai cadangan selama baris halaman belum ada.
     * Penanda [[ ]] pada judul dibuang karena hero selalu menampilkan judul putih polos.
     */
    public function defaults(string $page): array
    {
        $hero = config("company.heroes.$page");

        return [
            'page' => $page,
            'hero_image' => null,
            'hero_title' => TitleHelper::plain($hero['title']),
            'hero_description' => $hero['description'],
            'hero_button_label' => $hero['button']['label'] ?? null,
        ];
    }

    // ---------- Halaman publik ----------

    /**
     * Hero untuk <x-web.hero>. Bentuk: image, title, description, button (label, route) atau null.
     * Tombol selalu menuju halaman yang ditetapkan di config/admin.php; admin hanya mengubah tulisannya.
     */
    public function content(string $page): array
    {
        $hero = $this->hero($page);
        $route = config("admin.page_heroes.$page.button_route");

        return [
            'image' => $hero->hero_image_url,
            'title' => $hero->hero_title,
            'description' => $hero->hero_description,
            'button' => $hero->hero_button_label && $route
                ? ['label' => $hero->hero_button_label, 'route' => $route]
                : null,
        ];
    }
}
