<div class="space-y-6 max-w-3xl">

    @if ($user->wajib_ganti_password)
        <div role="alert" class="alert alert-warning">
            <span>Kata sandi Anda baru saja direset oleh Admin. Silakan buat kata sandi baru Anda sendiri di bawah ini sebelum melanjutkan ke halaman lain.</span>
        </div>
    @endif

    {{-- Informasi Akun --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm">
        <div class="card-body p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold">Informasi Akun</h2>
                    <p class="text-sm opacity-70">Perbarui nama tampilan dan email akun Anda.</p>
                </div>
                @if ($user->role)
                    <span class="peran-badge {{ $user->role->kelasBadge() }}">
                        <span class="peran-titik"></span>
                        <span>{{ $user->role->label() }}</span>
                    </span>
                @endif
            </div>

            @if ($pesanProfil)
                <div role="alert" class="alert alert-success">
                    <span>{{ $pesanProfil }}</span>
                </div>
            @endif

            <form wire:submit="simpanProfil" class="space-y-4">
                <label class="block">
                    <span class="text-sm opacity-70 mb-1.5 block">Nama lengkap</span>
                    <input type="text" wire:model="name" class="field" />
                    @error('name') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm opacity-70 mb-1.5 block">Email</span>
                    <input type="email" wire:model="email" class="field font-mono" />
                    @error('email') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </label>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Informasi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Ubah Kata Sandi --}}
    <div class="card bg-base-100 border border-base-300 shadow-sm">
        <div class="card-body p-6 space-y-4">
            <div>
                <h2 class="text-base font-semibold">Ubah Kata Sandi</h2>
                <p class="text-sm opacity-70">Masukkan kata sandi saat ini untuk keamanan sebelum mengganti sandi baru.</p>
            </div>

            @if ($pesanSandi)
                <div role="alert" class="alert alert-success">
                    <span>{{ $pesanSandi }}</span>
                </div>
            @endif

            <form wire:submit="simpanPassword" class="space-y-4">
                <label class="block">
                    <span class="text-sm opacity-70 mb-1.5 block">Kata sandi saat ini</span>
                    <input type="password" wire:model="current_password" autocomplete="current-password"
                        placeholder="Masukkan kata sandi saat ini" class="field" />
                    @error('current_password') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Kata sandi baru</span>
                        <input type="password" wire:model="password" autocomplete="new-password"
                            placeholder="Minimal 8 karakter" class="field" />
                        @error('password') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="text-sm opacity-70 mb-1.5 block">Konfirmasi kata sandi baru</span>
                        <input type="password" wire:model="password_confirmation" autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru" class="field" />
                    </label>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="btn btn-primary btn-sm">Perbarui Kata Sandi</button>
                </div>
            </form>
        </div>
    </div>

</div>
