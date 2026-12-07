<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyStokSeeder extends Seeder
{
    private const PREFIX = '[DUMMY] ';

    public function run(): void
    {
        // Mencegah data dummy dobel jika seeder dijalankan ulang
        if (DB::table('mutasi_stok')->where('keperluan', 'like', '[DUMMY]%')->exists()) {
            $this->command->warn('Data dummy sudah ada, dilewati.');
            return;
        }

        DB::table('barang')->insertOrIgnore([
            ['kode_barang' => 'BHP-005', 'nama_barang' => 'Kabel HDMI 1.5 m', 'satuan' => 'pcs'],
            ['kode_barang' => 'BHP-006', 'nama_barang' => 'Mouse USB', 'satuan' => 'pcs'],
            ['kode_barang' => 'BHP-007', 'nama_barang' => 'Keyboard USB', 'satuan' => 'pcs'],
            ['kode_barang' => 'BHP-008', 'nama_barang' => 'Kertas HVS A4', 'satuan' => 'rim'],
            ['kode_barang' => 'BHP-009', 'nama_barang' => 'Tinta Printer Hitam', 'satuan' => 'botol'],
            ['kode_barang' => 'BHP-010', 'nama_barang' => 'Lakban Kertas 2 inch', 'satuan' => 'roll'],
            ['kode_barang' => 'BHP-011', 'nama_barang' => 'Cairan Pembersih Layar', 'satuan' => 'botol'],
            ['kode_barang' => 'BHP-012', 'nama_barang' => 'Kabel Power Stop Kontak', 'satuan' => 'pcs'],
        ]);

        $idPerKode = DB::table('barang')->pluck('id', 'kode_barang');

        // [kode, jenis, jumlah, tanggal, keperluan]
        $mutasi = [
            // Kabel HDMI
            ['BHP-005', 'Masuk', 15, '2026-09-02', 'Pengadaan awal'],
            ['BHP-005', 'Keluar', 4, '2026-09-18', 'Pemasangan proyektor Lab 2'],
            ['BHP-005', 'Keluar', 3, '2026-10-07', 'Penggantian kabel rusak Lab 1'],
            ['BHP-005', 'Masuk', 10, '2026-11-05', 'Pengadaan triwulan IV'],
            ['BHP-005', 'Keluar', 6, '2026-11-20', 'Presentasi kelas'],

            // Mouse USB
            ['BHP-006', 'Masuk', 20, '2026-09-02', 'Pengadaan awal'],
            ['BHP-006', 'Keluar', 5, '2026-09-25', 'Pengganti mouse rusak'],
            ['BHP-006', 'Keluar', 4, '2026-10-12', 'Pengganti mouse Lab 3'],
            ['BHP-006', 'Keluar', 2, '2026-11-03', 'Kelas praktikum'],

            // Keyboard USB
            ['BHP-007', 'Masuk', 12, '2026-09-02', 'Pengadaan awal'],
            ['BHP-007', 'Keluar', 2, '2026-10-05', 'Penggantian keyboard rusak'],
            ['BHP-007', 'Keluar', 1, '2026-11-12', 'Pengganti keyboard admin'],

            // Kertas HVS A4
            ['BHP-008', 'Masuk', 30, '2026-09-01', 'Pengadaan awal'],
            ['BHP-008', 'Keluar', 6, '2026-09-30', 'Cetak modul praktikum'],
            ['BHP-008', 'Keluar', 7, '2026-10-31', 'Cetak modul praktikum'],
            ['BHP-008', 'Masuk', 20, '2026-11-28', 'Pengadaan triwulan IV'],
            ['BHP-008', 'Keluar', 8, '2026-11-29', 'Cetak soal ujian'],

            // Tinta Printer
            ['BHP-009', 'Masuk', 6, '2026-09-02', 'Pengadaan awal'],
            ['BHP-009', 'Keluar', 1, '2026-10-08', 'Isi ulang printer admin'],
            ['BHP-009', 'Masuk', 4, '2026-11-01', 'Pengadaan triwulan IV'],
            ['BHP-009', 'Keluar', 2, '2026-11-10', 'Isi ulang printer lab'],

            // Lakban
            ['BHP-010', 'Masuk', 8, '2026-09-03', 'Pengadaan awal'],
            ['BHP-010', 'Keluar', 2, '2026-09-22', 'Pemasangan label kabel'],
            ['BHP-010', 'Keluar', 1, '2026-10-20', 'Pemasangan label kabel'],
            ['BHP-010', 'Keluar', 2, '2026-11-15', 'Label rak penyimpanan'],

            // Cairan Pembersih Layar
            ['BHP-011', 'Masuk', 10, '2026-09-04', 'Pengadaan awal'],
            ['BHP-011', 'Keluar', 2, '2026-10-15', 'Pembersihan layar monitor'],
            ['BHP-011', 'Keluar', 3, '2026-11-18', 'Pembersihan layar monitor'],

            // Kabel Power
            ['BHP-012', 'Masuk', 10, '2026-09-02', 'Pengadaan awal'],
            ['BHP-012', 'Keluar', 3, '2026-09-27', 'Pemasangan power Lab 2'],
            ['BHP-012', 'Keluar', 2, '2026-11-08', 'Pemasangan power Lab 3'],
            ['BHP-012', 'Masuk', 5, '2026-11-25', 'Pengadaan triwulan IV'],
        ];

        $baris = array_map(fn ($m) => [
            'id_barang' => $idPerKode[$m[0]],
            'jenis_mutasi' => $m[1],
            'jumlah' => $m[2],
            'tanggal' => $m[3],
            'keperluan' => self::PREFIX . $m[4],
            'user_id' => null,
        ], $mutasi);

        DB::table('mutasi_stok')->insert($baris);

        $this->command->info('Data dummy berhasil ditambahkan.');
    }
}