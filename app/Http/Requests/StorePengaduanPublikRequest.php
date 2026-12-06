<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengaduanPublikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'nomor_induk' => ['nullable', 'string', 'max:30'],
            'peran' => ['required', 'in:mahasiswa,dosen'],
            'lokasi' => ['required', 'string', 'max:255'],
            'id_kategori' => ['required', 'integer', 'exists:kategori_kerusakan,id_kategori'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_kategori' => 'kategori',
            'nomor_induk' => 'nomor induk',
        ];
    }
}
