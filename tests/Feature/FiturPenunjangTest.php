<?php

namespace Tests\Feature;

use App\Enums\PeranUser;
use App\Exports\RekapStokExport;
use App\Livewire\LogHapusIndex;
use App\Livewire\MutasiIndex;
use App\Livewire\PenggunaIndex;
use App\Models\Barang;
use App\Models\LogHapus;
use App\Models\MutasiStok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class FiturPenunjangTest extends TestCase
{
    use RefreshDatabase;

    public function test_ekspor_excel_memiliki_baris_total(): void
    {
        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Konektor RJ45',
            'satuan' => 'pcs',
        ]);

        MutasiStok::create([
            'id_barang' => $barang->id,
            'jenis_mutasi' => 'Masuk',
            'jumlah' => 10,
            'tanggal' => '2026-12-01',
        ]);

        MutasiStok::create([
            'id_barang' => $barang->id,
            'jenis_mutasi' => 'Keluar',
            'jumlah' => 3,
            'tanggal' => '2026-12-02',
        ]);

        $export = new RekapStokExport(
            Carbon::parse('2026-12-01'),
            Carbon::parse('2026-12-31'),
        );

        $raw = Excel::raw($export, \Maatwebsite\Excel\Excel::XLSX);
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        file_put_contents($tmp, $raw);

        $sheet = IOFactory::load($tmp)->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);
        @unlink($tmp);

        $this->assertCount(3, $rows); // header + 1 barang + 1 TOTAL
        $this->assertSame('TOTAL', $rows[2][1]);
        $this->assertSame('10', (string) $rows[2][4]);
        $this->assertSame('3', (string) $rows[2][5]);
        $this->assertSame('7', (string) $rows[2][6]);
    }

    public function test_mutasi_mendukung_pencarian_reset_filter_dan_empty_state(): void
    {
        $teknisi = User::factory()->create(['role' => PeranUser::Teknisi]);
        $b1 = Barang::create(['kode_barang' => 'BRG-001', 'nama_barang' => 'Kabel UTP', 'satuan' => 'roll']);
        $b2 = Barang::create(['kode_barang' => 'BRG-002', 'nama_barang' => 'Konektor RJ45', 'satuan' => 'pcs']);

        MutasiStok::create([
            'id_barang' => $b1->id,
            'jenis_mutasi' => 'Masuk',
            'jumlah' => 5,
            'tanggal' => '2026-12-01',
            'keperluan' => 'Restok Lab A',
            'user_id' => $teknisi->id,
        ]);

        MutasiStok::create([
            'id_barang' => $b2->id,
            'jenis_mutasi' => 'Masuk',
            'jumlah' => 10,
            'tanggal' => '2026-12-02',
            'keperluan' => 'Cadangan Lab B',
            'user_id' => $teknisi->id,
        ]);

        Livewire::actingAs($teknisi)
            ->test(MutasiIndex::class)
            ->set('search', 'RJ45')
            ->assertSee('Cadangan Lab B')
            ->assertDontSee('Restok Lab A')
            ->set('search', 'Lab A')
            ->assertSee('Restok Lab A')
            ->assertDontSee('Cadangan Lab B')
            ->set('search', 'TidakAdaBarangXYZ')
            ->assertSee('Tidak ada mutasi yang cocok dengan filter.')
            ->call('resetFilter')
            ->assertSet('search', '')
            ->assertDispatched('reset-filter-mutasi')
            ->assertSee('Restok Lab A')
            ->assertSee('Cadangan Lab B');
    }

    public function test_log_hapus_mendukung_pencarian(): void
    {
        $admin = User::factory()->create(['name' => 'Dimas', 'role' => PeranUser::Admin]);

        LogHapus::catat('Barang', 99, [
            'kode_barang' => 'BRG-099',
            'nama_barang' => 'Mouse Rusak',
            'satuan' => 'pcs',
        ], $admin->id);

        Livewire::actingAs($admin)
            ->test(LogHapusIndex::class)
            ->set('search', 'Mouse Rusak')
            ->assertSee('Mouse Rusak')
            ->set('search', 'TidakKetemu999')
            ->assertSee('Tidak ada log penghapusan yang cocok dengan filter.');
    }

    public function test_modal_pengguna_tidak_memakai_select_bawaan_dan_tetap_berfungsi(): void
    {
        $admin = User::factory()->create(['role' => PeranUser::Admin]);

        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('bukaTambah')
            ->assertDontSee('<select', false)
            ->assertSee('dd-chevron')
            ->set('name', 'Astrid')
            ->set('email', 'astrid@inventralis.test')
            ->set('role', 'viewer')
            ->set('password', 'password123')
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'astrid@inventralis.test',
            'role' => 'viewer',
        ]);
    }
}
