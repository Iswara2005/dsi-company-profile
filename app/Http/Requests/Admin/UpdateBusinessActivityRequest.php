<?php

namespace App\Http\Requests\Admin;

// Sama seperti Store, ditambah pilihan menghapus foto khusus (kembali memakai foto kelompok)
class UpdateBusinessActivityRequest extends StoreBusinessActivityRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge(['remove_image' => $this->boolean('remove_image')]);
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            'remove_image' => ['boolean'],
        ];
    }
}
