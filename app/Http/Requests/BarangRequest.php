<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return self::rulesFor(null);
    }

    /**
     * Aturan data master. $id diisi saat mengubah, agar kode miliknya sendiri
     * tidak dianggap duplikat.
     */
    public static function rulesFor(?int $id = null): array
    {
        return [
            'kode_barang' => ['required', 'string', 'max:50', \Illuminate\Validation\Rule::unique('barang', 'kode_barang')->ignore($id)],
            'nama_barang' => ['required', 'string', 'max:255'],
            'satuan'      => ['required', 'string', 'max:30'],
        ];
    }

    /**
     * Aturan stok awal, hanya dipakai saat menambah barang baru.
     */
    public static function rulesStokAwal(): array
    {
        return [
            'stok_awal'    => ['nullable', 'integer', 'min:1'],
            'tanggal_awal' => ['required_with:stok_awal', 'nullable', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique'   => 'Kode barang ini sudah dipakai.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'satuan.required'      => 'Satuan wajib diisi, misalnya pcs atau roll.',
            'stok_awal.integer'    => 'Stok awal harus berupa angka bulat.',
            'stok_awal.min'        => 'Stok awal minimal 1, atau kosongkan jika tidak ada.',
            'tanggal_awal.required_with' => 'Isi tanggal stok awal.',
            'tanggal_awal.before_or_equal' => 'Tanggal stok awal tidak boleh di masa depan.',
        ];
    }
}