<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogHapus extends Model
{
    protected $table = 'log_hapus';
    public $timestamps = false;

    protected $fillable = ['jenis', 'data_id', 'isi', 'dihapus_oleh', 'dihapus_pada'];

    protected function casts(): array
    {
        return [
            'isi' => 'array',
            'dihapus_pada' => 'datetime',
        ];
    }

    public function penghapus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dihapus_oleh');
    }

    /**
     * Menyimpan salinan data sebelum dihapus.
     */
    public static function catat(string $jenis, int $dataId, array $isi, ?int $userId): void
    {
        static::create([
            'jenis' => $jenis,
            'data_id' => $dataId,
            'isi' => $isi,
            'dihapus_oleh' => $userId,
            'dihapus_pada' => now(),
        ]);
    }
}