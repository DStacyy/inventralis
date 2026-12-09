<?php

namespace App\Livewire;

use App\Http\Requests\BarangRequest;
use App\Models\Barang;
use App\Services\StokService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LogHapus;

class BarangIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;
    public ?int $barangId = null;
    public string $kode_barang = '';
    public string $nama_barang = '';
    public string $satuan = '';

    // Hanya dipakai saat menambah barang baru
    public ?int $stok_awal = null;
    public string $tanggal_awal = '';

    public ?int $confirmDeleteId = null;

    public string $pesan = '';
    public string $pesanTipe = 'sukses';

    public function mount(): void
    {
        $user = auth()->user();
        if ($user?->bisaKelolaData()) {
            $user->forceFill(['terakhir_lihat_barang_at' => now()])->saveQuietly();
            $this->dispatch('notifikasi-dibaca');
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function bukaTambah(): void
    {
        $this->otorisasiKelola();
        $this->resetForm();
        $this->kode_barang = Barang::kodeBerikutnya();
        $this->tanggal_awal = now()->toDateString();
        $this->showForm = true;
    }

    public function bukaUbah(int $id): void
    {
        $this->otorisasiKelola();
        $this->resetForm();

        $barang = Barang::findOrFail($id);

        $this->barangId = $barang->id;
        $this->kode_barang = $barang->kode_barang;
        $this->nama_barang = $barang->nama_barang;
        $this->satuan = $barang->satuan;
        $this->showForm = true;
    }

    public function tutupForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    public function simpan(): void
    {
        $this->otorisasiKelola();
        $isBaru = !$this->barangId;

        $rules = BarangRequest::rulesFor($this->barangId);
        if ($isBaru) {
            $rules = array_merge($rules, BarangRequest::rulesStokAwal());
        }

        $this->validate($rules, (new BarangRequest())->messages());

        $data = [
            'kode_barang' => $this->kode_barang,
            'nama_barang' => $this->nama_barang,
            'satuan' => $this->satuan,
            'diubah_oleh' => auth()->id(),
        ];

        if (!$isBaru) {
            Barang::findOrFail($this->barangId)->update($data);
            $this->setPesan('Data barang berhasil diubah.');
            $this->tutupForm();
            return;
        }

        // Barang dan stok awal disimpan dalam satu transaksi:
        // jika salah satu gagal, keduanya dibatalkan.
        $stok = $this->stok_awal;
        $tanggal = $this->tanggal_awal;

        DB::transaction(function () use ($data, $stok, $tanggal) {
            $barang = Barang::create($data);

            if ($stok) {
                app(StokService::class)->catatMutasi([
                    'id_barang' => $barang->id,
                    'jenis_mutasi' => 'Masuk',
                    'jumlah' => $stok,
                    'tanggal' => $tanggal,
                    'keperluan' => 'Stok awal',
                ], auth()->id());
            }
        });

        $this->setPesan(
            $stok
            ? "Barang baru ditambahkan dengan stok awal {$stok} {$data['satuan']}."
            : 'Barang baru berhasil ditambahkan.'
        );

        $this->tutupForm();
    }

    public function konfirmasiHapus(int $id): void
    {
        $this->otorisasiKelola();
        $this->confirmDeleteId = $id;
    }

    public function batalHapus(): void
    {
        $this->confirmDeleteId = null;
    }

    public function hapus(): void
    {
        $this->otorisasiKelola();
        $barang = Barang::findOrFail($this->confirmDeleteId);
        $this->confirmDeleteId = null;

        if ($barang->mutasi()->exists()) {
            $this->setPesan("Barang \"{$barang->nama_barang}\" tidak bisa dihapus karena sudah punya riwayat mutasi.", 'error');
            return;
        }

        DB::transaction(function () use ($barang) {
            LogHapus::catat('Barang', $barang->id, [
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'satuan' => $barang->satuan,
            ], auth()->id());

            $barang->delete();
        });

        $this->setPesan("Barang \"{$barang->nama_barang}\" berhasil dihapus.");
    }

    private function otorisasiKelola(): void
    {
        abort_unless(auth()->user()?->bisaKelolaData(), 403);
    }

    private function resetForm(): void
    {
        $this->reset(['barangId', 'kode_barang', 'nama_barang', 'satuan', 'stok_awal', 'tanggal_awal']);
        $this->resetValidation();
    }

    private function setPesan(string $pesan, string $tipe = 'sukses'): void
    {
        $this->pesan = $pesan;
        $this->pesanTipe = $tipe;
    }

    public function render()
    {
        $barang = Barang::query()
            ->when($this->search, function ($q) {
                $q->where(function ($q2) {
                    $q2->whereRaw('LOWER(kode_barang) LIKE ?', ['%' . mb_strtolower($this->search) . '%'])
                        ->orWhereRaw('LOWER(nama_barang) LIKE ?', ['%' . mb_strtolower($this->search) . '%']);
                });
            })
            ->orderBy('kode_barang')
            ->paginate(10);

        // Satu query untuk semua barang di halaman ini
        $sisa = app(StokService::class)
            ->sisaUntuk($barang->getCollection()->pluck('id')->all());

        return view('livewire.barang-index', [
            'barang' => $barang,
            'sisa' => $sisa,
        ])->layout('components.layouts.app', ['title' => 'Master Barang']);
    }
}