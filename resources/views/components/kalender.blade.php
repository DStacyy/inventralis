@props([
    'label' => '',
    'name' => null,
    'wireProp' => null,
    'nilai' => '',
    'maks' => now()->toDateString(),
    'lebar' => 'w-44',
    'arah' => 'bawah',
    'posisi' => 'kiri',
    'resetEvent' => null,
])

@php
    $handler = $wireProp ? "\$wire.set('{$wireProp}', \$event.detail.value)" : null;
@endphp

<div class="dd-wrap {{ $lebar }} {{ $arah === 'atas' ? 'kal-atas' : '' }} {{ $posisi === 'kanan' ? 'kal-kanan' : '' }}" wire:ignore
     x-data="kalender(@js((string) $nilai), @js($maks))"
     @click.outside="open = false"
     @keydown.escape.window="open = false"
     {!! $resetEvent ? 'x-on:' . e($resetEvent) . '.window="reset()"' : '' !!}
     {!! $handler ? 'x-on:tanggal-pilih="' . e($handler) . '"' : '' !!}>

    @if ($label)
        <span class="text-xs opacity-70 mb-1.5 block">{{ $label }}</span>
    @endif

    @if ($name)
        <input type="hidden" name="{{ $name }}" :value="nilai" />
    @endif

    <button type="button" class="field dd-trigger flex items-center text-left cursor-pointer w-full"
            @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="dialog">
        <span class="truncate tabular-nums" x-text="tampilanNilai || 'dd/mm/yyyy'"
              :class="nilai ? '' : 'opacity-50'"></span>
        <span class="dd-chevron kal-ikon">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
        </span>
    </button>

    <div x-show="open" x-cloak class="dd-panel kal-panel px-4 pt-4 pb-5">
        <div class="flex items-center justify-between mb-2">
            <button type="button" class="paginasi-btn" @click="geser(-1)" aria-label="Bulan sebelumnya">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <span class="text-sm font-semibold" x-text="judul"></span>
            <button type="button" class="paginasi-btn" @click="geser(1)" aria-label="Bulan berikutnya">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>

        <div class="grid grid-cols-7 gap-1 mb-1 text-center text-xs opacity-60">
            <span>Sn</span><span>Sl</span><span>Rb</span><span>Km</span><span>Jm</span><span>Sb</span><span>Mg</span>
        </div>

        <div class="grid grid-cols-7 gap-1">
            <template x-for="(d, i) in kisi" :key="i">
                <button type="button" class="kal-hari"
                        :class="isTerpilih(d) ? 'terpilih' : ''"
                        :disabled="isNonaktif(d)"
                        x-text="d ?? ''"
                        @click="pilih(d)"></button>
            </template>
        </div>

        <div class="flex justify-between items-center mt-4 pt-3 pb-1 px-2 border-t border-base-300">
            <button type="button" class="link-kal" @click="hapus()">Hapus</button>
            <button type="button" class="link-kal" @click="hariIni()">Hari ini</button>
        </div>
    </div>
</div>