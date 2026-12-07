<div class="space-y-4">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <p class="text-sm opacity-70 max-w-xl">
            Setiap barang atau mutasi yang dihapus tersimpan di sini. Untuk memulihkan, buat ulang barang atau mutasi
            dengan data berikut.
        </p>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari barang atau pelaku..."
                class="field sm:w-64" />
            <div class="dd-wrap sm:w-44" x-data="dropdownSederhana(
            [{ id: '', label: 'Semua jenis' }, { id: 'Barang', label: 'Barang' }, { id: 'Mutasi', label: 'Mutasi' }],
            @js($jenis ?? '')
         )" @click.outside="open = false" x-on:dd-pilih="$wire.set('jenis', $event.detail.id)">
                <button type="button" class="field dd-trigger flex items-center text-left cursor-pointer w-full"
                    @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="listbox">
                    <span class="truncate" x-text="terpilih.label"></span>
                    <span class="dd-chevron">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </span>
                </button>
                <div x-show="open" x-cloak x-transition.opacity.duration.120ms class="dd-panel p-1">
                    <template x-for="b in daftar" :key="b.id">
                        <button type="button" class="dd-item" :class="b.id == id ? 'aktif' : ''" @click="pilih(b)">
                            <span x-text="b.label"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-base-100 border border-base-300 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-fixed w-full min-w-[46rem]">
                <colgroup>
                    <col class="w-[21%]">
                    <col class="w-[11%]">
                    <col class="w-[46%]">
                    <col class="w-[22%]">
                </colgroup>
                <thead>
                    <tr class="text-sm opacity-70">
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Data yang dihapus</th>
                        <th>Dihapus oleh</th>
                    </tr>
                </thead>
                <tbody wire:key="hal-{{ $log->currentPage() }}" class="isi-tabel">
                    @forelse ($log as $m)
                        <tr class="h-14 hover:bg-base-200/60">
                            <td class="truncate tabular-nums">{{ $m->dihapus_pada->format('d M Y, H:i') }}</td>
                            <td>
                                <span
                                    class="badge badge-sm w-16 justify-center {{ $m->jenis === 'Barang' ? 'badge-ghost' : 'badge-warning' }}">
                                    {{ $m->jenis }}
                                </span>
                            </td>
                            <td class="truncate">
                                @if ($m->jenis === 'Barang')
                                    <span class="font-mono text-xs opacity-70">{{ $m->isi['kode_barang'] }}</span>
                                    {{ $m->isi['nama_barang'] }} ({{ $m->isi['satuan'] }})
                                @else
                                    {{ $m->isi['jenis_mutasi'] }} {{ $m->isi['jumlah'] }}
                                    · <span class="font-mono text-xs opacity-70">{{ $m->isi['kode_barang'] }}</span>
                                    {{ $m->isi['nama_barang'] }}
                                    · {{ \Carbon\Carbon::parse($m->isi['tanggal'])->format('d M Y') }}
                                    @if (!empty($m->isi['keperluan'])) · {{ $m->isi['keperluan'] }} @endif
                                @endif
                            </td>
                            <td class="truncate text-sm">{{ $m->penghapus?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr class="h-14">
                            <td colspan="4" class="text-center opacity-60">
                                {{ ($search !== '' || $jenis !== '') ? 'Tidak ada log penghapusan yang cocok dengan filter.' : 'Belum ada data yang dihapus.' }}
                            </td>
                        </tr>
                    @endforelse

                    @if ($log->count() > 0)
                        @for ($i = $log->count(); $i < 10; $i++)
                            <tr class="h-14" aria-hidden="true">
                                <td colspan="4"></td>
                            </tr>
                        @endfor
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $log->links('partials.paginasi') }}</div>

</div>