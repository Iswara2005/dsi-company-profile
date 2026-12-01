<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageHeroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    // Checkbox hapus foto dijadikan true/false sebelum divalidasi
    protected function prepareForValidation(): void
    {
        $this->merge([
            'remove_hero_image' => $this->boolean('remove_hero_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_hero_image' => ['boolean'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string', 'max:500'],
            'hero_button_label' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_image.image' => 'File harus berupa gambar.',
            'hero_image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran foto maksimal 2 MB.',
            'hero_image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'hero_title.required' => 'Judul hero wajib diisi.',
            'hero_title.max' => 'Judul hero maksimal 255 karakter.',
            'hero_description.required' => 'Deskripsi hero wajib diisi.',
            'hero_description.max' => 'Deskripsi hero maksimal 500 karakter.',
            'hero_button_label.max' => 'Teks tombol maksimal 50 karakter.',
        ];
    }
}
