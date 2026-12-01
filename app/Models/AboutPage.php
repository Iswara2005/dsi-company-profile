<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    use LogsActivity;

    protected $fillable = [
        'image',
        'profile',
        'vision',
        'missions',
        'advantages_intro',
        'advantages_image',
        'advantages',
    ];

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'advantages' => 'array',
        ];
    }

    /** Link foto profil siap pakai. Jika admin belum mengisi foto, dipakai foto bawaan dari config/company.php (about.image). */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->image) ?? config('company.about.image'));
    }

    /** Link foto latar bagian Keunggulan. Jika admin belum mengisi foto, dipakai foto bawaan dari config/company.php (about.advantages_image). */
    protected function advantagesImageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->advantages_image) ?? config('company.about.advantages_image'));
    }

    /** Profil dipecah per paragraf (dipisah satu baris kosong). */
    protected function profileParagraphs(): Attribute
    {
        return Attribute::get(fn () => preg_split('/\R{2,}/', trim((string) $this->profile)) ?: []);
    }
}
