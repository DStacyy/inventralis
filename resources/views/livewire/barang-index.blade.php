<div class="space-y-4">

    @if ($pesan)
        <div role="alert" class="alert {{ $pesanTipe === 'sukses' ? 'alert-success' : 'alert-error' }}">
            <span>{{ $pesan }}</span>
        </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kode atau nama barang..."
            class="field md:w-80" />

        @if (auth()->user()?->bisaKelolaData())
            <button wire:click="bukaTambah" class="btn btn-primary btn-sm">+ Tambah barang</button>
        @endif
    </div>

    {{-- Tabel --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-fixed w-full min-w-[40rem]">
                <colgroup>
                    <col class="w-[16%]">
                    <col class="w-[40%]">
                    <col class="w-[14%]">
                    <col class="w-[14%]">
                    <col class="w-[16%]">
                </colgroup>
                <thead>
                    <tr class="text-sm opacity-70">
                        <th>Kode</th>
                        <th>Nama barang</th>
                        <th>Satuan</th>
                        <th class="text-right">Sisa stok</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody wire:key="hal-{{ $barang->currentPage() }}" class="isi-tabel">
                    @forelse ($barang as $b)
                        <tr wire:key="barang-{{ $b->id }}" class="h-14 hover:bg-base-200/60">
                            <td class="truncate font-mono text-sm">{{ $b->kode_barang }}</td>
                            <td class="truncate" title="{{ $b->nama_barang }}">{{ $b->nama_barang }}</td>
                            <td class="truncate">{{ $b->satuan }}</td>
                            <td class="text-right tabular-nums">
                                <span class="badge badge-ghost">{{ $sisa[$b->id] ?? 0 }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                @if (auth()->user()?->bisaKelolaData())
                                    <button wire:click="bukaUbah({{ $b->id }})" class="btn btn-ghost btn-xs">Ubah</button>
                                    <button wire:click="konfirmasiHapus({{ $b->id }})"
                                        class="btn btn-ghost btn-xs text-error">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="h-14">
                            <td colspan="5" class="text-center opacity-60">
                                {{ $search !== '' ? 'Tidak ada barang yang cocok dengan pencarian.' : 'Belum ada data barang.' }}
                            </td>
                        </tr>
                    @endforelse

                    @if ($barang->count() > 0)
                        @for ($i = $barang->count(); $i < 10; $i++)
                            <tr class="h-14" aria-hidden="true">
                                <td colspan="5"></td>
                            </tr>
                        @endfor
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $barang->links('partials.paginasi') }}</div>

    {{-- Modal tambah / ubah barang --}}
    @if ($showForm)
        <div class="modal modal-open modal-atas" role="dialog" aria-modal="true">
            <div class="modal-box modal-kartu max-w-md bg-base-100 border border-base-300 shadow-2xl p-6">
                <div class="h-1 rounded-full mb-5 bg-primary"></div>

                <h3 class="text-lg font-semibold tracking-tight mb-5">
                    {{ $barangId ? 'Ubah barang' : 'Tambah barang' }}
                </h3>

                <form wire:submit="simpan" class="space-y-4">
                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Kode barang</span>
                        <input type="text" wire:model="kode_barang" class="field font-mono" />
                        @error('kode_barang') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        @if (!$barangId)
                            <span class="text-xs opacity-60 mt-1.5 block">Kode berikutnya dibuat otomatis. Boleh diganti.</span>
                        @endif
                    </label>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Nama barang</span>
                        <input type="text" wire:model="nama_barang" placeholder="Contoh: Konektor RJ45 Cat6"
                            class="field" />
                        @error('nama_barang') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Satuan</span>
                        <input type="text" wire:model="satuan" placeholder="pcs, roll, botol" class="field" />
                        @error('satuan') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    @if (!$barangId)
                        <div class="pt-3 mt-1 border-t border-base-300 space-y-3">
                            <p class="text-sm font-medium">
                                Stok awal <span class="opacity-60 font-normal">(opsional)</span>
                            </p>

                            <div class="grid grid-cols-2 gap-3 items-start">
                                <label class="block">
                                    <span class="text-xs opacity-70 mb-1.5 block">Jumlah</span>
                                    <input type="number" min="1" wire:model="stok_awal" placeholder="0"
                                        class="field tabular-nums" />
                                    @error('stok_awal') <span class="text-error text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>

                                <div>
                                    <x-kalender label="Tanggal" wire-prop="tanggal_awal" :nilai="$tanggal_awal" lebar="w-full" arah="atas" />
                                    @error('tanggal_awal') <span class="text-error text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <p class="text-xs opacity-60">
                                Dicatat sebagai mutasi masuk dengan keperluan "Stok awal". Kosongkan jika belum ada stok.
                            </p>
                        </div>
                    @endif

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
                <h3 class="text-lg font-semibold tracking-tight">Hapus barang?</h3>
                <p class="py-3 text-sm opacity-80">
                    Barang yang sudah punya riwayat mutasi tidak akan bisa dihapus.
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