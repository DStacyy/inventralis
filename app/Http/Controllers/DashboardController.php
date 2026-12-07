<?php

namespace App\Http\Controllers;

use App\Services\StokService;

class DashboardController extends Controller
{
    public function index(StokService $stok)
    {
        // Perkiraan stok habis memakai tiga bulan penuh sebelum bulan ini
        $rujukan = now()->subMonthNoOverflow();
        $habisData = $stok->perkiraanHabis();

        return view('beranda', [
            'total' => $stok->totalKeseluruhan(),
            'rekap' => $stok->ringkasan(),
            'stokRendah' => $stok->stokRendah(),
            'ambang' => StokService::AMBANG_STOK_RENDAH,
            'grafikBarang' => $stok->grafikBarang(),
            'tren' => $stok->trenBulanan(),
            'donut' => $stok->donutKeluar(),
            'banding' => $stok->perbandinganSejauh(),
            'bulanIni' => now()->locale('id')->translatedFormat('F Y'),
            'bulanRujukan' => $rujukan->locale('id')->translatedFormat('F Y'),
            'habis' => $habisData->where('status', 'cukup')->sortBy('estimasi_bulan')->take(5)->values(),
            'datakurang' => $habisData->every(fn ($h) => $h['status'] === 'data_kurang'),
            'estimasi' => $habisData->keyBy('kode'),
        ]);
    }
}