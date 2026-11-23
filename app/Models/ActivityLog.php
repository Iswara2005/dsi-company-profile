<?php

namespace App\Models;

use App\Enums\ActivityAction;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

// Model ini tidak boleh memakai trait LogsActivity (menghindari rekursi).
class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'subject_name',
        'changes',
        'old_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'action' => ActivityAction::class,
            'changes' => 'array',
            'old_values' => 'array',
        ];
    }

    /** Nama data dalam bahasa Indonesia (lihat config/admin.php, 'subject_labels'). */
    protected function subjectLabel(): Attribute
    {
        return Attribute::get(
            fn () => config('admin.subject_labels')[$this->subject_type] ?? class_basename($this->subject_type)
        );
    }

    /** Nama kolom yang berubah (bahasa Indonesia), hanya untuk aksi "mengubah". */
    protected function changedFields(): Attribute
    {
        return Attribute::get(function () {
            $labels = config('admin.field_labels');

            return collect(array_keys($this->getAttribute('changes') ?? []))
                ->reject(fn (string $field) => $field === 'updated_at')
                ->map(fn (string $field) => $labels[$field] ?? Str::headline($field))
                ->values()
                ->all();
        });
    }

    /**
     * Isi perubahan per kolom untuk panel "Lihat isi perubahan": [{label, before, after}].
     * Kosong untuk riwayat lama yang dibuat sebelum isi lama mulai disimpan.
     */
    protected function changeDetails(): Attribute
    {
        return Attribute::get(function () {
            $oldValues = $this->getAttribute('old_values');

            if ($oldValues === null) {
                return [];
            }

            $labels = config('admin.field_labels');

            return collect($this->getAttribute('changes') ?? [])
                ->reject(fn (mixed $after, string $field) => $field === 'updated_at')
                ->map(fn (mixed $after, string $field) => [
                    'label' => $labels[$field] ?? Str::headline($field),
                    'before' => $this->formatValue($oldValues[$field] ?? null),
                    'after' => $this->formatValue($after),
                ])
                ->values()
                ->all();
        });
    }

    /** Asal aktivitas, mis. "114.122.10.5 · Chrome di Windows". Null jika tidak tercatat. */
    protected function origin(): Attribute
    {
        return Attribute::get(
            fn () => collect([$this->ip_address, $this->deviceName()])->filter()->implode(' · ') ?: null
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Teks isi kolom yang ringkas dan aman ditampilkan (daftar/JSON cukup ditulis jumlah itemnya). */
    private function formatValue(mixed $value): string
    {
        return match (true) {
            $value === null || $value === '' => '—',
            is_bool($value) => $value ? 'Ya' : 'Tidak',
            is_array($value) => count($value).' item',
            default => Str::limit((string) $value, 200),
        };
    }

    private function deviceName(): ?string
    {
        $agent = (string) $this->user_agent;

        if ($agent === '') {
            return null;
        }

        // Urutan penting: Edge/Opera/Chrome sama-sama memuat "Safari", Android memuat "Linux"
        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/') => 'Opera',
            str_contains($agent, 'Chrome/') => 'Chrome',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Browser lain',
        };

        $system = match (true) {
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'iPhone'), str_contains($agent, 'iPad') => 'iOS',
            str_contains($agent, 'Mac OS') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'perangkat lain',
        };

        return "{$browser} di {$system}";
    }
}
