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
     * @param  array<string, mixed>  $data  isian teks (hero_title, hero_description, hero_button_label, highlights_intro, highlights).
     *                                      Tiap baris highlights boleh membawa image_file (UploadedFile) dan reset_image
     * @param  bool  $removeImage  true = buang foto hero buatan admin sehingga hero kembali memakai foto bawaan
     */
    public function update(array $data, ?UploadedFile $image = null, bool $removeImage = false): HomePage
    {
        $home = $this->home();
        $oldPath = $home->hero_image;
        $oldHighlightPaths = $this->storedPaths($home->highlights ?? []);
        $newPaths = [];

        try {
            if ($image) {
                $newPaths[] = $data['hero_image'] = UploadHelper::store($image, 'home');
            } elseif ($removeImage) {
                $data['hero_image'] = null;
            }

            if (array_key_exists('highlights', $data)) {
                $data['highlights'] = $this->buildHighlights($data['highlights'], $oldHighlightPaths, $newPaths);
            }

            $home->fill($data)->save();
        } catch (Throwable $e) {
            foreach ($newPaths as $path) {
                UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            }

            throw $e;
        }

        // Hapus file lama hanya setelah DB berhasil
        if (array_key_exists('hero_image', $data)) {
            UploadHelper::delete($oldPath);
        }

        foreach (array_diff($oldHighlightPaths, $this->storedPaths($home->highlights ?? [])) as $path) {
            UploadHelper::delete($path);
        }

        return $home;
    }

    /**
     * Isi awal halaman. Hero dan keunggulan diambil dari config/company.php; kalimat pengantar
     * keunggulan ditulis di sini karena belum ada di config. Foto hero dikosongkan agar memakai
     * foto bawaan (heroes.home.image di config), dan foto tiap keunggulan disimpan sebagai
     * default_image (foto bawaan) sementara image (foto buatan admin) dikosongkan. Dipakai seeder
     * dan sebagai cadangan selama tabel home_pages masih kosong.
     */
    public function defaults(): array
    {
        $hero = config('company.heroes.home');

        return [
            'hero_image' => null,
            'hero_title' => $hero['title'],
            'hero_description' => $hero['description'],
            'hero_button_label' => $hero['button']['label'] ?? null,
            'highlights_intro' => config('company.highlights_intro'),
            'highlights' => collect(config('company.highlights'))
                ->map(fn (array $item) => [
                    'icon' => $item['icon'],
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'image' => null,
                    'default_image' => $item['image'] ?? null,
                ])
                ->all(),
        ];
    }

    /**
     * Baris keunggulan untuk form admin. Tiap baris: icon, title, description, image (foto buatan admin),
     * default_image (foto bawaan), image_url (foto yang sedang tampil, untuk pratinjau), reset_image.
     *
     * @param  array<int, array<string, mixed>>  $rows  dari database atau dari isian form sebelumnya (old input)
     */
    public function highlightRows(array $rows): array
    {
        return collect($rows)
            ->filter(fn ($row) => is_array($row))
            ->map(function (array $row) {
                $item = $this->normalizeHighlight($row);

                return [
                    ...$item,
                    'image_url' => UploadHelper::url($item['image']) ?? $item['default_image'],
                    'reset_image' => (bool) ($row['reset_image'] ?? false),
                ];
            })
            ->values()
            ->all();
    }

    // ---------- Halaman publik ----------

    /**
     * Isi Beranda untuk view publik. Bentuk: hero (image, title, description, button),
     * highlights_intro, highlights (icon, title, description, image = link foto yang tampil).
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
            'highlights' => collect($home->highlights ?? [])
                ->filter(fn ($row) => is_array($row))
                ->map(function (array $row) {
                    $item = $this->normalizeHighlight($row);

                    return [
                        'icon' => $item['icon'],
                        'title' => $item['title'],
                        'description' => $item['description'],
                        'image' => UploadHelper::url($item['image']) ?? $item['default_image'],
                    ];
                })
                ->values()
                ->all(),
        ];
    }

    // ---------- Internal ----------

    /**
     * Susun ulang baris keunggulan dari form: simpan foto baru, buang foto bila diminta kembali ke bawaan.
     * Foto lama hanya diterima jika memang sudah tersimpan di data ini (mencegah path sembarang dari form).
     *
     * @param  array<int, string>  $oldPaths  foto keunggulan yang sudah tersimpan
     * @param  array<int, string>  $newPaths  diisi dengan file baru yang diunggah (untuk dibersihkan jika gagal)
     */
    private function buildHighlights(array $rows, array $oldPaths, array &$newPaths): array
    {
        return collect($rows)
            ->map(function (array $row) use ($oldPaths, &$newPaths) {
                $image = in_array($row['image'] ?? null, $oldPaths, true) ? $row['image'] : null;

                if (! empty($row['reset_image'])) {
                    $image = null;
                }

                $file = $row['image_file'] ?? null;
                if ($file instanceof UploadedFile) {
                    $image = $newPaths[] = UploadHelper::store($file, 'home/highlights');
                }

                return [
                    'icon' => $row['icon'],
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'image' => $image,
                    'default_image' => $row['default_image'] ?? null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Samakan bentuk baris keunggulan. Data lama menyimpan link foto bawaan di kolom image;
     * link itu dianggap foto bawaan (default_image) dan image dikosongkan.
     */
    private function normalizeHighlight(array $row): array
    {
        $image = $row['image'] ?? null;
        $default = $row['default_image'] ?? null;

        if (blank($default) && filled($image) && str_starts_with($image, 'http')) {
            $default = $image;
            $image = null;
        }

        return [
            'icon' => $row['icon'] ?? '',
            'title' => $row['title'] ?? '',
            'description' => $row['description'] ?? '',
            'image' => $image ?: null,
            'default_image' => $default ?: null,
        ];
    }

    /** Path foto keunggulan yang disimpan di disk (link http tidak dihitung). */
    private function storedPaths(array $highlights): array
    {
        return collect($highlights)
            ->pluck('image')
            ->filter(fn ($path) => filled($path) && ! str_starts_with($path, 'http'))
            ->values()
            ->all();
    }
}
