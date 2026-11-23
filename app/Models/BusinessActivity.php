<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class BusinessActivity extends Model
{
    use LogsActivity;

    protected $fillable = [
        'group_slug',
        'slug',
        'title',
        'short',
        'description',
        'image',
        'scope',
        'show_steps',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'scope' => 'array',
            'show_steps' => 'boolean',
        ];
    }

    /** Urutan tampil: nomor urut kecil di depan; jika sama, yang lebih dulu dibuat. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Link foto siap pakai. Kosong (null) jika layanan tidak punya foto sendiri. */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->image));
    }

    /** Deskripsi dipecah per paragraf (dipisah satu baris kosong). */
    protected function paragraphs(): Attribute
    {
        return Attribute::get(fn () => preg_split('/\R{2,}/', trim($this->description)) ?: []);
    }
}
