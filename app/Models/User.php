<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\PeranUser;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'wajib_ganti_password', 'terakhir_lihat_barang_at', 'terakhir_lihat_mutasi_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => PeranUser::class,
            'wajib_ganti_password' => 'boolean',
            'terakhir_lihat_barang_at' => 'datetime',
            'terakhir_lihat_mutasi_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === PeranUser::Admin;
    }

    public function isTeknisi(): bool
    {
        return $this->role === PeranUser::Teknisi;
    }

    public function isViewer(): bool
    {
        return $this->role === PeranUser::Viewer;
    }

    public function bisaKelolaData(): bool
    {
        return $this->role?->bisaKelolaData() ?? false;
    }

    public function bisaKelolaUser(): bool
    {
        return $this->role?->bisaKelolaUser() ?? false;
    }
}
