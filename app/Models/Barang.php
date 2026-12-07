<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';
    public $timestamps = false;

    protected $fillable = ['kode_barang', 'nama_barang', 'satuan'];

    public function mutasi(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_barang');
    }
        /**
     * Kode berikutnya dari kode tertinggi yang pernah dipakai, termasuk yang sudah dihapus.
     * Celah dari barang yang dihapus tidak dipakai ulang.
     */
    public static function kodeBerikutnya(string $prefix = 'BHP-', int $lebar = 3): string
    {
        $kode = static::query()->pluck('kode_barang')->all();

        $kode = array_merge(
            $kode,
            LogHapus::where('jenis', 'Barang')->get()
                ->map(fn ($log) => $log->isi['kode_barang'] ?? null)
                ->filter()
                ->all()
        );

        $max = 0;
        $pola = '/^' . preg_quote($prefix, '/') . '(\d+)$/';

        foreach ($kode as $k) {
            if (preg_match($pola, (string) $k, $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        return $prefix . str_pad((string) ($max + 1), $lebar, '0', STR_PAD_LEFT);
    }
}