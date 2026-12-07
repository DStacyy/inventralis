<?php

namespace App\Exports;

use App\Services\StokService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RekapStokExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    private ?Collection $data = null;

    public function __construct(
        private Carbon $dari,
        private Carbon $sampai,
    ) {}

    public function collection(): Collection
    {
        return $this->data ??= app(StokService::class)->rekapRentang($this->dari, $this->sampai);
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

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rows = $this->collection();
                $barisTotal = $rows->count() + 2;

                $sheet->setCellValue("B{$barisTotal}", 'TOTAL');
                $sheet->setCellValue("D{$barisTotal}", (string) $rows->sum('stok_awal'));
                $sheet->setCellValue("E{$barisTotal}", (string) $rows->sum('masuk'));
                $sheet->setCellValue("F{$barisTotal}", (string) $rows->sum('keluar'));
                $sheet->setCellValue("G{$barisTotal}", (string) $rows->sum('sisa_akhir'));

                $sheet->getStyle("A1:G1")->getFont()->setBold(true);
                $sheet->getStyle("A{$barisTotal}:G{$barisTotal}")->applyFromArray([
                    'font' => ['bold' => true],
                    'borders' => [
                        'top' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);
            },
        ];
    }
}