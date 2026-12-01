<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PageHero extends Model
{
    use LogsActivity;

    protected $fillable = [
        'page',
        'hero_image',
        'hero_title',
        'hero_description',
        'hero_button_label',
    ];

    /** Link foto hero siap pakai. Jika admin belum mengisi foto, dipakai foto bawaan dari config/company.php (heroes.{page}.image). */
    protected function heroImageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->hero_image) ?? config("company.heroes.{$this->page}.image"));
    }

    /** Nama halaman, dibaca trait LogsActivity agar riwayat tertulis "mengubah hero halaman Tentang Kami". */
    protected function title(): Attribute
    {
        return Attribute::get(fn () => config("admin.page_heroes.{$this->page}.label"));
    }
}
