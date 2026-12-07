<?php

namespace App\Http\Controllers;

use App\Exports\RekapStokExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\StokService;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    public function unduh(Request $request)
    {
        $data = $request->validate([
            'tahun' => ['nullable', 'required_without:dari', 'integer', 'between:2000,' . now()->year],
            'bulan' => ['nullable', 'required_without:dari', 'integer', 'between:1,12'],
            'dari' => ['nullable', 'required_with:sampai', 'date', 'before_or_equal:today'],
            'sampai' => ['nullable', 'required_with:dari', 'date', 'after_or_equal:dari', 'before_or_equal:today'],
        ]);

        if (! empty($data['dari'])) {
            $dari = Carbon::parse($data['dari'])->startOfDay();
            $sampai = Carbon::parse($data['sampai'])->startOfDay();
            $namaFile = "rekap_stok_{$dari->format('Y-m-d')}_sd_{$sampai->format('Y-m-d')}.xlsx";
        } else {
            $dari = Carbon::create($data['tahun'], $data['bulan'], 1)->startOfDay();
            $sampai = $dari->copy()->endOfMonth();
            $namaFile = sprintf('rekap_stok_%04d-%02d.xlsx', $data['tahun'], $data['bulan']);
        }

        return Excel::download(new RekapStokExport($dari, $sampai), $namaFile);
    }
        public function pdf(Request $request, StokService $stok)
    {
        $data = $request->validate([
            'tahun' => ['nullable', 'required_without:dari', 'integer', 'between:2000,' . now()->year],
            'bulan' => ['nullable', 'required_without:dari', 'integer', 'between:1,12'],
            'dari' => ['nullable', 'required_with:sampai', 'date', 'before_or_equal:today'],
            'sampai' => ['nullable', 'required_with:dari', 'date', 'after_or_equal:dari', 'before_or_equal:today'],
        ]);

        if (! empty($data['dari'])) {
            $dari = Carbon::parse($data['dari'])->startOfDay();
            $sampai = Carbon::parse($data['sampai'])->startOfDay();
            $judulPeriode = $dari->locale('id')->translatedFormat('j F Y') . ' s.d. ' . $sampai->locale('id')->translatedFormat('j F Y');
            $namaFile = "rekap_stok_{$dari->format('Y-m-d')}_sd_{$sampai->format('Y-m-d')}.pdf";
        } else {
            $dari = Carbon::create($data['tahun'], $data['bulan'], 1)->startOfDay();
            $sampai = $dari->copy()->endOfMonth();
            $judulPeriode = $dari->locale('id')->translatedFormat('F Y');
            $namaFile = sprintf('rekap_stok_%04d-%02d.pdf', $data['tahun'], $data['bulan']);
        }

        $pdf = Pdf::loadView('pdf.rekap', [
            'judulPeriode' => $judulPeriode,
            'dicetak' => now()->locale('id')->translatedFormat('j F Y, H:i'),
            'ringkasan' => $stok->ringkasanPeriode($dari, $sampai),
            'rekap' => $stok->rekapRentang($dari, $sampai),
        ])->setPaper('a4', 'portrait');

        return $pdf->download($namaFile);
    }
}