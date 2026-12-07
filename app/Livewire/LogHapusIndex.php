<?php

namespace App\Livewire;

use App\Models\LogHapus;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class LogHapusIndex extends Component
{
    use WithPagination;

    public string $jenis = '';
    public string $search = '';

    public function updatedJenis(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $driver = DB::connection()->getDriverName();
        $isiExpr = match ($driver) {
            'pgsql' => 'LOWER(isi::text)',
            'mysql', 'mariadb' => 'LOWER(CAST(isi AS CHAR))',
            default => 'LOWER(isi)',
        };

        $log = LogHapus::with('penghapus')
            ->when($this->jenis, fn ($q) => $q->where('jenis', $this->jenis))
            ->when($this->search, function ($q) use ($isiExpr) {
                $term = '%' . mb_strtolower($this->search) . '%';
                $q->where(function ($q2) use ($term, $isiExpr) {
                    $q2->whereRaw("{$isiExpr} LIKE ?", [$term])
                        ->orWhereHas('penghapus', fn ($qp) => $qp->whereRaw('LOWER(name) LIKE ?', [$term]));
                });
            })
            ->orderByDesc('dihapus_pada')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.log-hapus-index', ['log' => $log])
            ->layout('components.layouts.app', ['title' => 'Log penghapusan']);
    }
}