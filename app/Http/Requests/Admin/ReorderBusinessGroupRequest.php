<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReorderBusinessGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'distinct', 'exists:business_groups,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Tidak ada kelompok yang diurutkan.',
            'ids.array' => 'Data urutan tidak valid.',
            'ids.*.exists' => 'Ada kelompok yang sudah tidak ditemukan. Muat ulang halaman lalu coba lagi.',
        ];
    }
}
