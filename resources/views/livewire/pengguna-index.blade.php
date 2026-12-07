<div class="space-y-4">

    @if ($pesan)
        <div role="alert" class="alert {{ $pesanTipe === 'sukses' ? 'alert-success' : 'alert-error' }}">
            <span>{{ $pesan }}</span>
        </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email pengguna..."
            class="field md:w-80" />

        <button wire:click="bukaTambah" class="btn btn-primary btn-sm">+ Tambah pengguna</button>
    </div>

    {{-- Tabel --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-fixed w-full min-w-[42rem]">
                <colgroup>
                    <col class="w-[26%]">
                    <col class="w-[36%]">
                    <col class="w-[18%]">
                    <col class="w-[20%]">
                </colgroup>
                <thead>
                    <tr class="text-sm opacity-70">
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody wire:key="hal-{{ $pengguna->currentPage() }}" class="isi-tabel">
                    @forelse ($pengguna as $u)
                        @php $peran = $u->role; @endphp
                        <tr wire:key="pengguna-{{ $u->id }}" class="h-14 hover:bg-base-200/60">
                            <td class="truncate font-medium" title="{{ $u->name }}">
                                {{ $u->name }}
                                @if ($u->id === auth()->id())
                                    <span class="badge badge-ghost badge-xs ml-1 opacity-70">Anda</span>
                                @endif
                            </td>
                            <td class="truncate font-mono text-sm opacity-80" title="{{ $u->email }}">{{ $u->email }}</td>
                            <td>
                                @if ($peran)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-base-300 bg-base-200/60 px-2.5 py-0.5 text-xs font-medium">
                                        <span class="size-2 rounded-full {{ $peran->warnaTitik() }}"></span>
                                        {{ $peran->label() }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <button wire:click="bukaUbah({{ $u->id }})" class="btn btn-ghost btn-xs">Ubah</button>
                                @if ($u->id !== auth()->id())
                                    <button wire:click="konfirmasiHapus({{ $u->id }})"
                                        class="btn btn-ghost btn-xs text-error">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="h-14">
                            <td colspan="4" class="text-center opacity-60">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse

                    @if ($pengguna->count() > 0)
                        @for ($i = $pengguna->count(); $i < 10; $i++)
                            <tr class="h-14" aria-hidden="true">
                                <td colspan="4"></td>
                            </tr>
                        @endfor
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $pengguna->links('partials.paginasi') }}</div>

    {{-- Modal tambah / ubah pengguna --}}
    @if ($showForm)
        <div class="modal modal-open modal-atas">
            <div class="modal-box modal-kartu max-w-md bg-base-100 border border-base-300 shadow-2xl p-6">
                <div class="h-1 rounded-full mb-5 bg-primary"></div>

                <h3 class="text-lg font-semibold tracking-tight mb-5">
                    {{ $userId ? 'Ubah pengguna' : 'Tambah pengguna' }}
                </h3>

                <form wire:submit="simpan" class="space-y-4">
                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Nama lengkap</span>
                        <input type="text" wire:model="name" placeholder="Contoh: Dimas Pratama" class="field" />
                        @error('name') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Email</span>
                        <input type="email" wire:model="email" placeholder="nama@inventralis.test" class="field font-mono" />
                        @error('email') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Peran</span>
                        <select wire:model="role" class="field">
                            @foreach ($daftarPeran as $opsi)
                                <option value="{{ $opsi->value }}">{{ $opsi->label() }}</option>
                            @endforeach
                        </select>
                        @error('role') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        <span class="text-xs opacity-60 mt-1.5 block">
                            Admin kelola penuh &amp; user. Teknisi kelola data &amp; mutasi. Viewer hanya lihat &amp; ekspor rekap.
                        </span>
                    </label>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">
                            Kata sandi
                            @if ($userId)
                                <span class="opacity-60 font-normal">(kosongkan jika tidak diubah)</span>
                            @endif
                        </span>
                        <input type="password" wire:model="password" placeholder="Minimal 8 karakter" class="field" />
                        @error('password') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <div class="modal-action mt-6">
                        <button type="button" wire:click="tutupForm" class="btn btn-ghost">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Konfirmasi hapus --}}
    @if ($confirmDeleteId)
        <div class="modal modal-open modal-atas">
            <div class="modal-box modal-kartu max-w-sm bg-base-100 border border-base-300 shadow-2xl p-6">
                <div class="h-1 rounded-full mb-5 bg-error"></div>
                <h3 class="text-lg font-semibold tracking-tight mb-2">Hapus pengguna?</h3>
                <p class="text-sm opacity-70">Akun ini akan dihapus permanen dan tidak bisa login kembali. Riwayat mutasi tetap tercatat.</p>
                <div class="modal-action mt-6">
                    <button type="button" wire:click="batalHapus" class="btn btn-ghost">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-error">Hapus</button>
                </div>
            </div>
        </div>
    @endif

</div>
