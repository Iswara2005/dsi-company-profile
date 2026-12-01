<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\AboutPage;
use Illuminate\Http\UploadedFile;
use Throwable;

class AboutService
{
    // Kolom foto di tabel about_pages; semuanya disimpan di folder "about" pada disk public
    private const IMAGE_COLUMNS = ['image', 'advantages_image'];

    // ---------- Admin ----------

    /**
     * Halaman Tentang Kami (hanya satu data). Jika tabel masih kosong, yang dikembalikan
     * adalah isi awal dari config/company.php (belum tersimpan) agar website tidak kosong.
     */
    public function about(): AboutPage
    {
        return AboutPage::first() ?? new AboutPage($this->defaults());
    }

    /**
     * @param  array<string, mixed>  $data  isian teks (profile, vision, missions, advantages_intro, advantages)
     * @param  array<string, UploadedFile|null>  $uploads  foto baru, kuncinya nama kolom
     * @param  array<int, string>  $removals  nama kolom foto buatan admin yang dibuang, sehingga halaman kembali memakai foto bawaan
     */
    public function update(array $data, array $uploads = [], array $removals = []): AboutPage
    {
        $about = $this->about();
        $oldPaths = $about->only(self::IMAGE_COLUMNS);
        $newPaths = [];

        try {
            foreach (self::IMAGE_COLUMNS as $column) {
                if (isset($uploads[$column])) {
                    $newPaths[] = $data[$column] = UploadHelper::store($uploads[$column], 'about');
                } elseif (in_array($column, $removals, true)) {
                    $data[$column] = null;
                }
            }

            $about->fill($data)->save();
        } catch (Throwable $e) {
            foreach ($newPaths as $path) {
                UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            }

            throw $e;
        }

        // Hapus file lama hanya setelah DB berhasil
        foreach (self::IMAGE_COLUMNS as $column) {
            if (array_key_exists($column, $data)) {
                UploadHelper::delete($oldPaths[$column] ?? null);
            }
        }

        return $about;
    }

    /**
     * Isi awal halaman dari config/company.php. Dipakai seeder dan sebagai cadangan
     * selama tabel about_pages masih kosong. Kolom foto dikosongkan agar halaman memakai
     * foto bawaan (about.image dan about.advantages_image di config).
     */
    public function defaults(): array
    {
        $about = config('company.about');

        return [
            'image' => null,
            'profile' => implode("\n\n", $about['profile']),
            'vision' => $about['vision'],
            'missions' => array_map(fn (string $text) => ['text' => $text], $about['missions']),
            'advantages_intro' => $about['advantages_intro'],
            'advantages_image' => null,
            'advantages' => $about['advantages'],
        ];
    }

    // ---------- Halaman publik ----------

    /**
     * Isi halaman Tentang Kami untuk view publik. Bentuk:
     * image, profile (daftar paragraf), vision, missions (daftar teks), advantages_intro,
     * advantages_image, advantages (icon, title, description).
     */
    public function content(): array
    {
        $about = $this->about();

        return [
            'image' => $about->image_url,
            'profile' => $about->profile_paragraphs,
            'vision' => $about->vision,
            'missions' => collect($about->missions)->pluck('text')->all(),
            'advantages_intro' => $about->advantages_intro,
            'advantages_image' => $about->advantages_image_url,
            'advantages' => $about->advantages,
        ];
    }
}
