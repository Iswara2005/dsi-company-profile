<?php

namespace App\Http\Requests\Admin;

use App\Enums\ActivityAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterActivityLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'action' => ['nullable', Rule::enum(ActivityAction::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'action.enum' => 'Jenis aktivitas tidak valid.',
        ];
    }
}
