<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    use LogsActivity;

    protected $fillable = [
        'hero_image',
        'hero_title',
        'hero_description',
        'hero_button_label',
        'highlights_intro',
        'highlights',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
        ];
    }

    /** Link foto hero siap pakai. Jika admin belum mengisi foto, dipakai foto bawaan dari config/company.php (heroes.home.image, link Unsplash). */
    protected function heroImageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->hero_image) ?? config('company.heroes.home.image'));
    }
}
