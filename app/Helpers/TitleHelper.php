<?php

namespace App\Helpers;

use Illuminate\Support\HtmlString;

class TitleHelper
{
    /**
     * Ubah judul menjadi HTML dengan bagian berwarna merah merek.
     * Bagian merah ditandai [[ ]]; jika tidak ada penanda, kata terakhir yang dimerahkan.
     * Setiap potongan teks di-escape sebelum dibungkus, jadi aman dari HTML.
     */
    public static function highlight(string $title): HtmlString
    {
        if (preg_match('/\[\[.+?\]\]/', $title)) {
            $parts = preg_split('/\[\[(.+?)\]\]/', $title, -1, PREG_SPLIT_DELIM_CAPTURE);

            // Indeks ganjil = teks yang ada di dalam [[ ]]
            $html = collect($parts)
                ->map(fn (string $part, int $index) => $index % 2 === 1 ? self::mark($part) : e($part))
                ->implode('');

            return new HtmlString($html);
        }

        if (! preg_match('/^(.*?)([\p{L}\p{N}-]+)([^\p{L}\p{N}]*)$/us', $title, $match)) {
            return new HtmlString(e($title));
        }

        return new HtmlString(e($match[1]).self::mark($match[2]).e($match[3]));
    }

    /**
     * Judul tanpa warna: penanda [[ ]] dibuang, teks di dalamnya tampil biasa. Dipakai di hero (judul putih penuh).
     * Hasilnya teks biasa; di-escape oleh Blade saat ditampilkan.
     */
    public static function plain(string $title): string
    {
        return trim(preg_replace('/\s+/', ' ', str_replace(['[[', ']]'], '', $title)));
    }

    private static function mark(string $text): string
    {
        return '<span class="text-brand-red">'.e($text).'</span>';
    }
}
