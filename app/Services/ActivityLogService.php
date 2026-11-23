<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ActivityLogService
{
    public function paginate(?string $action = null, int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::with('user')
            ->when($action, fn (Builder $query, string $action) => $query->where('action', $action))
            ->latest()
            ->latest('id')
            ->paginate($perPage);
    }

    /**
     * Jumlah aktivitas per jenis untuk angka di tab. Kunci 'all' = total semua jenis.
     *
     * @return array<string, int>
     */
    public function actionCounts(): array
    {
        $counts = ActivityLog::query()
            ->selectRaw('action, count(*) as total')
            ->groupBy('action')
            ->pluck('total', 'action')
            ->map(fn ($total) => (int) $total);

        return ['all' => $counts->sum(), ...$counts->all()];
    }

    /**
     * Kelompokkan log per hari, kuncinya teks tanggal, mis. "Kamis, 19 November 2026".
     *
     * @param  Collection<int, ActivityLog>  $logs
     * @return Collection<string, Collection<int, ActivityLog>>
     */
    public function groupByDay(Collection $logs): Collection
    {
        return $logs->groupBy(fn (ActivityLog $log) => $log->created_at->locale('id')->translatedFormat('l, d F Y'));
    }
}
