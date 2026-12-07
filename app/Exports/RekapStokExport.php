<?php

namespace App\Exports;

use App\Services\StokService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapStokExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(
        private Carbon $dari,
        private Carbon $sampai,
    ) {}

    public function collection(): Collection
    {
        return app(StokService::class)->rekapRentang($this->dari, $this->sampai);
    }

    public function headings(): array
    {
        return ['Kode', 'Nama Barang', 'Satuan', 'Stok Awal', 'Masuk', 'Keluar', 'Sisa Akhir'];
    }

    public function map($barang): array
    {
        return [
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->satuan,
            (string) $barang->stok_awal,
            (string) $barang->masuk,
            (string) $barang->keluar,
            (string) $barang->sisa_akhir,
        ];
    }

    public function title(): string
    {
        $bulanPenuh = $this->dari->day === 1
            && $this->dari->isSameMonth($this->sampai)
            && $this->sampai->isSameDay($this->dari->copy()->endOfMonth());

        return $bulanPenuh
            ? $this->dari->format('Y-m')
            : $this->dari->format('Y-m-d') . ' s.d. ' . $this->sampai->format('Y-m-d');
    }
}