<?php

namespace App\Enums;

enum PeranUser: string
{
    case Admin = 'admin';
    case Teknisi = 'teknisi';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Teknisi => 'Teknisi',
            self::Viewer => 'Viewer',
        };
    }

    public function warnaTitik(): string
    {
        return match ($this) {
            self::Admin => 'bg-amber-400',
            self::Teknisi => 'bg-emerald-400',
            self::Viewer => 'bg-slate-400',
        };
    }

    public function bisaKelolaData(): bool
    {
        return $this === self::Admin || $this === self::Teknisi;
    }

    public function bisaKelolaUser(): bool
    {
        return $this === self::Admin;
    }
}
