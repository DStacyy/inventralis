<?php

namespace Tests\Feature;

use App\Enums\PeranUser;
use App\Livewire\BarangIndex;
use App\Livewire\MutasiIndex;
use App\Livewire\PenggunaIndex;
use App\Models\Barang;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PeranPenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_akun_sesuai_peran(): void
    {
        $this->seed(UserSeeder::class);

        $this->assertDatabaseHas('users', ['name' => 'Dimas', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['name' => 'Idris', 'role' => 'teknisi']);
        $this->assertDatabaseHas('users', ['name' => 'Zuhan', 'role' => 'teknisi']);
        $this->assertDatabaseHas('users', ['name' => 'Faisal', 'role' => 'viewer']);
    }

    public function test_halaman_kelola_pengguna_hanya_untuk_admin(): void
    {
        $admin = User::factory()->create(['role' => PeranUser::Admin]);
        $teknisi = User::factory()->create(['role' => PeranUser::Teknisi]);
        $viewer = User::factory()->create(['role' => PeranUser::Viewer]);

        $this->actingAs($admin)->get(route('pengguna.index'))->assertOk()->assertSee('Admin');
        $this->actingAs($teknisi)->get(route('pengguna.index'))->assertForbidden();
        $this->actingAs($viewer)->get(route('pengguna.index'))->assertForbidden();
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_pengguna(): void
    {
        $admin = User::factory()->create(['role' => PeranUser::Admin]);

        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('bukaTambah')
            ->set('name', 'Budi')
            ->set('email', 'budi@inventralis.test')
            ->set('role', 'viewer')
            ->set('password', 'password123')
            ->call('simpan')
            ->assertHasNoErrors();

        $budi = User::where('email', 'budi@inventralis.test')->firstOrFail();
        $this->assertSame(PeranUser::Viewer, $budi->role);

        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('bukaUbah', $budi->id)
            ->set('role', 'teknisi')
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertSame(PeranUser::Teknisi, $budi->fresh()->role);

        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('konfirmasiHapus', $budi->id)
            ->call('hapus');

        $this->assertDatabaseMissing('users', ['id' => $budi->id]);
    }

    public function test_admin_tidak_bisa_menghapus_diri_sendiri_atau_menurunkan_admin_terakhir(): void
    {
        $admin = User::factory()->create(['role' => PeranUser::Admin]);

        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('bukaUbah', $admin->id)
            ->set('role', 'teknisi')
            ->call('simpan')
            ->assertHasErrors(['role']);

        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('konfirmasiHapus', $admin->id)
            ->call('hapus');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_viewer_hanya_read_only_pada_barang_dan_mutasi(): void
    {
        $viewer = User::factory()->create(['role' => PeranUser::Viewer]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Kabel UTP',
            'satuan' => 'meter',
        ]);

        $this->actingAs($viewer)->get(route('beranda'))->assertOk()->assertSee('Viewer');
        $this->actingAs($viewer)->get(route('barang.index'))->assertOk()->assertDontSee('+ Tambah barang');
        $this->actingAs($viewer)->get(route('mutasi.index'))->assertOk()->assertDontSee('+ Catat mutasi');

        Livewire::actingAs($viewer)
            ->test(BarangIndex::class)
            ->call('bukaTambah')
            ->assertForbidden();

        Livewire::actingAs($viewer)
            ->test(BarangIndex::class)
            ->call('bukaUbah', $barang->id)
            ->assertForbidden();

        Livewire::actingAs($viewer)
            ->test(MutasiIndex::class)
            ->call('bukaTambah')
            ->assertForbidden();
    }
}
