<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\MutasiStok;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\Models\LogHapus;

class StokService
{
    public const AMBANG_STOK_RENDAH = 10;
    public function totalMasuk(int $idBarang): int
    {
        return (int) MutasiStok::where('id_barang', $idBarang)
            ->where('jenis_mutasi', 'Masuk')
            ->sum('jumlah');
    }

    public function totalKeluar(int $idBarang): int
    {
        return (int) MutasiStok::where('id_barang', $idBarang)
            ->where('jenis_mutasi', 'Keluar')
            ->sum('jumlah');
    }

    public function sisaStok(int $idBarang): int
    {
        return $this->totalMasuk($idBarang) - $this->totalKeluar($idBarang);
    }

    /**
     * Sisa stok dengan satu mutasi tertentu diabaikan.
     * Dipakai saat mengubah atau menghapus mutasi, untuk mengecek
     * apa yang akan terjadi jika mutasi itu tidak ada.
     */
    public function sisaTanpa(int $idBarang, ?int $excludeId = null): int
    {
        $query = MutasiStok::where('id_barang', $idBarang);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $masuk = (int) (clone $query)->where('jenis_mutasi', 'Masuk')->sum('jumlah');
        $keluar = (int) (clone $query)->where('jenis_mutasi', 'Keluar')->sum('jumlah');

        return $masuk - $keluar;
    }

    /**
     * Ringkasan semua barang untuk dashboard dan tabel rekap.
     */
    public function ringkasan()
    {
        return Barang::query()
            ->withSum(['mutasi as total_masuk' => fn($q) => $q->where('jenis_mutasi', 'Masuk')], 'jumlah')
            ->withSum(['mutasi as total_keluar' => fn($q) => $q->where('jenis_mutasi', 'Keluar')], 'jumlah')
            ->orderBy('kode_barang')
            ->get()
            ->map(function ($barang) {
                $barang->total_masuk = (int) ($barang->total_masuk ?? 0);
                $barang->total_keluar = (int) ($barang->total_keluar ?? 0);
                $barang->sisa_stok = $barang->total_masuk - $barang->total_keluar;
                return $barang;
            });
    }

    public function catatMutasi(array $data, ?int $userId = null): MutasiStok
    {
        return DB::transaction(function () use ($data, $userId) {
            Barang::whereKey($data['id_barang'])->lockForUpdate()->firstOrFail();

            $this->pastikanStokCukup($data['id_barang'], null, $data['jenis_mutasi'], $data['jumlah']);

            return MutasiStok::create([
                'id_barang' => $data['id_barang'],
                'jenis_mutasi' => $data['jenis_mutasi'],
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'],
                'keperluan' => $data['keperluan'] ?? null,
                'user_id' => $userId,
                'diubah_oleh' => $userId,
            ]);
        });
    }

    /**
     * Mengubah mutasi. Barang tidak boleh diganti, dan user_id tetap
     * milik pencatat awal, supaya jejak tanggung jawab tidak berpindah.
     */
    public function ubahMutasi(MutasiStok $mutasi, array $data, ?int $editorId = null): MutasiStok
    {
        return DB::transaction(function () use ($mutasi, $data, $editorId) {
            Barang::whereKey($mutasi->id_barang)->lockForUpdate()->firstOrFail();

            $this->pastikanStokCukup($mutasi->id_barang, $mutasi->id, $data['jenis_mutasi'], $data['jumlah']);

            $mutasi->update([
                'jenis_mutasi' => $data['jenis_mutasi'],
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'],
                'keperluan' => $data['keperluan'] ?? null,
                'diubah_oleh' => $editorId ?? auth()->id(),
            ]);

            return $mutasi;
        });
    }

    /**
     * Menghapus mutasi. Ditolak jika akibatnya stok menjadi negatif,
     * misalnya menghapus barang masuk yang stoknya sudah terpakai.
     */
    public function hapusMutasi(MutasiStok $mutasi, ?int $userId = null): void
    {
        DB::transaction(function () use ($mutasi, $userId) {
            Barang::whereKey($mutasi->id_barang)->lockForUpdate()->firstOrFail();

            $sisaSetelahHapus = $this->sisaTanpa($mutasi->id_barang, $mutasi->id);

            if ($sisaSetelahHapus < 0) {
                throw ValidationException::withMessages([
                    'hapus' => "Mutasi ini tidak bisa dihapus karena stok akan menjadi negatif ({$sisaSetelahHapus}).",
                ]);
            }

            $mutasi->loadMissing('barang');

            LogHapus::catat('Mutasi', $mutasi->id, [
                'id_barang' => $mutasi->id_barang,
                'kode_barang' => $mutasi->barang->kode_barang,
                'nama_barang' => $mutasi->barang->nama_barang,
                'jenis_mutasi' => $mutasi->jenis_mutasi,
                'jumlah' => $mutasi->jumlah,
                'tanggal' => $mutasi->tanggal->toDateString(),
                'keperluan' => $mutasi->keperluan,
                'user_id' => $mutasi->user_id,
            ], $userId);

            $mutasi->delete();
        });
    }

