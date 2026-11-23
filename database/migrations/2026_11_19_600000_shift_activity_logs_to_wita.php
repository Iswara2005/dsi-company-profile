<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Zona waktu aplikasi dipindah dari UTC ke Asia/Makassar (WITA, UTC+8).
 * Riwayat lama tersimpan dalam jam UTC, jadi digeser +8 jam sekali saja agar sama dengan jam sekarang.
 */
return new class extends Migration
{
    private const OFFSET_HOURS = 8;

    public function up(): void
    {
        $this->shift(self::OFFSET_HOURS);
    }

    public function down(): void
    {
        $this->shift(-self::OFFSET_HOURS);
    }

    private function shift(int $hours): void
    {
        DB::table('activity_logs')->orderBy('id')->each(function (object $row) use ($hours) {
            DB::table('activity_logs')->where('id', $row->id)->update([
                'created_at' => $this->move($row->created_at, $hours),
                'updated_at' => $this->move($row->updated_at, $hours),
            ]);
        });
    }

    private function move(?string $value, int $hours): ?string
    {
        return $value === null
            ? null
            : Carbon::parse($value, 'UTC')->addHours($hours)->format('Y-m-d H:i:s');
    }
};
