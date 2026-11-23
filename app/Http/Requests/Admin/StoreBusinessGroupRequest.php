<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBusinessGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:255'],
            'icon' => ['required', Rule::in(array_keys(config('admin.group_icons')))],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // PNG/WebP saja (butuh latar transparan); SVG sengaja tidak diizinkan karena bisa memuat skrip
            'icon_image' => ['nullable', 'image', 'mimes:png,webp', 'max:512'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama kelompok wajib diisi.',
            'title.max' => 'Nama kelompok maksimal 100 karakter.',
            'summary.required' => 'Ringkasan wajib diisi.',
            'summary.max' => 'Ringkasan maksimal 255 karakter.',
            'icon.required' => 'Ikon bawaan wajib dipilih.',
            'icon.in' => 'Ikon yang dipilih tidak valid.',
            'image.required' => 'Foto kelompok wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'icon_image.image' => 'Ikon harus berupa gambar.',
            'icon_image.mimes' => 'Format ikon harus PNG atau WebP.',
            'icon_image.max' => 'Ukuran ikon maksimal 512 KB.',
            'icon_image.uploaded' => 'Ikon gagal diunggah. Pastikan ukurannya maksimal 512 KB.',
        ];
    }
}