    /**
     * Mengecek apakah stok cukup setelah mutasi baru diterapkan.
     */
    private function pastikanStokCukup(int $idBarang, ?int $excludeId, string $jenis, int $jumlah): void
    {
        $sisa = $this->sisaTanpa($idBarang, $excludeId);
        $hasil = $jenis === 'Masuk' ? $sisa + $jumlah : $sisa - $jumlah;

        if ($hasil < 0) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok tidak cukup. Sisa stok saat ini: {$sisa}.",
            ]);
        }
    }
    /**
     * Total masuk, keluar, dan sisa dari semua barang.
     */
    public function totalKeseluruhan(): array
    {
        $masuk = (int) MutasiStok::where('jenis_mutasi', 'Masuk')->sum('jumlah');
        $keluar = (int) MutasiStok::where('jenis_mutasi', 'Keluar')->sum('jumlah');

        return [
            'masuk' => $masuk,
            'keluar' => $keluar,
            'sisa' => $masuk - $keluar,
        ];
    }

    /**
     * Barang dengan sisa stok di bawah atau sama dengan ambang.
     */
    public function stokRendah(): Collection
    {
        return $this->ringkasan()
            ->filter(fn($b) => $b->sisa_stok <= self::AMBANG_STOK_RENDAH)
            ->values();
    }
    /**
     * Rekap satu bulan per barang.
     * Stok awal = total masuk dan keluar sebelum tanggal 1 bulan itu.
     */
    public function rekapBulanan(int $tahun, int $bulan)
    {
        $dari = Carbon::create($tahun, $bulan, 1)->startOfDay();

        return $this->rekapRentang($dari, $dari->copy()->endOfMonth());
    }

    /**
     * Rekap per barang untuk rentang tanggal bebas.
     * Stok awal = total masuk dan keluar sebelum tanggal $dari.
     */
    public function rekapRentang(Carbon $dari, Carbon $sampai)
    {
        $awal = $dari->copy()->startOfDay()->toDateString();
        $akhir = $sampai->copy()->startOfDay()->toDateString();

        return Barang::query()
            ->withSum([
                'mutasi as masuk_awal' => fn($q) => $q
                    ->where('jenis_mutasi', 'Masuk')
                    ->where('tanggal', '<', $awal)
            ], 'jumlah')
            ->withSum([
                'mutasi as keluar_awal' => fn($q) => $q
                    ->where('jenis_mutasi', 'Keluar')
                    ->where('tanggal', '<', $awal)
            ], 'jumlah')
            ->withSum([
                'mutasi as masuk_periode' => fn($q) => $q
                    ->where('jenis_mutasi', 'Masuk')
                    ->whereBetween('tanggal', [$awal, $akhir])
            ], 'jumlah')
            ->withSum([
                'mutasi as keluar_periode' => fn($q) => $q
                    ->where('jenis_mutasi', 'Keluar')
                    ->whereBetween('tanggal', [$awal, $akhir])
            ], 'jumlah')
            ->orderBy('kode_barang')
            ->get()
            ->map(function ($b) {
                $b->stok_awal = (int) ($b->masuk_awal ?? 0) - (int) ($b->keluar_awal ?? 0);
                $b->masuk = (int) ($b->masuk_periode ?? 0);
                $b->keluar = (int) ($b->keluar_periode ?? 0);
                $b->sisa_akhir = $b->stok_awal + $b->masuk - $b->keluar;
                return $b;
            });
    }
    /**
     * Data grafik batang: masuk dan keluar per barang, diurutkan dari keluar terbanyak.
     */
    public function grafikBarang(int $limit = 10): array
    {
        $data = $this->ringkasan()
            ->sortByDesc('total_keluar')
            ->take($limit)
            ->values();

        return [
            'labels' => $data->pluck('nama_barang')->all(),
            'masuk' => $data->pluck('total_masuk')->all(),
            'keluar' => $data->pluck('total_keluar')->all(),
        ];
    }

    /**
     * Data grafik garis: total masuk dan keluar per bulan, termasuk bulan tanpa mutasi.
     */
        public function trenBulanan(int $jumlahBulan = 12): array
    {
        $mulai = now()->startOfMonth()->subMonths($jumlahBulan - 1);

        $per = MutasiStok::query()
            ->where('tanggal', '>=', $mulai->toDateString())
            ->get(['tanggal', 'jenis_mutasi', 'jumlah'])
            ->groupBy(fn ($r) => $r->tanggal->format('Y-m'))
            ->map(fn ($grup) => [
                'Masuk' => (int) $grup->where('jenis_mutasi', 'Masuk')->sum('jumlah'),
                'Keluar' => (int) $grup->where('jenis_mutasi', 'Keluar')->sum('jumlah'),
            ]);

        $labels = [];
        $masuk = [];
        $keluar = [];

        for ($i = 0; $i < $jumlahBulan; $i++) {
            $bulan = $mulai->copy()->addMonths($i);
            $kunci = $bulan->format('Y-m');

            $labels[] = $bulan->locale('id')->translatedFormat('M Y');
            $masuk[] = $per[$kunci]['Masuk'] ?? 0;
            $keluar[] = $per[$kunci]['Keluar'] ?? 0;
        }

        return compact('labels', 'masuk', 'keluar');
    }
    /**
     * Perbandingan total keluar satu bulan dengan bulan sebelumnya.
     */
    public function perbandinganBulan(int $tahun, int $bulan): array
    {
        $ini = Carbon::create($tahun, $bulan, 1);
        $lalu = $ini->copy()->subMonth();

        $keluarIni = $this->totalKeluarPeriode($ini);
        $keluarLalu = $this->totalKeluarPeriode($lalu);

        if ($keluarLalu === 0) {
            $persen = null;
            $status = $keluarIni === 0 ? 'kosong' : 'baru';
        } else {
            $persen = (int) round(($keluarIni - $keluarLalu) / $keluarLalu * 100);
            $status = $persen > 0 ? 'naik' : ($persen < 0 ? 'turun' : 'sama');
        }

        return [
            'keluar_ini' => $keluarIni,
            'keluar_lalu' => $keluarLalu,
            'persen' => $persen,
            'status' => $status,
            'label_lalu' => $lalu->locale('id')->translatedFormat('F Y'),
        ];
    }

    /**
     * Perkiraan stok habis berdasarkan rata-rata keluar beberapa bulan terakhir
     * (bulan-bulan penuh sebelum bulan ini). Hanya dihitung jika data sudah cukup.
     */
    public function perkiraanHabis(int $bulanAcuan = 3): Collection
    {
        $akhir = now()->subMonthNoOverflow()->endOfMonth();
        $awal = $akhir->copy()->startOfMonth()->subMonths($bulanAcuan - 1);

        $bulanTercatat = MutasiStok::query()
            ->pluck('tanggal')
            ->map(fn ($t) => $t->format('Y-m'))
            ->unique()
            ->count();

        $cukup = $bulanTercatat >= $bulanAcuan;

        return $this->ringkasan()->map(function ($b) use ($awal, $akhir, $bulanAcuan, $cukup) {
            $keluar = (int) MutasiStok::where('id_barang', $b->id)
                ->where('jenis_mutasi', 'Keluar')
                ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
                ->sum('jumlah');

            $rata = $keluar / $bulanAcuan;
            $estimasi = null;

            if (!$cukup) {
                $status = 'data_kurang';
            } elseif ($rata == 0) {
                $status = 'tidak_ada_pemakaian';
            } else {
                $status = 'cukup';
                $estimasi = (int) floor($b->sisa_stok / $rata);
            }

            return [
                'kode' => $b->kode_barang,
                'nama' => $b->nama_barang,
                'sisa' => $b->sisa_stok,
                'rata_bulanan' => round($rata, 1),
                'estimasi_bulan' => $estimasi,
                'status' => $status,
            ];
        });
    }

    /**
     * Data donut keluar per barang. Barang dengan kontribusi di bawah $ambang
     * (default 5%) digabung menjadi "Lainnya".
     */
    public function donutKeluar(float $ambang = 0.05): array
    {
        $data = $this->ringkasan()->filter(fn($b) => $b->total_keluar > 0)->values();
        $total = (int) $data->sum('total_keluar');

        if ($total === 0) {
            return ['labels' => [], 'nilai' => [], 'total' => 0];
        }

        $utama = $data
            ->filter(fn($b) => $b->total_keluar / $total >= $ambang)
            ->sortByDesc('total_keluar')
            ->values();

        $sisaLainnya = $total - (int) $utama->sum('total_keluar');

        $labels = $utama->pluck('nama_barang')->all();
        $nilai = $utama->pluck('total_keluar')->all();

        if ($sisaLainnya > 0) {
            $labels[] = 'Lainnya';
            $nilai[] = $sisaLainnya;
        }

        return compact('labels', 'nilai', 'total');
    }

    private function totalKeluarPeriode(Carbon $bulan): int
    {
        return (int) MutasiStok::where('jenis_mutasi', 'Keluar')
            ->whereBetween('tanggal', [
                $bulan->copy()->startOfMonth()->toDateString(),
                $bulan->copy()->endOfMonth()->toDateString(),
            ])
            ->sum('jumlah');
    }
    /**
     * Sisa stok banyak barang sekaligus, dalam satu query.
     */
    public function sisaUntuk(array $idBarang): array
    {
        return MutasiStok::query()
            ->whereIn('id_barang', $idBarang)
            ->selectRaw("id_barang, SUM(CASE WHEN jenis_mutasi = 'Masuk' THEN jumlah ELSE -jumlah END) AS sisa")
            ->groupBy('id_barang')
            ->pluck('sisa', 'id_barang')
            ->map(fn($v) => (int) $v)
            ->all();
    }
    /**
     * Keluar bulan berjalan sampai hari ini, dibandingkan dengan tanggal yang sama di bulan sebelumnya.
     */
    public function perbandinganSejauh(): array
    {
        $hari = now()->startOfDay();
        $awalIni = $hari->copy()->startOfMonth();
        $awalLalu = $awalIni->copy()->subMonthNoOverflow()->startOfMonth();
        $sampaiLalu = $awalLalu->copy()->setDay(min($hari->day, $awalLalu->daysInMonth));

        $keluarIni = $this->totalKeluarRentang($awalIni, $hari);
        $keluarLalu = $this->totalKeluarRentang($awalLalu, $sampaiLalu);

        $labelLalu = $awalLalu->isSameDay($sampaiLalu)
            ? $awalLalu->locale('id')->translatedFormat('j F Y')
            : $awalLalu->locale('id')->translatedFormat('j') . '–' . $sampaiLalu->locale('id')->translatedFormat('j F Y');

        return $this->hitungBanding($keluarIni, $keluarLalu, $labelLalu);
    }

    private function totalKeluarRentang(Carbon $dari, Carbon $sampai): int
    {
        return (int) MutasiStok::where('jenis_mutasi', 'Keluar')
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->sum('jumlah');
    }

    private function hitungBanding(int $keluarIni, int $keluarLalu, string $labelLalu): array
    {
        if ($keluarLalu === 0) {
            $persen = null;
            $status = $keluarIni === 0 ? 'kosong' : 'baru';
        } else {
            $persen = (int) round(($keluarIni - $keluarLalu) / $keluarLalu * 100);
            $status = $persen > 0 ? 'naik' : ($persen < 0 ? 'turun' : 'sama');
        }

        return [
            'keluar_ini' => $keluarIni,
            'keluar_lalu' => $keluarLalu,
            'persen' => $persen,
            'status' => $status,
            'label_lalu' => $labelLalu,
        ];
    }
    /**
     * Total masuk, keluar, dan sisa untuk satu rentang tanggal.
     * Sisa = stok awal (sebelum $dari) + masuk periode - keluar periode.
     */
    public function ringkasanPeriode(Carbon $dari, Carbon $sampai): array
    {
        $awal = $dari->copy()->startOfDay()->toDateString();
        $akhir = $sampai->copy()->startOfDay()->toDateString();

        $masukAwal = (int) MutasiStok::where('jenis_mutasi', 'Masuk')
            ->where('tanggal', '<', $awal)->sum('jumlah');
        $keluarAwal = (int) MutasiStok::where('jenis_mutasi', 'Keluar')
            ->where('tanggal', '<', $awal)->sum('jumlah');

        $masuk = (int) MutasiStok::where('jenis_mutasi', 'Masuk')
            ->whereBetween('tanggal', [$awal, $akhir])->sum('jumlah');
        $keluar = (int) MutasiStok::where('jenis_mutasi', 'Keluar')
            ->whereBetween('tanggal', [$awal, $akhir])->sum('jumlah');

        $stokAwal = $masukAwal - $keluarAwal;

        return [
            'stok_awal' => $stokAwal,
            'masuk' => $masuk,
            'keluar' => $keluar,
            'sisa' => $stokAwal + $masuk - $keluar,
        ];
    }
}