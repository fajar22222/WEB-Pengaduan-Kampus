<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_lokasi' => ['required', 'integer', 'exists:lokasi,id_lokasi'],
            'id_kategori' => ['required', 'integer', 'exists:kategori_kerusakan,id_kategori'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_lokasi' => 'lokasi',
            'id_kategori' => 'kategori',
        ];
    }
}
