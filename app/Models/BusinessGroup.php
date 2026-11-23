<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessGroup extends Model
{
    use LogsActivity;

    protected $fillable = ['slug', 'title', 'summary', 'icon', 'icon_image', 'image', 'sort_order'];

    /** Urutan tampil: nomor urut kecil di depan; jika sama, yang lebih dulu dibuat. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Layanan di dalam kelompok ini (dihubungkan lewat slug, bukan id). */
    public function activities(): HasMany
    {
        return $this->hasMany(BusinessActivity::class, 'group_slug', 'slug');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->image));
    }

    /** Null jika kelompok memakai ikon bawaan. */
    protected function iconImageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->icon_image));
    }
}
