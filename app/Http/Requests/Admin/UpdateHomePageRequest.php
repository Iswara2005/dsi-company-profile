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
            'highlights.*.image' => ['nullable', 'string', 'max:500'],
            'highlights.*.default_image' => ['nullable', 'url', 'max:500'],
            'highlights.*.reset_image' => ['boolean'],
            'highlights.*.image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            'highlights.*.image_file.image' => 'Foto keunggulan harus berupa gambar.',
            'highlights.*.image_file.mimes' => 'Format foto keunggulan harus JPG, PNG, atau WebP.',
            'highlights.*.image_file.max' => 'Ukuran foto keunggulan maksimal 2 MB.',
            'highlights.*.image_file.uploaded' => 'Foto keunggulan gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }

    // Baris dianggap kosong jika judul dan deskripsinya kosong dan tanpa foto baru (ikon selalu terisi pilihan awal).
    // Urutan kunci (nomor baris) sengaja dipertahankan agar file foto yang diunggah tetap cocok dengan barisnya
    private function normalizedHighlights(): array
    {
        return collect($this->input('highlights', []))
            ->filter(fn ($row) => is_array($row))
            ->map(fn (array $row) => [
                'icon' => (string) ($row['icon'] ?? ''),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
                'image' => trim((string) ($row['image'] ?? '')) ?: null,
                'default_image' => trim((string) ($row['default_image'] ?? '')) ?: null,
                'reset_image' => filter_var($row['reset_image'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ])
            ->filter(fn (array $row, $index) => $row['title'] !== '' || $row['description'] !== '' || $this->hasFile("highlights.$index.image_file"))
            ->all();
    }
}
