<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\Gallery;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Throwable;

class GalleryService
{
    // ---------- Admin (CRUD) ----------

    // 50 per halaman agar semua foto muat sekaligus dan bisa digeser bebas
    public function paginate(int $perPage = 50): LengthAwarePaginator
    {
        return Gallery::ordered()->paginate($perPage);
    }

    public function count(): int
    {
        return Gallery::count();
    }

    public function store(array $data, UploadedFile $image): Gallery
    {
        $path = UploadHelper::store($image, 'galleries');

        try {
            // Foto baru ditaruh paling akhir; posisinya bisa digeser di daftar Foto Galeri
            return Gallery::create([
                ...$data,
                'image' => $path,
                'sort_order' => (Gallery::max('sort_order') ?? 0) + 1,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }
    }

    public function update(Gallery $gallery, array $data, ?UploadedFile $image = null): Gallery
    {
        $oldPath = $gallery->image;
        $newPath = $image ? UploadHelper::store($image, 'galleries') : null;

        try {
            $gallery->update($newPath ? [...$data, 'image' => $newPath] : $data);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath) {
            UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil
        }

        return $gallery;
    }

    public function delete(Gallery $gallery): void
    {
        $gallery->delete();
        UploadHelper::delete($gallery->image);
    }

    /**
     * Simpan susunan baru. Nomor urut yang tadinya dipakai foto-foto ini dibagikan ulang
     * sesuai susunan baru, sehingga foto lain yang tidak ikut dikirim tidak terganggu.
     *
     * @param  array<int, int|string>  $ids  id foto sesuai urutan baru
     */
    public function reorder(array $ids): void
    {
        $ids = array_values($ids);
        $slots = Gallery::whereIn('id', $ids)->orderBy('sort_order')->orderBy('id')->pluck('sort_order')->all();

        DB::transaction(function () use ($ids, $slots) {
            foreach ($ids as $index => $id) {
                // Query langsung (tanpa event model) agar satu kali geser tidak mencatat puluhan log aktivitas
                Gallery::whereKey($id)->update(['sort_order' => $slots[$index]]);
            }
        });
    }

    // ---------- Halaman publik ----------

    /**
     * Semua foto sesuai urutan: [['title' => ..., 'image' => ...], ...]
     */
    public function items(): array
    {
        return Gallery::ordered()
            ->get()
            ->map(fn (Gallery $gallery) => [
                'title' => $gallery->title,
                'image' => $gallery->image_url,
            ])
            ->all();
    }
}
