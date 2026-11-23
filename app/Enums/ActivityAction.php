<?php

namespace App\Enums;

enum ActivityAction: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case Login = 'login';
    case Logout = 'logout';

    /** Kata kerja untuk kalimat riwayat: "{Label} {data}", mis. "Mengubah layanan Web". */
    public function label(): string
    {
        return match ($this) {
            self::Created => 'menambah',
            self::Updated => 'mengubah',
            self::Deleted => 'menghapus',
            self::Login => 'masuk ke',
            self::Logout => 'keluar dari',
        };
    }

    /** Varian <x-ui.badge> untuk tiap aksi. */
    public function badge(): string
    {
        return match ($this) {
            self::Created, self::Login => 'success',
            self::Updated => 'warning',
            self::Deleted => 'danger',
            self::Logout => 'neutral',
        };
    }

    /** Teks badge dan tab filter. */
    public function title(): string
    {
        return match ($this) {
            self::Created => 'Menambah',
            self::Updated => 'Mengubah',
            self::Deleted => 'Menghapus',
            self::Login => 'Masuk',
            self::Logout => 'Keluar',
        };
    }

    /** Nama icon di <x-ui.icon> untuk badge. */
    public function icon(): string
    {
        return match ($this) {
            self::Created => 'plus',
            self::Updated => 'pencil',
            self::Deleted => 'x-mark',
            self::Login => 'check-circle',
            self::Logout => 'logout',
        };
    }

    /** Aksi login/logout (bukan perubahan data). */
    public function isAuth(): bool
    {
        return in_array($this, [self::Login, self::Logout], true);
    }

    /**
     * Pilihan tab filter riwayat: [nilai => judul].
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $action) => [$action->value => $action->title()])
            ->all();
    }
}
