<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ProfilSaya extends Component
{
    public string $name = '';
    public string $email = '';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public string $pesanProfil = '';
    public string $pesanSandi = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function simpanProfil(): void
    {
        $this->pesanProfil = '';
        $user = auth()->user();

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai pengguna lain.',
        ]);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $this->pesanProfil = 'Informasi akun berhasil diperbarui.';
    }

    public function simpanPassword(): void
    {
        $this->pesanSandi = '';
        $user = auth()->user();

        $this->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Kata sandi saat ini tidak sesuai.');
            return;
        }

        $user->forceFill([
            'password' => $this->password,
            'wajib_ganti_password' => false,
        ])->save();

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->resetValidation();
        $this->pesanSandi = 'Kata sandi berhasil diperbarui.';
    }

    public function render()
    {
        return view('livewire.profil-saya', [
            'user' => auth()->user(),
        ])->layout('components.layouts.app', ['title' => 'Profil Saya']);
    }
}
