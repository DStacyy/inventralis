<?php

namespace Tests\Feature;

use App\Enums\PeranUser;
use App\Livewire\BarangIndex;
use App\Livewire\MutasiIndex;
use App\Livewire\NotifikasiSidebar;
use App\Livewire\PenggunaIndex;
use App\Livewire\ProfilSaya;
use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\PermintaanResetPassword;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AkunDanNotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_peran_bisa_kelola_profil_dan_ganti_sandi_sendiri(): void
    {
        $teknisi = User::factory()->create([
            'name' => 'Teknisi Awal',
            'email' => 'teknisi@inventralis.test',
            'password' => 'sandiLama123',
            'role' => PeranUser::Teknisi,
        ]);

        $this->actingAs($teknisi)->get('/profil')->assertOk();

        Livewire::actingAs($teknisi)
            ->test(ProfilSaya::class)
            ->set('name', 'Teknisi Baru')
            ->set('email', 'teknisi.baru@inventralis.test')
            ->call('simpanProfil')
            ->assertHasNoErrors();

        $teknisi->refresh();
        $this->assertSame('Teknisi Baru', $teknisi->name);
        $this->assertSame('teknisi.baru@inventralis.test', $teknisi->email);

        // Salah sandi lama ditolak
        Livewire::actingAs($teknisi)
            ->test(ProfilSaya::class)
            ->set('current_password', 'salah12345')
            ->set('password', 'sandiBaru123')
            ->set('password_confirmation', 'sandiBaru123')
            ->call('simpanPassword')
            ->assertHasErrors('current_password');

        // Sandi lama benar -> berhasil
        Livewire::actingAs($teknisi)
            ->test(ProfilSaya::class)
            ->set('current_password', 'sandiLama123')
            ->set('password', 'sandiBaru123')
            ->set('password_confirmation', 'sandiBaru123')
            ->call('simpanPassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('sandiBaru123', $teknisi->fresh()->password));
    }

    public function test_alur_lupa_password_sampai_wajib_ganti_sandi(): void
    {
        $admin = User::factory()->create(['role' => PeranUser::Admin]);
        $viewer = User::factory()->create([
            'name' => 'Faisal Viewer',
            'email' => 'faisal@inventralis.test',
            'role' => PeranUser::Viewer,
        ]);

        // Ajukan lupa password di halaman login
        $this->get('/lupa-password')->assertOk();

        $this->post('/lupa-password', [
            'email' => 'faisal@inventralis.test',
            'catatan' => 'Lupa setelah ganti HP',
        ])->assertRedirect();

        $this->assertDatabaseHas('permintaan_reset_password', [
            'user_id' => $viewer->id,
            'status' => 'menunggu',
            'catatan' => 'Lupa setelah ganti HP',
        ]);

        // Admin melihat badge angka 1 di Kelola Pengguna
        Livewire::actingAs($admin)
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifPengguna', 1);

        // Admin memproses reset password
        Livewire::actingAs($admin)
            ->test(PenggunaIndex::class)
            ->call('bukaResetPassword', $viewer->id)
            ->set('resetPasswordBaru', 'Sementara99')
            ->set('resetWajibGanti', true)
            ->call('simpanResetPassword')
            ->assertHasNoErrors();

        $viewer->refresh();
        $this->assertTrue(Hash::check('Sementara99', $viewer->password));
        $this->assertTrue($viewer->wajib_ganti_password);

        $this->assertDatabaseHas('permintaan_reset_password', [
            'user_id' => $viewer->id,
            'status' => 'selesai',
            'diproses_oleh' => $admin->id,
        ]);

        // Badge pengguna kembali 0
        Livewire::actingAs($admin)
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifPengguna', 0);

        // Saat viewer akses beranda, diarahkan paksa ke /profil sampai ganti sandi
        $this->actingAs($viewer)->get('/')->assertRedirect('/profil');

        Livewire::actingAs($viewer)
            ->test(ProfilSaya::class)
            ->set('current_password', 'Sementara99')
            ->set('password', 'SandiPribadi99')
            ->set('password_confirmation', 'SandiPribadi99')
            ->call('simpanPassword')
            ->assertHasNoErrors();

        $this->assertFalse($viewer->fresh()->wajib_ganti_password);
        $this->actingAs($viewer->fresh())->get('/')->assertOk();
    }

    public function test_badge_notifikasi_barang_dan_mutasi_untuk_admin_dan_teknisi_saja(): void
    {
        $admin = User::factory()->create(['role' => PeranUser::Admin]);
        $teknisi = User::factory()->create(['role' => PeranUser::Teknisi]);
        $viewer = User::factory()->create(['role' => PeranUser::Viewer]);

        // Teknisi menambah barang + stok awal
        Livewire::actingAs($teknisi)
            ->test(BarangIndex::class)
            ->set('kode_barang', 'BHP-001')
            ->set('nama_barang', 'Konektor RJ45')
            ->set('satuan', 'pcs')
            ->set('stok_awal', 10)
            ->set('tanggal_awal', now()->toDateString())
            ->call('simpan')
            ->assertHasNoErrors();

        $barang = Barang::firstOrFail();

        // Admin menambah mutasi baru
        Livewire::actingAs($admin)
            ->test(MutasiIndex::class)
            ->set('id_barang', $barang->id)
            ->set('jenis_mutasi', 'Keluar')
            ->set('jumlah', 2)
            ->set('tanggal', now()->toDateString())
            ->call('simpan')
            ->assertHasNoErrors();

        // Admin melihat notif barang (dari teknisi), bukan notif mutasi miliknya sendiri
        Livewire::actingAs($admin)
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifBarang', 1)
            ->assertViewHas('notifMutasi', 0);

        // Teknisi melihat notif mutasi (dari admin), bukan notif barang miliknya sendiri
        Livewire::actingAs($teknisi)
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifBarang', 0)
            ->assertViewHas('notifMutasi', 1);

        // Viewer tidak melihat badge notifikasi apa pun
        Livewire::actingAs($viewer)
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifBarang', 0)
            ->assertViewHas('notifMutasi', 0)
            ->assertViewHas('notifPengguna', 0);

        // Saat Admin membuka /barang, notif barang menjadi 0
        Livewire::actingAs($admin)->test(BarangIndex::class);
        Livewire::actingAs($admin->fresh())
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifBarang', 0);

        // Saat Teknisi membuka /mutasi, notif mutasi menjadi 0
        Livewire::actingAs($teknisi)->test(MutasiIndex::class);
        Livewire::actingAs($teknisi->fresh())
            ->test(NotifikasiSidebar::class)
            ->assertViewHas('notifMutasi', 0);

        $this->assertSame(2, MutasiStok::count());
    }
}
