<?php

namespace App\Livewire;

use App\Enums\PeranUser;
use App\Models\User;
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

        return view('livewire.pengguna-index', [
            'pengguna' => $pengguna,
            'daftarPeran' => PeranUser::cases(),
        ])->layout('components.layouts.app', ['title' => 'Kelola Pengguna']);
    }
}
