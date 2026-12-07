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
            self::Admin => 'bg-warning',
            self::Teknisi => 'bg-success',
            self::Viewer => 'bg-base-content/50',
        };
    }

    public function kelasBadge(): string
    {
        return match ($this) {
            self::Admin => 'peran-admin',
            self::Teknisi => 'peran-teknisi',
            self::Viewer => 'peran-viewer',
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
