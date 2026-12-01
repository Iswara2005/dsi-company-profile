<?php

namespace App\Http\Requests\Admin;

// Sama seperti Store, tetapi foto boleh dikosongkan (foto lama tetap dipakai),
// ditambah pilihan menghapus ikon unggahan (kembali ke ikon bawaan)
// dan mengembalikan foto kelompok ke foto bawaan
class UpdateBusinessGroupRequest extends StoreBusinessGroupRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'remove_icon_image' => $this->boolean('remove_icon_image'),
            'reset_image' => $this->boolean('reset_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_icon_image' => ['boolean'],
            'reset_image' => ['boolean'],
        ];
    }
}
