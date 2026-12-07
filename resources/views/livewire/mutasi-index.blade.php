<div class="space-y-4">

    @if ($pesan)
        <div role="alert" class="alert {{ $pesanTipe === 'sukses' ? 'alert-success' : 'alert-error' }}">
            <span>{{ $pesan }}</span>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm">
        <div class="card-body p-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">

                {{-- Filter barang (bisa dicari) --}}
                <div class="dd-wrap" x-data="dropdownBarang(
            @js(array_merge([['id' => '', 'label' => 'Semua barang']], $daftarBarang->map(fn($b) => ['id' => $b->id, 'label' => $b->kode_barang . ' - ' . $b->nama_barang])->values()->all())),
            @js($filterBarang ?? ''),
            'filterBarang'
         )" @click.outside="tutup()"
        @keydown.escape.window="tutup()"
        @reset-filter-mutasi.window="id = ''; cari = ''">
                    <span class="text-xs opacity-70 mb-1.5 block">Barang</span>
                    <button type="button" class="field dd-trigger flex items-center text-left cursor-pointer w-full"
                        @click="buka()" :aria-expanded="open.toString()" aria-haspopup="listbox">
                        <span class="truncate" x-text="terpilih ? terpilih.label : 'Semua barang'"></span>
                        <span class="dd-chevron">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity.duration.120ms
                        class="dd-panel p-2 min-w-full sm:w-72 max-w-[calc(100vw-2rem)]">
                        <input type="text" x-model="cari" x-ref="cari" placeholder="Cari barang..."
                            class="field mb-2" @keydown.enter.prevent="hasil.length && pilih(hasil[0])" />
                        <ul role="listbox" class="max-h-56 overflow-y-auto space-y-0.5">
                            <template x-for="b in hasil" :key="b.id">
                                <li role="option" :aria-selected="(b.id == id).toString()">
                                    <button type="button" class="dd-item" :class="b.id == id ? 'aktif' : ''" @click="pilih(b)">
                                        <span class="truncate" x-text="b.label"></span>
                                    </button>
                                </li>
                            </template>
                            <li x-show="hasil.length === 0" class="px-2.5 py-2 text-sm opacity-60">Barang tidak ditemukan</li>
                        </ul>
                    </div>
                </div>

                {{-- Filter jenis --}}
                <div class="dd-wrap" x-data="dropdownSederhana(
            [{ id: '', label: 'Semua jenis' }, { id: 'Masuk', label: 'Masuk' }, { id: 'Keluar', label: 'Keluar' }],
            @js($filterJenis ?? '')
         )" @click.outside="open = false"
         @reset-filter-mutasi.window="id = ''"
         x-on:dd-pilih="$wire.set('filterJenis', $event.detail.id)">
                    <span class="text-xs opacity-70 mb-1.5 block">Jenis mutasi</span>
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

                <x-kalender label="Dari tanggal" wire-prop="filterDari" :nilai="$filterDari" lebar="w-full" reset-event="reset-filter-mutasi" />
                <x-kalender label="Sampai tanggal" wire-prop="filterSampai" :nilai="$filterSampai" lebar="w-full" posisi="kanan" reset-event="reset-filter-mutasi" />
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari barang atau keperluan..."
                class="field md:w-80" />
            @if ($adaFilter)
                <button type="button" wire:click="resetFilter" class="btn btn-ghost btn-sm">
                    Reset filter
                </button>
            @endif
        </div>

        @if (auth()->user()?->bisaKelolaData())
            <button wire:click="bukaTambah" class="btn btn-primary btn-sm">+ Catat mutasi</button>
        @endif
    </div>

    {{-- Tabel --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-fixed w-full min-w-[41rem]">
                <colgroup>
                    <col class="w-[12%]">
                    <col class="w-[23%]">
                    <col class="w-[9%]">
                    <col class="w-[8%]">
                    <col class="w-[21%]">
                    <col class="w-[12%]">
                    <col class="w-[15%]">
                </colgroup>
                <thead>
                    <tr class="text-sm opacity-70">
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th class="text-right">Jumlah</th>
                        <th>Keperluan</th>
                        <th>Dicatat oleh</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody wire:key="hal-{{ $mutasi->currentPage() }}" class="isi-tabel">
                    @forelse ($mutasi as $m)
                        <tr class="h-14 hover:bg-base-200/60">
                            <td class="truncate tabular-nums">{{ $m->tanggal->format('d M Y') }}</td>
                            <td class="truncate" title="{{ $m->barang->kode_barang }} {{ $m->barang->nama_barang }}">
                                <span class="font-mono text-xs opacity-70">{{ $m->barang->kode_barang }}</span>
                                {{ $m->barang->nama_barang }}
                            </td>
                            <td>
                                <span
                                    class="badge badge-sm w-16 justify-center {{ $m->jenis_mutasi === 'Masuk' ? 'badge-success' : 'badge-error' }}">
                                    {{ $m->jenis_mutasi }}
                                </span>
                            </td>
                            <td class="text-right font-semibold tabular-nums">{{ $m->jumlah }}</td>
                            <td class="truncate opacity-80" title="{{ $m->keperluan }}">{{ $m->keperluan ?? '-' }}</td>
                            <td class="truncate text-sm" title="{{ $m->user?->name }}">{{ $m->user?->name ?? '-' }}</td>
                            <td class="text-right whitespace-nowrap">
                                @if (auth()->user()?->bisaKelolaData())
                                    <button wire:click="bukaUbah({{ $m->id }})" class="btn btn-ghost btn-xs">Ubah</button>
                                    <button wire:click="konfirmasiHapus({{ $m->id }})"
                                        class="btn btn-ghost btn-xs text-error">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="h-14">
                            <td colspan="7" class="text-center opacity-60">
                                {{ $adaFilter ? 'Tidak ada mutasi yang cocok dengan filter.' : 'Belum ada mutasi.' }}
                            </td>
                        </tr>
                    @endforelse

                    @if ($mutasi->count() > 0)
                        @for ($i = $mutasi->count(); $i < 10; $i++)
                            <tr class="h-14" aria-hidden="true">
                                <td colspan="7"></td>
                            </tr>
                        @endfor
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $mutasi->links('partials.paginasi') }}</div>

    {{-- Modal catat / ubah mutasi --}}
    @if ($showForm)
        <div class="modal modal-open modal-atas" role="dialog" aria-modal="true">
            <div class="modal-box modal-kartu max-w-md bg-base-100 border border-base-300 shadow-2xl p-6">
                <div class="h-1 rounded-full mb-5 bg-success"></div>

                <h3 class="text-lg font-semibold tracking-tight mb-5">
                    {{ $mutasiId ? 'Ubah mutasi' : 'Catat mutasi' }}
                </h3>

                <form wire:submit="simpan" class="space-y-4">

                    {{-- Dropdown barang yang bisa dicari --}}
                    <div class="block dd-wrap" @click.outside="tutup()" x-data="dropdownBarang(
                                @js($daftarBarang->map(fn($b) => ['id' => $b->id, 'label' => $b->kode_barang . ' - ' . $b->nama_barang])->values()),
                                @js($id_barang)
                            )">
                        <span class="text-sm opacity-70 mb-1.5 block">Barang</span>

                        <button type="button"
                            class="field dd-trigger flex items-center text-left cursor-pointer disabled:cursor-default"
                            @click="buka()" :aria-expanded="open.toString()" aria-haspopup="listbox" @disabled($mutasiId)>
                            <span class="truncate" x-text="terpilih ? terpilih.label : 'Pilih barang'"
                                :class="terpilih ? '' : 'opacity-50'"></span>
                            <span class="dd-chevron">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </span>
                        </button>

                        <div x-show="open" x-cloak x-transition.opacity.duration.120ms class="dd-panel mt-1 p-2">
                            <input type="text" x-model="cari" x-ref="cari" placeholder="Cari kode atau nama barang..."
                                class="field mb-2" @keydown.enter.prevent="hasil.length && pilih(hasil[0])" />

                            <ul role="listbox" class="max-h-56 overflow-y-auto space-y-0.5">
                                <template x-for="b in hasil" :key="b.id">
                                    <li role="option" :aria-selected="(b.id == id).toString()">
                                        <button type="button" class="dd-item" :class="b.id == id ? 'aktif' : ''"
                                            @click="pilih(b)">
                                            <span class="truncate" x-text="b.label"></span>
                                            <svg x-show="b.id == id" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </button>
                                    </li>
                                </template>
                                <li x-show="hasil.length === 0" class="px-2.5 py-2 text-sm opacity-60">Barang tidak
                                    ditemukan</li>
                            </ul>
                        </div>

                        @error('id_barang') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        @if ($sisaTerpilih !== null)
                            <span class="text-xs opacity-75 mt-1.5 block">
                                Sisa stok saat ini:
                                <strong class="tabular-nums {{ $sisaTerpilih <= 0 ? 'text-error' : '' }}">
                                    {{ $sisaTerpilih }} {{ $satuanTerpilih }}
                                </strong>
                            </span>
                        @endif
                    </div>

                    {{-- Jenis mutasi: warna langsung lewat Alpine --}}
                    <div x-data="{ jenis: @entangle('jenis_mutasi') }">
                        <span class="text-sm opacity-70 mb-1.5 block">Jenis</span>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" x-model="jenis" value="Masuk" class="sr-only" />
                                <span
                                    class="block text-center text-sm font-medium rounded-lg border py-2 transition-colors duration-150"
                                    :class="jenis === 'Masuk' ? 'bg-success border-success text-success-content' : 'border-base-300'">Masuk</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" x-model="jenis" value="Keluar" class="sr-only" />
                                <span
                                    class="block text-center text-sm font-medium rounded-lg border py-2 transition-colors duration-150"
                                    :class="jenis === 'Keluar' ? 'bg-error border-error text-error-content' : 'border-base-300'">Keluar</span>
                            </label>
                        </div>
                        @error('jenis_mutasi') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Jumlah</span>
                        <input type="number" min="1" wire:model="jumlah" placeholder="0" class="field tabular-nums" />
                        @error('jumlah') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <div>
                        <x-kalender label="Tanggal" wire-prop="tanggal" :nilai="$tanggal" lebar="w-full" />
                        @error('tanggal') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Keperluan</span>
                        <input type="text" wire:model="keperluan" placeholder="Opsional" class="field" />
                        @error('keperluan') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" wire:click="tutupForm" class="btn btn-ghost btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </div>
                </form>
            </div>
            <div class="modal-backdrop" wire:click="tutupForm"></div>
        </div>
    @endif

    {{-- Modal konfirmasi hapus --}}
    @if ($confirmDeleteId)
        <div class="modal modal-open" role="dialog" aria-modal="true">
            <div class="modal-box modal-kartu bg-base-100 border border-base-300 shadow-2xl p-6">
                <h3 class="text-lg font-semibold tracking-tight">Hapus mutasi?</h3>
                <p class="py-3 text-sm opacity-80">
                    Mutasi ini akan dihapus. Jika stok menjadi negatif akibat penghapusan, sistem akan menolak.
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="batalHapus" class="btn btn-ghost btn-sm">Batal</button>
                    <button wire:click="hapus" class="btn btn-error btn-sm">Ya, hapus</button>
                </div>
            </div>
            <div class="modal-backdrop" wire:click="batalHapus"></div>
        </div>
    @endif

</div>