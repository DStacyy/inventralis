@php
    $aktif = fn($pola) => request()->routeIs($pola) ? 'aktif' : '';

    $svgAttr = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

    $ikon = [
        'beranda' => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z"/>',
        'barang' => '<path d="M21 8 12 3 3 8l9 5 9-5Z"/><path d="M3 8v8l9 5 9-5V8M12 13v8"/>',
        'mutasi' => '<path d="M8 3v18m0 0-4-4m4 4 4-4M16 21V3m0 0-4 4m4-4 4 4"/>',
        'rekap' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 16v-4M12 16V8M16 16v-6"/>',
        'teknisi' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'keluar' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'ciutkan' => '<path d="m15 18-6-6 6-6"/>',
        'ringkasan' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'grafik' => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
        'sampah' => '<path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>',
        'pengguna' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    ];
@endphp

<div class="flex items-center gap-3 px-1.5 pb-6 pt-1">
    <span class="grid place-items-center size-9 shrink-0 rounded-lg bg-primary text-primary-content">
        <svg class="size-5" {!! $svgAttr !!}>{!! $ikon['barang'] !!}</svg>
    </span>
    <div class="sb-wrap min-w-0">
        <div>
            <p class="font-semibold tracking-tight leading-tight">{{ config('app.name') }}</p>
            <p class="text-xs opacity-60 truncate" title="{{ config('app.tagline_panjang') }}">
                {{ config('app.tagline') }}
            </p>
        </div>
    </div>
</div>

<nav class="flex flex-col gap-1">
    <a data-nav href="{{ route('beranda') }}" title="Beranda" class="sb-item {{ $aktif('beranda') }}">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['beranda'] !!}</svg>
        <span class="sb-wrap"><span>Beranda</span></span>
    </a>

    <p class="sb-judul"><span>Data</span></p>

    <a data-nav href="{{ route('barang.index') }}" title="Master Barang" class="sb-item {{ $aktif('barang.*') }}">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['barang'] !!}</svg>
        <span class="sb-wrap"><span>Master Barang</span></span>
    </a>

    <a data-nav href="{{ route('mutasi.index') }}" title="Mutasi Stok" class="sb-item {{ $aktif('mutasi.*') }}">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['mutasi'] !!}</svg>
        <span class="sb-wrap"><span>Mutasi Stok</span></span>
    </a>

    <a data-nav href="{{ route('log.index') }}" title="Log penghapusan" class="sb-item {{ $aktif('log.*') }}">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['sampah'] !!}</svg>
        <span class="sb-wrap"><span>Log Penghapusan</span></span>
    </a>

    <p class="sb-judul"><span>Laporan</span></p>


    <a data-nav href="{{ route('beranda') }}#grafik" title="Grafik" class="sb-item">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['grafik'] !!}</svg>
        <span class="sb-wrap"><span>Grafik</span></span>
    </a>

    <a data-nav href="{{ route('beranda') }}#rekap" title="Rekapitulasi" class="sb-item">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['rekap'] !!}</svg>
        <span class="sb-wrap"><span>Rekapitulasi</span></span>
    </a>

    @if (auth()->user()?->bisaKelolaUser())
        <p class="sb-judul"><span>Administrasi</span></p>

        <a data-nav href="{{ route('pengguna.index') }}" title="Kelola Pengguna" class="sb-item {{ $aktif('pengguna.*') }}">
            <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['pengguna'] !!}</svg>
            <span class="sb-wrap"><span>Kelola Pengguna</span></span>
        </a>
    @endif
</nav>

<div class="mt-auto flex flex-col gap-1 border-t border-base-300 pt-3">
    @if ($desktop)
        <button type="button" data-sidebar-toggle class="sb-item" title="Mode ringkas" aria-label="Mode ringkas">
            <svg class="sb-ikon sb-toggle-ikon" {!! $svgAttr !!}>{!! $ikon['ciutkan'] !!}</svg>
            <span class="sb-wrap"><span>Mode ringkas</span></span>
        </button>
    @endif

    @php $peranSidebar = auth()->user()->role; @endphp
    <div class="sb-item cursor-default" title="{{ auth()->user()->name }}{{ $peranSidebar ? ' (' . $peranSidebar->label() . ')' : '' }}">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['teknisi'] !!}</svg>
        <span class="sb-wrap flex items-center justify-between gap-2 min-w-0">
            <span class="truncate">{{ auth()->user()->name }}</span>
            @if ($peranSidebar)
                <span class="inline-flex items-center gap-1 shrink-0 rounded-full border border-base-300 bg-base-200/70 px-2 py-0.5 text-[11px] font-medium">
                    <span class="size-1.5 rounded-full {{ $peranSidebar->warnaTitik() }}"></span>
                    <span>{{ $peranSidebar->label() }}</span>
                </span>
            @endif
        </span>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="sb-item sb-item-bahaya" title="Keluar" aria-label="Keluar">
            <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['keluar'] !!}</svg>
            <span class="sb-wrap"><span>Keluar</span></span>
        </button>
    </form>
</div>