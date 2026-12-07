<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MutasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_barang'    => ['required', 'exists:barang,id'],
            'jenis_mutasi' => ['required', Rule::in(['Masuk', 'Keluar'])],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'tanggal'      => ['required', 'date'],
            'keperluan'    => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_barang.required'    => 'Pilih barang terlebih dahulu.',
            'id_barang.exists'      => 'Barang tidak ditemukan.',
            'jenis_mutasi.required' => 'Pilih jenis mutasi.',
            'jenis_mutasi.in'       => 'Jenis mutasi hanya boleh Masuk atau Keluar.',
            'jumlah.required'       => 'Jumlah wajib diisi.',
            'jumlah.integer'        => 'Jumlah harus berupa angka bulat.',
            'jumlah.min'            => 'Jumlah minimal 1.',
            'tanggal.required'      => 'Tanggal wajib diisi.',
            'tanggal.date'          => 'Format tanggal tidak valid.',
        ];
    }
}