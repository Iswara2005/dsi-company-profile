<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBusinessActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    // Rapikan isian sebelum divalidasi: checkbox jadi true/false, baris cakupan yang kosong dibuang,
    // dan rincian (satu baris = satu poin) diubah menjadi daftar.
    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_steps' => $this->boolean('show_steps'),
            'scope' => $this->normalizedScope(),
        ]);
    }

    public function rules(): array
    {
        return [
            'group_slug' => ['required', Rule::exists('business_groups', 'slug')],
            'title' => ['required', 'string', 'max:255'],
            'short' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'show_steps' => ['boolean'],
            'scope' => ['array', 'max:20'],
            'scope.*.title' => ['required', 'string', 'max:255'],
            'scope.*.description' => ['nullable', 'string', 'max:1000'],
            'scope.*.items' => ['array', 'max:30'],
            'scope.*.items.*' => ['string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'group_slug.required' => 'Kelompok wajib dipilih.',
            'group_slug.exists' => 'Kelompok yang dipilih tidak valid.',
            'title.required' => 'Judul layanan wajib diisi.',
            'title.max' => 'Judul layanan maksimal 255 karakter.',
            'short.required' => 'Deskripsi singkat wajib diisi.',
            'short.max' => 'Deskripsi singkat maksimal 255 karakter.',
            'description.required' => 'Deskripsi lengkap wajib diisi.',
            'description.max' => 'Deskripsi lengkap maksimal 5000 karakter.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'scope.max' => 'Cakupan layanan maksimal 20 baris.',
            'scope.*.title.required' => 'Setiap cakupan wajib punya judul.',
            'scope.*.title.max' => 'Judul cakupan maksimal 255 karakter.',
            'scope.*.description.max' => 'Deskripsi cakupan maksimal 1000 karakter.',
            'scope.*.items.max' => 'Rincian setiap cakupan maksimal 30 baris.',
            'scope.*.items.*.max' => 'Satu baris rincian maksimal 255 karakter.',
        ];
    }

    private function normalizedScope(): array
    {
        return collect($this->input('scope', []))
            ->filter(fn ($row) => is_array($row))
            ->map(fn (array $row) => [
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
                'items' => $this->splitLines($row['items'] ?? ''),
            ])
            ->filter(fn (array $row) => $row['title'] !== '' || $row['description'] !== '' || $row['items'] !== [])
            ->values()
            ->all();
    }

    private function splitLines(array|string|null $items): array
    {
        $lines = is_array($items) ? $items : preg_split('/\R/', (string) $items);

        return collect($lines)
            ->map(fn ($line) => trim((string) $line))
            ->filter()
            ->values()
            ->all();
    }
}
