<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ContactPage extends Model
{
    use LogsActivity;

    protected $fillable = [
        'hero_image',
        'hero_title',
        'hero_description',
        'address',
        'maps_url',
        'maps_embed_url',
        'phone',
        'whatsapp_number',
        'email',
    ];

    /** Link foto hero siap pakai. Null jika tidak ada foto. */
    protected function heroImageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->hero_image));
    }

    /** Nomor untuk link tel: dibuat dari nomor tampilan; awalan 0 diganti +62. */
    protected function phoneLink(): Attribute
    {
        return Attribute::get(function () {
            $digits = preg_replace('/\D+/', '', (string) $this->phone);

            return str_starts_with($digits, '0') ? '+62'.substr($digits, 1) : '+'.$digits;
        });
    }
}
