<?php

namespace App\Models\Concerns;

use App\Enums\ActivityAction;
use App\Helpers\ActivityContextHelper;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(fn (Model $model) => static::logActivity($model, ActivityAction::Created));
        static::updated(fn (Model $model) => static::logActivity($model, ActivityAction::Updated));
        static::deleted(fn (Model $model) => static::logActivity($model, ActivityAction::Deleted));
    }

    protected static function logActivity(Model $model, ActivityAction $action): void
    {
        $changes = $action === ActivityAction::Updated ? static::changedValues($model) : [];

        // Simpan tanpa perubahan nyata (hanya updated_at, mis. touch()) tidak perlu dicatat
        if ($action === ActivityAction::Updated && $changes === []) {
            return;
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'subject_name' => static::activityName($model),
            'changes' => $changes ?: null,
            'old_values' => $changes ? static::originalValues($model, array_keys($changes)) : null,
            ...ActivityContextHelper::fromRequest(),
        ]);
    }

    /**
     * Isi baru untuk kolom yang berubah. Memakai getAttribute (bukan getChanges) agar kolom
     * JSON sudah berupa array, sama seperti isi lamanya. Kolom tersembunyi (mis. password) tidak disimpan.
     *
     * @return array<string, mixed>
     */
    protected static function changedValues(Model $model): array
    {
        $fields = array_diff(
            array_keys(Arr::except($model->getChanges(), ['updated_at'])),
            $model->getHidden(),
        );

        return collect($fields)
            ->mapWithKeys(fn (string $field) => [$field => $model->getAttribute($field)])
            ->all();
    }

    /**
     * Isi lama kolom-kolom tersebut. Pada event "updated", nilai lama masih tersedia lewat getOriginal.
     *
     * @param  array<int, string>  $fields
     * @return array<string, mixed>
     */
    protected static function originalValues(Model $model, array $fields): array
    {
        return collect($fields)
            ->mapWithKeys(fn (string $field) => [$field => $model->getOriginal($field)])
            ->all();
    }

    /** Nama disimpan saat dicatat agar data yang sudah dihapus tetap dikenali. Halaman tunggal (tanpa judul) cukup tampil lewat labelnya. */
    protected static function activityName(Model $model): ?string
    {
        $title = $model->getAttribute('title');

        return $title ? Str::limit((string) $title, 120) : null;
    }
}
