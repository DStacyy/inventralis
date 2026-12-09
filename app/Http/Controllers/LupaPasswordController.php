<?php

namespace App\Http\Controllers;

use App\Models\PermintaanResetPassword;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LupaPasswordController extends Controller
{
    public function form(): View
    {
        return view('auth.lupa-password');
    }

    public function kirim(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'email.required' => 'Email akun wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ]);

        $user = User::whereRaw('LOWER(email) = ?', [mb_strtolower($data['email'])])->first();

        if ($user) {
            $existing = PermintaanResetPassword::where('user_id', $user->id)
                ->where('status', 'menunggu')
                ->first();

            if ($existing) {
                $existing->update([
                    'catatan' => $data['catatan'] ?: $existing->catatan,
                    'updated_at' => now(),
                ]);
            } else {
                PermintaanResetPassword::create([
                    'user_id' => $user->id,
                    'catatan' => $data['catatan'] ?: null,
                    'status' => 'menunggu',
                ]);
            }
        }

        return back()->with(
            'status',
            'Jika email terdaftar, pengajuan reset password telah dikirim ke Admin. Silakan hubungi Admin untuk mendapatkan password sementara Anda.'
        );
    }
}
