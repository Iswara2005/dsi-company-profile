<?php

namespace App\Services;

use App\Helpers\SlugHelper;
use App\Helpers\UploadHelper;
use App\Models\BusinessGroup;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Throwable;

class BusinessGroupService
{
    // ---------- Admin (CRUD) ----------

    // 50 per halaman agar semua kelompok muat sekaligus dan bisa digeser bebas
    public function paginate(int $perPage = 50): LengthAwarePaginator
    {
        return BusinessGroup::ordered()->withCount('activities')->paginate($perPage);
    }

    public function count(): int
    {
        return BusinessGroup::count();
    }

    public function store(array $data, UploadedFile $image, ?UploadedFile $iconImage = null): BusinessGroup
    {
        $imagePath = null;
        $iconPath = null;

        try {
            $imagePath = UploadHelper::store($image, 'business-groups');
            $iconPath = $iconImage ? UploadHelper::store($iconImage, 'business-groups/icons') : null;

            // Kelompok baru ditaruh paling akhir; posisinya bisa digeser di daftar Kelompok Usaha
            return BusinessGroup::create([
                ...$data,
                'slug' => SlugHelper::unique($data['title'], fn (string $slug) => BusinessGroup::where('slug', $slug)->exists(), 'kelompok'),
                'image' => $imagePath,
                'icon_image' => $iconPath,
                'sort_order' => (BusinessGroup::max('sort_order') ?? 0) + 1,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($imagePath); // bersihkan file yatim, lalu lempar ulang
            UploadHelper::delete($iconPath);
            throw $e;
        }
    }

    // Slug sengaja tidak diubah saat update agar tautan (?kelompok=slug) dan layanan di dalamnya tidak putus.
    // $resetImage = kembalikan foto ke foto bawaan (hanya untuk kelompok awal yang punya foto bawaan di config)
    public function update(
        BusinessGroup $group,
        array $data,
        ?UploadedFile $image = null,
        ?UploadedFile $iconImage = null,
        bool $removeIconImage = false,
        bool $resetImage = false,
    ): BusinessGroup {
        $oldImage = $group->image;
        $oldIcon = $group->icon_image;
        $newImage = null;
        $newIcon = null;
        $defaultImage = $resetImage ? $this->defaultImage($group) : null;

        try {
            $newImage = $image ? UploadHelper::store($image, 'business-groups') : null;
            $newIcon = $iconImage ? UploadHelper::store($iconImage, 'business-groups/icons') : null;

            if ($newImage) {
                $data['image'] = $newImage;
            } elseif ($defaultImage) {
                $data['image'] = $defaultImage;
            }

            if ($newIcon) {
                $data['icon_image'] = $newIcon;
            } elseif ($removeIconImage) {
                $data['icon_image'] = null;
            }

            $group->update($data);
        } catch (Throwable $e) {
            UploadHelper::delete($newImage);
            UploadHelper::delete($newIcon);
            throw $e;
        }

        // Hapus file lama hanya setelah DB berhasil
        if ($newImage || $defaultImage) {
            UploadHelper::delete($oldImage);
        }

        if ($newIcon || $removeIconImage) {
            UploadHelper::delete($oldIcon);
        }

        return $group;
    }

    /**
     * Hapus kelompok beserta seluruh layanan di dalamnya (layanan terhubung lewat slug kelompok,
     * jadi tidak boleh dibiarkan yatim). Berlaku untuk semua kelompok, termasuk kelompok bawaan.
     * Semua dihapus dalam satu transaksi; file foto baru dibersihkan setelah database berhasil.
     */
    public function delete(BusinessGroup $group): void
    {
        $files = [$group->image, $group->icon_image];

        DB::transaction(function () use ($group, &$files) {
            // Satu per satu (bukan massal) agar tiap layanan yang terhapus tetap tercatat di log aktivitas
            foreach ($group->activities()->get() as $activity) {
                $files[] = $activity->image;
                $activity->delete();
            }

            $group->delete();
        });

        foreach ($files as $file) {
            UploadHelper::delete($file);
        }
    }

    /**
     * Foto bawaan kelompok: link foto dari config/company.php untuk kelompok awal (dicari lewat slug).
     * Null untuk kelompok buatan admin, karena tidak punya foto bawaan.
     */
    public function defaultImage(BusinessGroup $group): ?string
    {
        return collect(config('company.business_groups'))->firstWhere('slug', $group->slug)['image'] ?? null;
    }

    /**
     * Simpan susunan baru. Nomor urut yang tadinya dipakai kelompok-kelompok ini dibagikan ulang
     * sesuai susunan baru, sehingga kelompok lain yang tidak ikut dikirim tidak terganggu.
     *
     * @param  array<int, int|string>  $ids  id kelompok sesuai urutan baru
     */
    public function reorder(array $ids): void
    {
        $ids = array_values($ids);
        $slots = BusinessGroup::whereIn('id', $ids)->orderBy('sort_order')->orderBy('id')->pluck('sort_order')->all();

        DB::transaction(function () use ($ids, $slots) {
            foreach ($ids as $index => $id) {
                // Query langsung (tanpa event model) agar satu kali geser tidak mencatat puluhan log aktivitas
                BusinessGroup::whereKey($id)->update(['sort_order' => $slots[$index]]);
            }
        });
    }

    /**
     * Pilihan kelompok untuk dropdown di CMS: [slug => judul].
     */
    public function options(): array
    {
        return BusinessGroup::ordered()->pluck('title', 'slug')->all();
    }

    // ---------- Halaman publik ----------

    /**
     * Semua kelompok sesuai urutan. Bentuk tiap item:
     * slug, title, summary, icon (nama ikon bawaan), icon_image (link ikon unggahan atau null), image (foto).
     */
    public function groups(): array
    {
        return BusinessGroup::ordered()
            ->get()
            ->map(fn (BusinessGroup $group) => $this->toPublic($group))
            ->all();
    }

    /**
     * Semua kelompok dengan slug sebagai kunci. Dipakai agar BusinessActivityService
     * cukup satu kali query untuk seluruh daftar layanan (tanpa N+1).
     */
    public function keyedBySlug(): array
    {
        return collect($this->groups())->keyBy('slug')->all();
    }

    /**
     * Cari satu kelompok berdasarkan slug. Mengembalikan null jika tidak ditemukan.
     */
    public function findGroup(string $slug): ?array
    {
        if ($slug === '') {
            return null;
        }

        $group = BusinessGroup::where('slug', $slug)->first();

        return $group ? $this->toPublic($group) : null;
    }

    private function toPublic(BusinessGroup $group): array
    {
        return [
            'slug' => $group->slug,
            'title' => $group->title,
            'summary' => $group->summary,
            'icon' => $group->icon,
            'icon_image' => $group->icon_image_url,
            'image' => $group->image_url,
        ];
    }
}
