<?php

namespace App\Livewire;

use App\Models\LogHapus;
use Livewire\Component;
use Livewire\WithPagination;

class LogHapusIndex extends Component
{
    use WithPagination;

    public string $jenis = '';

    public function updatedJenis(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $log = LogHapus::with('penghapus')
            ->when($this->jenis, fn ($q) => $q->where('jenis', $this->jenis))
            ->orderByDesc('dihapus_pada')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.log-hapus-index', ['log' => $log])
            ->layout('components.layouts.app', ['title' => 'Log penghapusan']);
    }
}