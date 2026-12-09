<div class="space-y-4">

    @if ($pesan)
        <div role="alert" class="alert {{ $pesanTipe === 'sukses' ? 'alert-success' : 'alert-error' }}">
            <span>{{ $pesan }}</span>
        </div>
    @endif

    @if ($permintaanReset->isNotEmpty())
        <div class="card bg-base-100 border border-warning/50 shadow-sm">
            <div class="card-body p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="size-2.5 rounded-full bg-error shrink-0"></span>
                        <h2 class="text-sm font-semibold">Pengajuan Reset Password ({{ $permintaanReset->count() }})</h2>
                    </div>
                    <span class="text-xs opacity-60">Menunggu tindakan Admin</span>
                </div>
                <div class="divide-y divide-base-300">
                    @foreach ($permintaanReset as $req)
                        <div wire:key="reset-req-{{ $req->id }}" class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-medium truncate">
                                    {{ $req->user?->name ?? 'Pengguna' }}
                                    <span class="font-mono text-xs opacity-70 ml-1">{{ $req->user?->email }}</span>
                                </p>
                                <p class="text-xs opacity-60">
                                    {{ $req->catatan ?: 'Tidak ada catatan' }} · {{ $req->updated_at?->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if ($req->user)
                                    <button type="button" wire:click="bukaResetPassword({{ $req->user->id }})"
                                        class="btn btn-primary btn-xs">Proses Reset</button>
                                @endif
                                <button type="button" wire:click="abaikanReset({{ $req->id }})"
                                    class="btn btn-ghost btn-xs opacity-70">Tandai Selesai</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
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
                                    <span class="peran-badge {{ $peran->kelasBadge() }}">
                                        <span class="peran-titik"></span>
                                        <span>{{ $peran->label() }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <button wire:click="bukaUbah({{ $u->id }})" class="btn btn-ghost btn-xs">Ubah</button>
                                @if ($u->id !== auth()->id())
                                    <button wire:click="bukaResetPassword({{ $u->id }})" class="btn btn-ghost btn-xs">Reset</button>
                                    <button wire:click="konfirmasiHapus({{ $u->id }})"
                                        class="btn btn-ghost btn-xs text-error">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="h-14">
                            <td colspan="4" class="text-center opacity-60">
                                {{ $search !== '' ? 'Tidak ada pengguna yang cocok dengan pencarian.' : 'Belum ada data pengguna.' }}
                            </td>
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
        <div class="modal modal-open modal-atas" role="dialog" aria-modal="true">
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

                    <div class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Peran</span>
                        <div class="dd-wrap"
                            wire:key="dd-peran-{{ $userId ?? 'baru' }}-{{ $role }}"
                            x-data="dropdownSederhana(
                                @js(collect($daftarPeran)->map(fn($opsi) => ['id' => $opsi->value, 'label' => $opsi->label()])->values()->all()),
                                @js($role)
                            )"
                            @click.outside="open = false"
                            @keydown.escape.window="open = false"
                            x-on:dd-pilih="$wire.set('role', $event.detail.id)">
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
                                        <svg x-show="b.id == id" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                        @error('role') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        <span class="text-xs opacity-60 mt-1.5 block">
                            Admin kelola penuh &amp; user. Teknisi kelola data &amp; mutasi. Viewer hanya lihat &amp; ekspor rekap.
                        </span>
                    </div>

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

    {{-- Modal Reset Password + Salin Pesan WA --}}
    @if ($resetUserId)
        <div class="modal modal-open modal-atas" role="dialog" aria-modal="true">
            <div class="modal-box modal-kartu max-w-md bg-base-100 border border-base-300 shadow-2xl p-6">
                <div class="h-1 rounded-full mb-5 bg-primary"></div>

                <h3 class="text-lg font-semibold tracking-tight mb-1">Reset Kata Sandi</h3>
                <p class="text-sm opacity-70 mb-4">{{ $resetNama }} (<span class="font-mono">{{ $resetEmail }}</span>)</p>

                @if ($pesanWa === '')
                    <form wire:submit="simpanResetPassword" class="space-y-4">
                        <label class="block">
                            <span class="text-sm opacity-70 mb-1.5 block">Password sementara</span>
                            <div class="flex gap-2">
                                <input type="text" wire:model="resetPasswordBaru" class="field font-mono flex-1"
                                    placeholder="Minimal 8 karakter" />
                                <button type="button" wire:click="buatSandiAcak" class="btn btn-ghost btn-sm shrink-0">
                                    Buat Acak
                                </button>
                            </div>
                            @error('resetPasswordBaru') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="resetWajibGanti" class="checkbox checkbox-sm checkbox-primary" />
                            <span class="text-sm opacity-80">Wajibkan ganti password saat login berikutnya</span>
                        </label>

                        <div class="modal-action mt-6">
                            <button type="button" wire:click="tutupReset" class="btn btn-ghost">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan &amp; Reset</button>
                        </div>
                    </form>
                @else
                    <div class="space-y-4" x-data="{ disalin: false }">
                        <div class="rounded-lg border border-success/40 bg-success/10 p-3 text-sm text-success">
                            Password sementara aktif! Salin pesan di bawah lalu kirimkan ke pengguna (misalnya lewat WhatsApp).
                        </div>

                        <textarea readonly rows="4" class="field font-mono text-xs w-full">{{ $pesanWa }}</textarea>

                        <div class="modal-action mt-4">
                            <button type="button"
                                @click="navigator.clipboard.writeText(@js($pesanWa)); disalin = true; setTimeout(() => disalin = false, 2000)"
                                class="btn btn-primary btn-sm">
                                <span x-text="disalin ? 'Tersalin!' : 'Salin Pesan WA'"></span>
                            </button>
                            <button type="button" wire:click="tutupReset" class="btn btn-ghost btn-sm">Tutup</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Konfirmasi hapus --}}
    @if ($confirmDeleteId)
        <div class="modal modal-open" role="dialog" aria-modal="true">
            <div class="modal-box modal-kartu max-w-sm bg-base-100 border border-base-300 shadow-2xl p-6">
                <div class="h-1 rounded-full mb-5 bg-error"></div>
                <h3 class="text-lg font-semibold tracking-tight mb-2">Hapus pengguna?</h3>
                <p class="text-sm opacity-70">Akun ini akan dihapus permanen dan tidak bisa login kembali. Riwayat mutasi tetap tercatat.</p>
                <div class="modal-action mt-6">
                    <button type="button" wire:click="batalHapus" class="btn btn-ghost">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-error">Ya, hapus</button>
                </div>
            </div>
        </div>
    @endif

</div>
