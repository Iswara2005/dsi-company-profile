<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    // Nomor WhatsApp dirapikan jadi angka saja (spasi, tanda + dan strip dibuang), checkbox jadi true/false
    protected function prepareForValidation(): void
    {
        $this->merge([
            'whatsapp_number' => preg_replace('/\D+/', '', (string) $this->input('whatsapp_number')),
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
            'address' => ['required', 'string', 'max:500'],
            // Wajib https agar tidak ada link berbahaya (mis. javascript:) yang masuk ke link dan iframe
            'maps_url' => ['required', 'url', 'starts_with:https://', 'max:2000'],
            'maps_embed_url' => ['required', 'url', 'starts_with:https://', 'max:2000'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'whatsapp_number' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'email' => ['nullable', 'email', 'max:255'],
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
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'maps_url.required' => 'Link Google Maps wajib diisi.',
            'maps_url.url' => 'Link Google Maps harus berupa alamat lengkap yang diawali https://.',
            'maps_url.starts_with' => 'Link Google Maps harus diawali https://.',
            'maps_embed_url.required' => 'Link peta sematan wajib diisi.',
            'maps_embed_url.url' => 'Link peta sematan harus berupa alamat lengkap yang diawali https://.',
            'maps_embed_url.starts_with' => 'Link peta sematan harus diawali https://.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda +, -, dan tanda kurung.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp harus 8 sampai 15 angka dengan kode negara, contoh 6285100429026.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
        ];
    }
}
