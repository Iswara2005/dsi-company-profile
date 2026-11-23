<?php

namespace App\Http\Requests\Admin;

// Sama seperti Store, tetapi foto boleh dikosongkan (berarti foto lama tetap dipakai)
class UpdateGalleryRequest extends StoreGalleryRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
