<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAboutPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    // Rapikan isian sebelum divalidasi: checkbox jadi true/false, serta baris misi dan keunggulan
    // yang kosong dibuang agar admin tidak perlu menghapusnya satu per satu.
    protected function prepareForValidation(): void
    {
        $this->merge([
            'missions' => $this->normalizedMissions(),
            'advantages' => $this->normalizedAdvantages(),
            'remove_image' => $this->boolean('remove_image'),
            'remove_advantages_image' => $this->boolean('remove_advantages_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['boolean'],
            'profile' => ['required', 'string', 'max:5000'],
            'vision' => ['required', 'string', 'max:500'],
            'missions' => ['required', 'array', 'min:1', 'max:20'],
            'missions.*.text' => ['required', 'string', 'max:500'],
            'advantages_intro' => ['nullable', 'string', 'max:1000'],
            'advantages_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_advantages_image' => ['boolean'],
            'advantages' => ['required', 'array', 'min:1', 'max:12'],
            'advantages.*.icon' => ['required', Rule::in(array_keys(config('admin.group_icons')))],
            'advantages.*.title' => ['required', 'string', 'max:255'],
            'advantages.*.description' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'profile.required' => 'Profil perusahaan wajib diisi.',
            'profile.max' => 'Profil perusahaan maksimal 5000 karakter.',
            'vision.required' => 'Visi wajib diisi.',
            'vision.max' => 'Visi maksimal 500 karakter.',
            'missions.required' => 'Misi wajib diisi, minimal satu.',
            'missions.min' => 'Misi wajib diisi, minimal satu.',
            'missions.max' => 'Misi maksimal 20 baris.',
            'missions.*.text.required' => 'Isi misi tidak boleh kosong.',
            'missions.*.text.max' => 'Satu misi maksimal 500 karakter.',
            'advantages_intro.max' => 'Pengantar keunggulan maksimal 1000 karakter.',
            'advantages_image.image' => 'File harus berupa gambar.',
            'advantages_image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'advantages_image.max' => 'Ukuran foto maksimal 2 MB.',
            'advantages_image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'advantages.required' => 'Keunggulan wajib diisi, minimal satu.',
            'advantages.min' => 'Keunggulan wajib diisi, minimal satu.',
            'advantages.max' => 'Keunggulan maksimal 12 baris.',
            'advantages.*.icon.required' => 'Ikon keunggulan wajib dipilih.',
            'advantages.*.icon.in' => 'Ikon yang dipilih tidak valid.',
            'advantages.*.title.required' => 'Setiap keunggulan wajib punya judul.',
            'advantages.*.title.max' => 'Judul keunggulan maksimal 255 karakter.',
            'advantages.*.description.required' => 'Setiap keunggulan wajib punya deskripsi.',
            'advantages.*.description.max' => 'Deskripsi keunggulan maksimal 1000 karakter.',
        ];
    }

    /**
     * Kolom foto yang diminta dihapus lewat checkbox "hapus foto".
     *
     * @return array<int, string>
     */
    public function removedImages(): array
    {
        return collect(['image', 'advantages_image'])
            ->filter(fn (string $column) => $this->boolean('remove_'.$column))
            ->values()
            ->all();
    }

    private function normalizedMissions(): array
    {
        return collect($this->input('missions', []))
            ->filter(fn ($row) => is_array($row))
            ->map(fn (array $row) => ['text' => trim((string) ($row['text'] ?? ''))])
            ->filter(fn (array $row) => $row['text'] !== '')
            ->values()
            ->all();
    }

    // Baris dianggap kosong jika judul dan deskripsinya kosong (ikon selalu terisi pilihan awal)
    private function normalizedAdvantages(): array
    {
        return collect($this->input('advantages', []))
            ->filter(fn ($row) => is_array($row))
            ->map(fn (array $row) => [
                'icon' => (string) ($row['icon'] ?? ''),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
            ])
            ->filter(fn (array $row) => $row['title'] !== '' || $row['description'] !== '')
            ->values()
            ->all();
    }
}
