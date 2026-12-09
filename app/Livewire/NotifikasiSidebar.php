<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\PermintaanResetPassword;
use Livewire\Attributes\On;
use Livewire\Component;

class NotifikasiSidebar extends Component
{
    #[On('notifikasi-dibaca')]
    public function segarkan(): void
    {
        // Trigger re-render setelah halaman dibuka atau reset diproses
    }

    public function render()
    {
        $user = auth()->user();

        $notifBarang = 0;
        $notifMutasi = 0;
        $notifPengguna = 0;

        if ($user?->bisaKelolaData()) {
            $notifBarang = Barang::query()
                ->whereNotNull('updated_at')
                ->where(fn ($q) => $q->whereNull('diubah_oleh')->orWhere('diubah_oleh', '!=', $user->id))
                ->when($user->terakhir_lihat_barang_at, fn ($q, $t) => $q->where('updated_at', '>', $t))
                ->count();

            $notifMutasi = MutasiStok::query()
                ->whereNotNull('updated_at')
                ->where(fn ($q) => $q->whereNull('diubah_oleh')->orWhere('diubah_oleh', '!=', $user->id))
                ->when($user->terakhir_lihat_mutasi_at, fn ($q, $t) => $q->where('updated_at', '>', $t))
                ->count();
        }

        if ($user?->bisaKelolaUser()) {
            $notifPengguna = PermintaanResetPassword::query()
                ->where('status', 'menunggu')
                ->count();
        }

        return view('livewire.notifikasi-sidebar', [
            'notifBarang' => $notifBarang,
            'notifMutasi' => $notifMutasi,
            'notifPengguna' => $notifPengguna,
        ]);
    }
}
