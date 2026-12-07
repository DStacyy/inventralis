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
}