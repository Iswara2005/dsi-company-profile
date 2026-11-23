<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use LogsActivity;

    protected $fillable = ['title', 'image', 'sort_order'];

    /** Urutan tampil: nomor urut kecil di depan; jika sama, yang lebih dulu dibuat. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Link foto siap pakai: link luar dipakai apa adanya, file unggahan lewat storage. */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->image));
    }
}
