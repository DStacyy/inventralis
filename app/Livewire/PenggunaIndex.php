<?php

namespace App\Livewire;

use App\Enums\PeranUser;
use App\Models\PermintaanResetPassword;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class PenggunaIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;
    public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public string $role = 'teknisi';
    public string $password = '';

    public ?int $confirmDeleteId = null;

    // Reset password modal & salin pesan WA
    public ?int $resetUserId = null;
    public string $resetNama = '';
    public string $resetEmail = '';
    public string $resetPasswordBaru = '';
    public bool $resetWajibGanti = true;
    public string $pesanWa = '';

    public string $pesan = '';
    public string $pesanTipe = 'sukses';

    public function mount(): void
    {
        $this->otorisasiAdmin();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function bukaTambah(): void
    {
        $this->otorisasiAdmin();
        $this->resetForm();
        $this->role = PeranUser::Teknisi->value;
        $this->showForm = true;
    }

    public function bukaUbah(int $id): void
    {
        $this->otorisasiAdmin();
        $this->resetForm();

        $user = User::findOrFail($id);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role?->value ?? PeranUser::Teknisi->value;
        $this->showForm = true;
    }

    public function tutupForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    public function simpan(): void
    {
        $this->otorisasiAdmin();

        $isBaru = ! $this->userId;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->userId),
            ],
            'role' => ['required', Rule::enum(PeranUser::class)],
            'password' => $isBaru
                ? ['required', 'string', 'min:8']
                : ['nullable', 'string', 'min:8'],
        ];

        $messages = [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.required' => 'Peran wajib dipilih.',
            'password.required' => 'Kata sandi wajib diisi untuk akun baru.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ];

        $this->validate($rules, $messages);

        if (! $isBaru) {
            $user = User::findOrFail($this->userId);

            // Cegah admin menurunkan perannya sendiri jika ia satu-satunya admin
            if (
                $user->id === auth()->id()
                && $this->role !== PeranUser::Admin->value
                && User::where('role', PeranUser::Admin->value)->count() <= 1
            ) {
                $this->addError('role', 'Tidak dapat mengubah peran karena Anda satu-satunya Admin.');
                return;
            }

            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
            ];

            if ($this->password !== '') {
                $data['password'] = $this->password;
            }

            $user->update($data);
            $this->setPesan("Data pengguna \"{$user->name}\" berhasil diperbarui.");
            $this->tutupForm();
            return;
        }

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'password' => $this->password,
        ]);

        $this->setPesan("Pengguna \"{$user->name}\" ({$user->role->label()}) berhasil ditambahkan.");
        $this->tutupForm();
    }

    public function konfirmasiHapus(int $id): void
    {
        $this->otorisasiAdmin();
        $this->confirmDeleteId = $id;
    }

    public function batalHapus(): void
    {
        $this->confirmDeleteId = null;
    }

    public function hapus(): void
    {
        $this->otorisasiAdmin();

        $user = User::findOrFail($this->confirmDeleteId);
        $this->confirmDeleteId = null;

        if ($user->id === auth()->id()) {
            $this->setPesan('Anda tidak dapat menghapus akun yang sedang digunakan.', 'error');
            return;
        }

        if ($user->isAdmin() && User::where('role', PeranUser::Admin->value)->count() <= 1) {
            $this->setPesan('Tidak dapat menghapus satu-satunya akun Admin.', 'error');
            return;
        }

        $nama = $user->name;
        $user->delete();

        $this->setPesan("Pengguna \"{$nama}\" berhasil dihapus.");
    }

    public function bukaResetPassword(int $id): void
    {
        $this->otorisasiAdmin();
        $user = User::findOrFail($id);

        $this->resetValidation();
        $this->resetUserId = $user->id;
        $this->resetNama = $user->name;
        $this->resetEmail = $user->email;
        $this->resetWajibGanti = true;
        $this->pesanWa = '';
        $this->buatSandiAcak();
    }

    public function buatSandiAcak(): void
    {
        $this->otorisasiAdmin();
        $this->resetPasswordBaru = 'Lab#' . random_int(1000, 9999) . Str::upper(Str::random(2));
    }

    public function simpanResetPassword(): void
    {
        $this->otorisasiAdmin();

        $this->validate([
            'resetPasswordBaru' => ['required', 'string', 'min:8'],
        ], [
            'resetPasswordBaru.required' => 'Password sementara wajib diisi.',
            'resetPasswordBaru.min' => 'Password sementara minimal 8 karakter.',
        ]);

        $user = User::findOrFail($this->resetUserId);

        $user->forceFill([
            'password' => $this->resetPasswordBaru,
            'wajib_ganti_password' => $this->resetWajibGanti,
        ])->save();

        PermintaanResetPassword::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->update([
                'status' => 'selesai',
                'diproses_oleh' => auth()->id(),
                'diproses_pada' => now(),
            ]);

        $catatanGanti = $this->resetWajibGanti
            ? 'Setelah login, Anda akan langsung diminta mengganti password baru.'
            : 'Silakan segera ganti password di menu Profil setelah login.';

        $this->pesanWa = "Halo {$user->name}, password sementara akun Inventralis Anda ({$user->email}): {$this->resetPasswordBaru}. {$catatanGanti}";
        $this->setPesan("Kata sandi \"{$user->name}\" berhasil direset.");
        $this->dispatch('notifikasi-dibaca');
    }

    public function abaikanReset(int $permintaanId): void
    {
        $this->otorisasiAdmin();

        PermintaanResetPassword::whereKey($permintaanId)
            ->where('status', 'menunggu')
            ->update([
                'status' => 'selesai',
                'diproses_oleh' => auth()->id(),
                'diproses_pada' => now(),
            ]);

        $this->setPesan('Pengajuan reset password ditandai selesai.');
        $this->dispatch('notifikasi-dibaca');
    }

    public function tutupReset(): void
    {
        $this->reset(['resetUserId', 'resetNama', 'resetEmail', 'resetPasswordBaru', 'pesanWa']);
        $this->resetWajibGanti = true;
        $this->resetValidation();
    }

    private function otorisasiAdmin(): void
    {
        abort_unless(auth()->user()?->bisaKelolaUser(), 403);
    }

    private function resetForm(): void
    {
        $this->reset(['userId', 'name', 'email', 'role', 'password']);
        $this->role = PeranUser::Teknisi->value;
        $this->resetValidation();
    }

    private function setPesan(string $pesan, string $tipe = 'sukses'): void
    {
        $this->pesan = $pesan;
        $this->pesanTipe = $tipe;
    }

    public function render()
    {
        $pengguna = User::query()
            ->when($this->search, function ($q) {
                $term = '%' . mb_strtolower($this->search) . '%';
                $q->where(function ($q2) use ($term) {
                    $q2->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term]);
                });
            })
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'teknisi' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(10);

        $permintaanReset = PermintaanResetPassword::with('user')
            ->where('status', 'menunggu')
            ->orderByDesc('updated_at')
            ->get();

        return view('livewire.pengguna-index', [
            'pengguna' => $pengguna,
            'daftarPeran' => PeranUser::cases(),
            'permintaanReset' => $permintaanReset,
        ])->layout('components.layouts.app', ['title' => 'Kelola Pengguna']);
    }
}
