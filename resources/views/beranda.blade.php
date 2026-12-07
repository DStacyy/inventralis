<x-layouts.app title="Beranda">
@php
    $kartu = 'card bg-base-100 border border-base-300';

    $statusSisa = fn ($b) => $b->sisa_stok <= 0
        ? ['Habis', 'badge-error']
        : ($b->sisa_stok <= $ambang ? ['Rendah', 'badge-warning'] : ['Aman', 'badge-success']);
@endphp

<div class="space-y-6">

    <header>
        <h2 class="text-2xl font-semibold tracking-tight">Ringkasan stok</h2>
        <p class="text-sm opacity-70">Kondisi barang habis pakai per {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
    </header>

    {{-- Kartu ringkasan --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="{{ $kartu }}">
            <div class="card-body p-5 gap-1">
                <p class="text-sm opacity-70">Total masuk</p>
                <p class="text-3xl font-semibold tabular-nums">{{ number_format($total['masuk'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="{{ $kartu }}">
            <div class="card-body p-5 gap-1">
                <p class="text-sm opacity-70">Total keluar</p>
                <p class="text-3xl font-semibold tabular-nums">{{ number_format($total['keluar'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="{{ $kartu }}">
            <div class="card-body p-5 gap-1">
                <p class="text-sm opacity-70">Sisa stok</p>
                <p class="text-3xl font-semibold tabular-nums text-primary">{{ number_format($total['sisa'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="{{ $kartu }}">
            <div class="card-body p-5 gap-1">
                <p class="text-sm opacity-70">Keluar {{ $bulanIni }} (sejauh ini)</p>
                <p class="text-3xl font-semibold tabular-nums">{{ $banding['keluar_ini'] }}</p>
                @switch($banding['status'])
                    @case('naik')
                        <p class="text-sm text-error">Naik {{ $banding['persen'] }}% dari {{ $banding['label_lalu'] }}</p>
                        @break
                    @case('turun')
                        <p class="text-sm text-success">Turun {{ abs($banding['persen']) }}% dari {{ $banding['label_lalu'] }}</p>
                        @break
                    @case('sama')
                        <p class="text-sm opacity-70">Sama seperti {{ $banding['label_lalu'] }}</p>
                        @break
                    @case('baru')
                        <p class="text-sm opacity-70">Belum ada keluar di {{ $banding['label_lalu'] }}</p>
                        @break
                    @default
                        <p class="text-sm opacity-70">Belum ada keluar bulan ini</p>
                @endswitch
            </div>
        </div>
    </section>

    {{-- Stok rendah dan perkiraan habis --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h3 class="card-title text-base">Stok rendah</h3>
                @if ($stokRendah->isNotEmpty())
                    <ul class="divide-y divide-base-300">
                        @foreach ($stokRendah as $b)
                            <li class="py-2 flex items-center justify-between gap-3">
                                <span>{{ $b->nama_barang }}</span>
                                <span class="badge badge-sm w-40 justify-center border-0 tabular-nums
                                    {{ $b->sisa_stok <= 0 ? 'bg-error text-[#0d110f]' : 'bg-warning text-[#0d110f]' }}">
                                    sisa {{ $b->sisa_stok }} {{ $b->satuan }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm opacity-70">Tidak ada barang di bawah {{ $ambang }}. Stok masih aman.</p>
                @endif
            </div>
        </div>

        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h3 class="card-title text-base">Perkiraan stok habis</h3>
                @if ($datakurang)
                    <p class="text-sm opacity-70">Data belum cukup. Perkiraan muncul setelah tiga bulan mutasi tercatat.</p>
                @elseif ($habis->isEmpty())
                    <p class="text-sm opacity-70">Belum ada barang yang sedang dipakai.</p>
                @else
                    <ul class="divide-y divide-base-300">
                        @foreach ($habis as $h)
                            <li class="py-2 flex items-center justify-between gap-3">
                                <span>{{ $h['nama'] }}</span>
                                <span class="text-sm tabular-nums opacity-80">sekitar {{ $h['estimasi_bulan'] }} bulan</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-xs opacity-60 mt-3">Dihitung dari rata-rata pemakaian tiga bulan lengkap sebelum {{ $bulanRujukan }}.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Grafik batang dan donut --}}
    <section id="grafik" class="grid grid-cols-1 lg:grid-cols-3 gap-4 scroll-mt-20">
        <div class="card bg-base-100 border border-base-300 lg:col-span-2">
            <div class="card-body">
                <h3 class="card-title text-base">Masuk dan keluar per barang</h3>
                <p class="text-sm opacity-60">10 barang dengan keluar terbanyak</p>
                <div class="relative mt-4 h-[22rem] sm:h-[25rem]">
                    <canvas id="chart-barang"></canvas>
                </div>
                <script type="application/json" id="data-barang">@json($grafikBarang)</script>
            </div>
        </div>

        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h3 class="card-title text-base">Proporsi keluar</h3>
                @if (! empty($donut['labels']))
                    <p class="text-sm opacity-60">Total keluar {{ $donut['total'] }}. Barang di bawah 5% digabung ke Lainnya.</p>
                    <div class="relative mt-4 h-[22rem] sm:h-[25rem]">
                        <canvas id="chart-donut"></canvas>
                    </div>
                    <script type="application/json" id="data-donut">@json($donut)</script>
                @else
                    <p class="text-sm opacity-70 py-8">Belum ada barang yang keluar.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Tren bulanan --}}
    <section class="card bg-base-100 border border-base-300">
        <div class="card-body">
            <h3 class="card-title text-base">Tren mutasi 12 bulan terakhir</h3>
            <p class="text-sm opacity-60">Total masuk dan keluar per bulan</p>
            <div class="relative h-64 sm:h-72 mt-4">
                <canvas id="chart-tren"></canvas>
            </div>
            <script type="application/json" id="data-tren">@json($tren)</script>
        </div>
    </section>

    {{-- Rekap per barang --}}
    <section id="rekap" class="card bg-base-100 border border-base-300 shadow-sm scroll-mt-20"
             x-data="{ mode: 'bulan' }">

        {{-- Judul dan pemilih mode --}}
        <div class="px-6 pt-6 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-base-300">
            <div>
                <h3 class="card-title text-base">Rekapitulasi per barang</h3>
                <p class="text-sm opacity-70">Unduh laporan Excel per bulan atau per rentang tanggal.</p>
            </div>

            <div class="join self-start sm:self-auto" role="radiogroup" aria-label="Jenis periode">
                <button type="button" role="radio" :aria-checked="mode === 'bulan'"
                        @click="mode = 'bulan'"
                        class="join-item btn btn-sm"
                        :class="mode === 'bulan' ? 'btn-primary' : 'btn-ghost'">Bulanan</button>
                <button type="button" role="radio" :aria-checked="mode === 'rentang'"
                        @click="mode = 'rentang'"
                        class="join-item btn btn-sm"
                        :class="mode === 'rentang' ? 'btn-primary' : 'btn-ghost'">Rentang</button>
            </div>
        </div>

        {{-- Toolbar ekspor --}}
        <div class="px-6 py-4 border-b border-base-300">

            <form x-show="mode === 'bulan'" method="GET" action="{{ route('rekap.unduh') }}"
                  class="toolbar-ekspor flex flex-wrap items-end gap-3">

                {{-- Dropdown bulan dengan Alpine --}}
                <div class="relative w-44"
                     x-data="{ open: false, bulan: {{ now()->month }}, daftar: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false">
                    <span class="text-xs opacity-70 mb-1.5 block">Bulan</span>
                    <input type="hidden" name="bulan" :value="bulan" />

                    <button type="button"
                            class="field dd-trigger flex items-center text-left cursor-pointer"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-haspopup="listbox">
                        <span x-text="daftar[bulan - 1]"></span>
                        <span class="dd-chevron">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </span>
                    </button>

                    <ul x-show="open" x-cloak
                        x-transition.opacity.duration.120ms
                        role="listbox"
                        class="dd-panel absolute left-0 z-30 mt-1 w-full max-h-64 overflow-y-auto">
                        <template x-for="(nama, i) in daftar" :key="i">
                            <li role="option" :aria-selected="(bulan === i + 1).toString()">
                                <button type="button" class="dd-item" :class="bulan === i + 1 ? 'aktif' : ''"
                                        @click="bulan = i + 1; open = false">
                                    <span x-text="nama"></span>
                                    <svg x-show="bulan === i + 1" class="size-4" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                         stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5"/>
                                    </svg>
                                </button>
                            </li>
                        </template>
                    </ul>
                </div>

                <label class="block w-28">
                    <span class="text-xs opacity-70 mb-1.5 block">Tahun</span>
                    <input type="number" name="tahun" value="{{ now()->year }}"
                           min="2000" max="{{ now()->year }}"
                           class="field tabular-nums" />
                </label>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">Unduh Excel</button>
                    <button type="submit" formaction="{{ route('rekap.pdf') }}"
                    class="btn btn-primary btn-sm">Unduh PDF</button>
                </div>
            </form>

            <form x-show="mode === 'rentang'" x-cloak method="GET" action="{{ route('rekap.unduh') }}"
                  class="toolbar-ekspor flex flex-wrap items-end gap-3">
                <label class="block w-44">
                    <span class="text-xs opacity-70 mb-1.5 block">Dari tanggal</span>
                    <input type="date" name="dari" required max="{{ now()->toDateString() }}" class="field" />
                </label>

                <label class="block w-44">
                    <span class="text-xs opacity-70 mb-1.5 block">Sampai tanggal</span>
                    <input type="date" name="sampai" required max="{{ now()->toDateString() }}" class="field" />
                </label>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">Unduh Excel</button>
                    <button type="submit" formaction="{{ route('rekap.pdf') }}"
                    class="btn btn-primary btn-sm">Unduh PDF</button>
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto px-6 py-4">
            <table class="table table-fixed w-full min-w-[48rem]">
                <colgroup>
                    <col class="w-[11%]"><col class="w-[26%]"><col class="w-[9%]"><col class="w-[9%]">
                    <col class="w-[9%]"><col class="w-[8%]"><col class="w-[13%]"><col class="w-[15%]">
                </colgroup>
                <thead>
                    <tr class="text-sm opacity-70">
                        <th>Kode</th>
                        <th>Nama barang</th>
                        <th>Satuan</th>
                        <th class="text-right">Masuk</th>
                        <th class="text-right">Keluar</th>
                        <th class="text-right">Sisa</th>
                        <th>Status</th>
                        <th>Estimasi habis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $b)
                        @php
                            [$label, $warna] = $statusSisa($b);
                            $est = $estimasi[$b->kode_barang] ?? null;
                            [$labelEst, $warnaEst] = match ($est['status'] ?? null) {
                                'cukup' => [
                                    ($est['estimasi_bulan'] ?? 0) < 1 ? 'Kurang dari 1 bulan' : 'Sekitar ' . $est['estimasi_bulan'] . ' bulan',
                                    '',
                                ],
                                'tidak_ada_pemakaian' => ['Tidak dipakai', 'opacity-60'],
                                default => ['Data kurang', 'opacity-50'],
                            };
                        @endphp
                        <tr class="hover:bg-base-200/60">
                            <td class="truncate font-mono text-sm">{{ $b->kode_barang }}</td>
                            <td class="truncate" title="{{ $b->nama_barang }}">{{ $b->nama_barang }}</td>
                            <td class="truncate">{{ $b->satuan }}</td>
                            <td class="text-right tabular-nums">{{ $b->total_masuk }}</td>
                            <td class="text-right tabular-nums">{{ $b->total_keluar }}</td>
                            <td class="text-right tabular-nums font-semibold">{{ $b->sisa_stok }}</td>
                            <td>
                                <span class="badge badge-sm w-20 justify-center {{ $warna }}">{{ $label }}</span>
                            </td>
                            <td class="truncate text-sm {{ $warnaEst }}">{{ $labelEst }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center opacity-60 py-6">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>
</x-layouts.app>