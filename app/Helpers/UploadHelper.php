<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UploadHelper
{
    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public')
            ?: throw new RuntimeException('Gagal menyimpan file.');
    }

    public static function delete(?string $path): void
    {
        // Link luar (mis. Unsplash) bukan file kita, jadi tidak ada yang dihapus
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Link siap pakai untuk <img>: link luar dipakai apa adanya, file unggahan lewat storage.
     * Mengembalikan null jika path kosong.
     */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }
}
