<?php

namespace App\Helpers;

use Closure;
use Illuminate\Support\Str;

class SlugHelper
{
    /**
     * Slug dari judul. Jika sudah dipakai, ditambah angka (-2, -3, dst).
     * Pengecekan ke database dilakukan oleh pemanggil lewat $exists, agar query tetap di Service.
     *
     * @param  Closure(string): bool  $exists
     */
    public static function unique(string $title, Closure $exists, string $fallback = 'data'): string
    {
        $base = Str::slug($title) ?: $fallback;
        $slug = $base;
        $number = 2;

        while ($exists($slug)) {
            $slug = $base.'-'.$number++;
        }

        return $slug;
    }
}
