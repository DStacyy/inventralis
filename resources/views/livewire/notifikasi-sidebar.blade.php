@php
    $aktif = fn(string $pola) => request()->routeIs($pola) ? 'aktif' : '';
    $svgAttr = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

    $ikon = [
        'beranda' => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'barang' => '<path d="M21 8 12 3 3 8l9 5 9-5Z"/><path d="M3 8v8l9 5 9-5V8M12 13v8"/>',
        'mutasi' => '<path d="M7 16V4m0 0-3 3m3-3 3 3M17 8v12m0 0 3-3m-3 3-3-3"/>',
        'grafik' => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
        'sampah' => '<path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>',
        'pengguna' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'rekap' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 17v-5M12 17V7M16 17v-3"/>',
    ];
@endphp

<nav class="flex flex-col gap-1" wire:poll.visible.15s>
    <a data-nav href="{{ route('beranda') }}" title="Beranda" class="sb-item {{ $aktif('beranda') }}">
        <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['beranda'] !!}</svg>
        <span class="sb-wrap"><span>Beranda</span></span>
    </a>

    <p class="sb-judul"><span>Data</span></p>

    <a data-nav href="{{ route('barang.index') }}" title="Master Barang" class="sb-item {{ $aktif('barang.*') }}">
        <span class="sb-ikon-wrap">
            <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['barang'] !!}</svg>
            @if ($notifBarang > 0)
                <span class="sb-dot" aria-hidden="true"></span>
            @endif
        </span>
        <span class="sb-wrap"><span>Master Barang</span></span>
        @if ($notifBarang > 0)
            <span class="sb-notif" aria-label="{{ $notifBarang }} pembaruan">{{ $notifBarang > 99 ? '99+' : $notifBarang }}</span>
        @endif
    </a>

    <a data-nav href="{{ route('mutasi.index') }}" title="Mutasi Stok" class="sb-item {{ $aktif('mutasi.*') }}">
        <span class="sb-ikon-wrap">
            <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['mutasi'] !!}</svg>
            @if ($notifMutasi > 0)
                <span class="sb-dot" aria-hidden="true"></span>
            @endif
        </span>
        <span class="sb-wrap"><span>Mutasi Stok</span></span>
        @if ($notifMutasi > 0)
            <span class="sb-notif" aria-label="{{ $notifMutasi }} pembaruan">{{ $notifMutasi > 99 ? '99+' : $notifMutasi }}</span>
        @endif
    </a>

    <a data-nav href="{{ route('log.index') }}" title="Log Penghapusan" class="sb-item {{ $aktif('log.*') }}">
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
            <span class="sb-ikon-wrap">
                <svg class="sb-ikon" {!! $svgAttr !!}>{!! $ikon['pengguna'] !!}</svg>
                @if ($notifPengguna > 0)
                    <span class="sb-dot" aria-hidden="true"></span>
                @endif
            </span>
            <span class="sb-wrap"><span>Kelola Pengguna</span></span>
            @if ($notifPengguna > 0)
                <span class="sb-notif" aria-label="{{ $notifPengguna }} pengajuan reset">{{ $notifPengguna > 99 ? '99+' : $notifPengguna }}</span>
            @endif
        </a>
    @endif
</nav>
