<?php

namespace App\Services;

use App\Helpers\SlugHelper;
use App\Helpers\UploadHelper;
use App\Models\BusinessActivity;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Throwable;

class BusinessActivityService
{
    public function __construct(private BusinessGroupService $businessGroupService) {}

    // ---------- Admin (CRUD) ----------

    // 50 per halaman agar semua layanan muat sekaligus dan bisa digeser bebas
    public function paginate(int $perPage = 50): LengthAwarePaginator
    {
        return BusinessActivity::ordered()->paginate($perPage);
    }

    public function count(): int
    {
        return BusinessActivity::count();
    }

    public function store(array $data, ?UploadedFile $image = null): BusinessActivity
    {
        $path = $image ? UploadHelper::store($image, 'business-activities') : null;

        try {
            // Layanan baru ditaruh paling akhir; posisinya bisa digeser di daftar Layanan
            return BusinessActivity::create([
                ...$data,
                'slug' => SlugHelper::unique($data['title'], fn (string $slug) => BusinessActivity::where('slug', $slug)->exists(), 'layanan'),
                'image' => $path,
                'sort_order' => (BusinessActivity::max('sort_order') ?? 0) + 1,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }
    }

    // Slug sengaja tidak diubah saat update agar tautan ke halaman detail tidak putus
    public function update(BusinessActivity $activity, array $data, ?UploadedFile $image = null, bool $removeImage = false): BusinessActivity
    {
        $oldPath = $activity->image;
        $newPath = $image ? UploadHelper::store($image, 'business-activities') : null;

        if ($newPath) {
            $data['image'] = $newPath;
        } elseif ($removeImage) {
            $data['image'] = null;
        }

        try {
            $activity->update($data);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath || $removeImage) {
            UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil
        }

        return $activity;
    }

    public function delete(BusinessActivity $activity): void
    {
        $activity->delete();
        UploadHelper::delete($activity->image);
    }

    /**
     * Simpan susunan baru. Nomor urut yang tadinya dipakai layanan-layanan ini dibagikan ulang
     * sesuai susunan baru, sehingga layanan lain yang tidak ikut dikirim tidak terganggu.
     *
     * @param  array<int, int|string>  $ids  id layanan sesuai urutan baru
     */
    public function reorder(array $ids): void
    {
        $ids = array_values($ids);
        $slots = BusinessActivity::whereIn('id', $ids)->orderBy('sort_order')->orderBy('id')->pluck('sort_order')->all();

        DB::transaction(function () use ($ids, $slots) {
            foreach ($ids as $index => $id) {
                // Query langsung (tanpa event model) agar satu kali geser tidak mencatat puluhan log aktivitas
                BusinessActivity::whereKey($id)->update(['sort_order' => $slots[$index]]);
            }
        });
    }

    // ---------- Halaman publik ----------

    /**
     * Daftar layanan sesuai urutan. Jika slug kelompok diisi, hanya layanan di kelompok itu.
     */
    public function activities(?string $groupSlug = null): array
    {
        $groups = $this->businessGroupService->keyedBySlug();

        return BusinessActivity::ordered()
            ->when($groupSlug, fn ($query) => $query->where('group_slug', $groupSlug))
            ->get()
            ->map(fn (BusinessActivity $activity) => $this->toPublic($activity, $groups))
            ->all();
    }

    /**
     * Cari satu layanan berdasarkan slug. Mengembalikan null jika tidak ditemukan.
     */
    public function findActivity(string $slug): ?array
    {
        $activity = BusinessActivity::where('slug', $slug)->first();

        return $activity ? $this->toPublic($activity, $this->businessGroupService->keyedBySlug()) : null;
    }

    /**
     * Layanan lain di kelompok yang sama (tidak termasuk layanan itu sendiri).
     */
    public function relatedActivities(array $activity): array
    {
        $groups = $this->businessGroupService->keyedBySlug();

        return BusinessActivity::ordered()
            ->where('group_slug', $activity['group'])
            ->where('slug', '!=', $activity['slug'])
            ->get()
            ->map(fn (BusinessActivity $related) => $this->toPublic($related, $groups))
            ->all();
    }

    // ---------- Private ----------

    /**
     * Bentuk array yang dipakai view publik: data layanan + nama/ikon kelompok + foto sampul
     * (foto layanan, atau foto kelompoknya jika kosong).
     * 'cover' = foto apa adanya; 'cover_thumb' = ukuran kartu; 'cover_hero' = lebar penuh untuk hero; 'cover_full' = resolusi tinggi untuk zoom.
     *
     * @param  array<string, array>  $groups  kelompok dengan slug sebagai kunci
     */
    private function toPublic(BusinessActivity $activity, array $groups): array
    {
        $group = $groups[$activity->group_slug] ?? null;
        $cover = $activity->image_url ?? ($group['image'] ?? null);

        return [
            'slug' => $activity->slug,
            'group' => $activity->group_slug,
            'title' => $activity->title,
            'short' => $activity->short,
            'description' => $activity->paragraphs,
            'scope' => $activity->scope ?? [],
            'steps' => $activity->show_steps ? config('company.iot_steps') : [],
            'image' => $activity->image_url,
            'group_title' => $group['title'] ?? '',
            'group_icon' => $group['icon'] ?? 'squares',
            'cover' => $cover,
            'cover_thumb' => $this->resizeImage($cover, 800, 75),
            'cover_hero' => $this->resizeImage($cover, 1920, 75),
            'cover_full' => $this->resizeImage($cover, 2400, 90),
        ];
    }

    /**
     * Atur ukuran foto Unsplash lewat parameter di link-nya (lebar dan kualitas).
     * Foto dari sumber lain (mis. file unggahan sendiri) dikembalikan apa adanya.
     */
    private function resizeImage(?string $url, int $width, int $quality): ?string
    {
        if ($url === null || parse_url($url, PHP_URL_HOST) !== 'images.unsplash.com') {
            return $url;
        }

        return strtok($url, '?').'?'.http_build_query([
            'auto' => 'format',
            'fit' => 'max',
            'w' => $width,
            'q' => $quality,
        ]);
    }
}
