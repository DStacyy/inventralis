<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('barang')->insertOrIgnore([
            ['kode_barang' => 'BHP-001', 'nama_barang' => 'Konektor RJ45 Cat6', 'satuan' => 'pcs'],
            ['kode_barang' => 'BHP-002', 'nama_barang' => 'Kabel UTP Cat6 (roll)', 'satuan' => 'roll'],
            ['kode_barang' => 'BHP-003', 'nama_barang' => 'Spidol Whiteboard Hitam', 'satuan' => 'pcs'],
        ]);

        $idRj45 = DB::table('barang')->where('kode_barang', 'BHP-001')->value('id');
        $idKabel = DB::table('barang')->where('kode_barang', 'BHP-002')->value('id');
        $idSpidol = DB::table('barang')->where('kode_barang', 'BHP-003')->value('id');

        // Contoh mutasi awal, supaya perhitungan stok di modul 4 bisa langsung diuji
        DB::table('mutasi_stok')->insert([
            ['id_barang' => $idRj45,  'jenis_mutasi' => 'Masuk',  'jumlah' => 100, 'tanggal' => '2026-11-01', 'keperluan' => 'Stok awal', 'user_id' => null],
            ['id_barang' => $idRj45,  'jenis_mutasi' => 'Keluar', 'jumlah' => 20,  'tanggal' => '2026-11-10', 'keperluan' => 'Pemasangan kabel jaringan Lab 1', 'user_id' => null],
            ['id_barang' => $idKabel, 'jenis_mutasi' => 'Masuk',  'jumlah' => 5,   'tanggal' => '2026-11-01', 'keperluan' => 'Stok awal', 'user_id' => null],
            ['id_barang' => $idSpidol,'jenis_mutasi' => 'Masuk',  'jumlah' => 12,  'tanggal' => '2026-11-01', 'keperluan' => 'Stok awal', 'user_id' => null],
            ['id_barang' => $idSpidol,'jenis_mutasi' => 'Keluar', 'jumlah' => 3,   'tanggal' => '2026-11-15', 'keperluan' => 'Kelas praktikum', 'user_id' => null],
        ]);
    }
}