<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap {{ config('app.name') }} {{ $judulPeriode }}</title>
    <style>
        @page { margin: 13mm 14mm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5pt;
            color: #000;
            background: #fff;
        }
        h1 { font-size: 14pt; margin: 0 0 2pt 0; }
        .sub { font-size: 9pt; color: #333; margin: 0 0 10pt 0; }

        table {
            width: 178mm;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .ringkasan { margin-bottom: 12pt; }
        .ringkasan td {
            border: 1pt solid #000;
            padding: 6pt 6pt;
            text-align: center;
        }
        .ringkasan .label { font-size: 8pt; text-transform: uppercase; }
        .ringkasan .angka { font-size: 15pt; font-weight: bold; margin-top: 2pt; }

        table.rekap th,
        table.rekap td {
            border-bottom: 0.5pt solid #000;
            padding: 3.5pt 4pt;
            text-align: left;
        }
        table.rekap th {
            font-size: 9pt;
            border-bottom: 1pt solid #000;
        }
        .angka-kanan { text-align: right; }
        .kode { font-family: DejaVu Sans Mono, monospace; font-size: 9pt; }
        .footer { margin-top: 14pt; font-size: 8pt; color: #333; }
    </style>
</head>
<body>

    <h1>Rekapitulasi Stok Barang Habis Pakai</h1>
    <p class="sub">{{ config('app.name') }} · {{ config('app.tagline') }} · Periode {{ $judulPeriode }}</p>

    <table class="ringkasan">
        <tr>
            <td style="width: 59.33mm;">
                <div class="label">Total masuk</div>
                <div class="angka">{{ number_format($ringkasan['masuk'], 0, ',', '.') }}</div>
            </td>
            <td style="width: 59.33mm;">
                <div class="label">Total keluar</div>
                <div class="angka">{{ number_format($ringkasan['keluar'], 0, ',', '.') }}</div>
            </td>
            <td style="width: 59.34mm;">
                <div class="label">Sisa stok akhir periode</div>
                <div class="angka">{{ number_format($ringkasan['sisa'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="rekap">
        <colgroup>
            <col style="width: 22mm;">
            <col style="width: 62mm;">
            <col style="width: 16mm;">
            <col style="width: 20mm;">
            <col style="width: 18mm;">
            <col style="width: 18mm;">
            <col style="width: 22mm;">
        </colgroup>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama barang</th>
                <th>Satuan</th>
                <th class="angka-kanan">Stok awal</th>
                <th class="angka-kanan">Masuk</th>
                <th class="angka-kanan">Keluar</th>
                <th class="angka-kanan">Sisa akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $b)
                <tr>
                    <td class="kode">{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->satuan }}</td>
                    <td class="angka-kanan">{{ $b->stok_awal }}</td>
                    <td class="angka-kanan">{{ $b->masuk }}</td>
                    <td class="angka-kanan">{{ $b->keluar }}</td>
                    <td class="angka-kanan"><strong>{{ $b->sisa_akhir }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dicetak {{ $dicetak }}</p>

</body>
</html>