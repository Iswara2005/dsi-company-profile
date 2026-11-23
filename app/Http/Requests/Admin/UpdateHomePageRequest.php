<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    // Rapikan isian sebelum divalidasi: checkbox jadi true/false, dan baris keunggulan yang kosong dibuang
    protected function prepareForValidation(): void
    {
        $this->merge([
            'highlights' => $this->normalizedHighlights(),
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
            'highlights_intro' => ['nullable', 'string', 'max:1000'],
            'highlights' => ['required', 'array', 'min:1', 'max:12'],
            'highlights.*.icon' => ['required', Rule::in(array_keys(config('admin.group_icons')))],
            'highlights.*.title' => ['required', 'string', 'max:255'],
            'highlights.*.description' => ['required', 'string', 'max:1000'],
            'highlights.*.image' => ['nullable', 'url', 'max:500'],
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
            'highlights_intro.max' => 'Pengantar maksimal 1000 karakter.',
            'highlights.required' => 'Keunggulan wajib diisi, minimal satu.',
            'highlights.min' => 'Keunggulan wajib diisi, minimal satu.',
            'highlights.max' => 'Keunggulan maksimal 12 baris.',
            'highlights.*.icon.required' => 'Ikon keunggulan wajib dipilih.',
            'highlights.*.icon.in' => 'Ikon yang dipilih tidak valid.',
            'highlights.*.title.required' => 'Setiap keunggulan wajib punya judul.',
            'highlights.*.title.max' => 'Judul keunggulan maksimal 255 karakter.',
            'highlights.*.description.required' => 'Setiap keunggulan wajib punya deskripsi.',
            'highlights.*.description.max' => 'Deskripsi keunggulan maksimal 1000 karakter.',
            'highlights.*.image.url' => 'Link foto harus berupa alamat lengkap yang diawali https://.',
            'highlights.*.image.max' => 'Link foto maksimal 500 karakter.',
        ];
    }

    // Baris dianggap kosong jika judul dan deskripsinya kosong (ikon selalu terisi pilihan awal)
    private function normalizedHighlights(): array
    {
        return collect($this->input('highlights', []))
            ->filter(fn ($row) => is_array($row))
            ->map(fn (array $row) => [
                'icon' => (string) ($row['icon'] ?? ''),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
                'image' => trim((string) ($row['image'] ?? '')) ?: null,
            ])
            ->filter(fn (array $row) => $row['title'] !== '' || $row['description'] !== '')
            ->values()
            ->all();
    }
}
