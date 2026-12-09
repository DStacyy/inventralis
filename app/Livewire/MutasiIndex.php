<?php

namespace App\Livewire;

use App\Http\Requests\MutasiRequest;
use App\Models\Barang;
use App\Models\MutasiStok;
use App\Services\StokService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class MutasiIndex extends Component
{
    use WithPagination;

    // Filter
    public string $search = '';
    public string $filterJenis = '';
    public ?int $filterBarang = null;
    public string $filterDari = '';
    public string $filterSampai = '';

    // Form
    public bool $showForm = false;
    public ?int $mutasiId = null;
    public ?int $id_barang = null;
    public string $jenis_mutasi = 'Masuk';
    public ?int $jumlah = null;
    public string $tanggal = '';
    public string $keperluan = '';

    // Hapus & pesan
    public ?int $confirmDeleteId = null;
    public string $pesan = '';
    public string $pesanTipe = 'sukses';

    public function mount(): void
    {
        $user = auth()->user();
        if ($user?->bisaKelolaData()) {
            $user->forceFill(['terakhir_lihat_mutasi_at' => now()])->saveQuietly();
            $this->dispatch('notifikasi-dibaca');
        }
    }

    public function updated($property): void
    {
        if ($property === 'search' || str_starts_with($property, 'filter')) {
            $this->resetPage();
        }
    }

    public function resetFilter(): void
    {
        $this->reset(['search', 'filterJenis', 'filterBarang', 'filterDari', 'filterSampai']);
        $this->resetPage();
        $this->dispatch('reset-filter-mutasi');
    }

    public function bukaTambah(): void
    {
        $this->otorisasiKelola();
        $this->resetForm();
        $this->tanggal = now()->toDateString();
        $this->showForm = true;
    }

    public function bukaUbah(int $id): void
    {
        $this->otorisasiKelola();
        $m = MutasiStok::findOrFail($id);

        $this->mutasiId = $m->id;
        $this->id_barang = $m->id_barang;
        $this->jenis_mutasi = $m->jenis_mutasi;
        $this->jumlah = $m->jumlah;
        $this->tanggal = $m->tanggal->toDateString();
        $this->keperluan = $m->keperluan ?? '';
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
        $req = new MutasiRequest();
        $this->validate($req->rules(), $req->messages());

        $data = [
            'id_barang' => $this->id_barang,
            'jenis_mutasi' => $this->jenis_mutasi,
            'jumlah' => $this->jumlah,
            'tanggal' => $this->tanggal,
            'keperluan' => $this->keperluan ?: null,
        ];

        $stok = app(StokService::class);

        try {
            if ($this->mutasiId) {
                $stok->ubahMutasi(MutasiStok::findOrFail($this->mutasiId), $data);
                $this->setPesan('Mutasi berhasil diubah.');
            } else {
                $stok->catatMutasi($data, auth()->id());
                $this->setPesan('Mutasi berhasil dicatat.');
            }
        } catch (ValidationException $e) {
            $this->setErrorBag($e->errors());
            return;
        }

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
        $m = MutasiStok::findOrFail($this->confirmDeleteId);
        $this->confirmDeleteId = null;

        try {
            app(StokService::class)->hapusMutasi($m, auth()->id());
            $this->setPesan('Mutasi berhasil dihapus.');
        } catch (ValidationException $e) {
            $this->setPesan($e->validator->errors()->first(), 'error');
        }
    }

    private function otorisasiKelola(): void
    {
        abort_unless(auth()->user()?->bisaKelolaData(), 403);
    }

    private function resetForm(): void
    {
        $this->reset(['mutasiId', 'id_barang', 'jumlah', 'tanggal', 'keperluan']);
        $this->jenis_mutasi = 'Masuk';
        $this->resetValidation();
    }

    private function setPesan(string $pesan, string $tipe = 'sukses'): void
    {
        $this->pesan = $pesan;
        $this->pesanTipe = $tipe;
    }

    public function render()
    {
        $mutasi = MutasiStok::with(['barang', 'user'])
            ->when($this->search, function ($q) {
                $term = '%' . mb_strtolower($this->search) . '%';
                $q->where(function ($q2) use ($term) {
                    $q2->whereRaw("LOWER(COALESCE(keperluan, '')) LIKE ?", [$term])
                        ->orWhereHas('barang', function ($qb) use ($term) {
                            $qb->where(function ($qc) use ($term) {
                                $qc->whereRaw('LOWER(kode_barang) LIKE ?', [$term])
                                    ->orWhereRaw('LOWER(nama_barang) LIKE ?', [$term]);
                            });
                        });
                });
            })
            ->when($this->filterJenis, fn ($q) => $q->where('jenis_mutasi', $this->filterJenis))
            ->when($this->filterBarang, fn ($q) => $q->where('id_barang', $this->filterBarang))
            ->when($this->filterDari, fn ($q) => $q->whereDate('tanggal', '>=', $this->filterDari))
            ->when($this->filterSampai, fn ($q) => $q->whereDate('tanggal', '<=', $this->filterSampai))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10);

        $barangTerpilih = $this->id_barang ? Barang::find($this->id_barang) : null;
        $sisaTerpilih = $barangTerpilih
            ? app(StokService::class)->sisaTanpa($barangTerpilih->id, $this->mutasiId)
            : null;

        $adaFilter = $this->search !== ''
            || $this->filterJenis !== ''
            || $this->filterBarang !== null
            || $this->filterDari !== ''
            || $this->filterSampai !== '';

        return view('livewire.mutasi-index', [
            'mutasi' => $mutasi,
            'daftarBarang' => Barang::orderBy('kode_barang')->get(),
            'sisaTerpilih' => $sisaTerpilih,
            'satuanTerpilih' => $barangTerpilih?->satuan,
            'adaFilter' => $adaFilter,
        ])->layout('components.layouts.app', ['title' => 'Mutasi Stok']);
    }
}