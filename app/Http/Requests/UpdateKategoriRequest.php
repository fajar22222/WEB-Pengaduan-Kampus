<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateKategoriRequest extends StoreKategoriRequest
{
    public function rules(): array
    {
        return [
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_kerusakan', 'nama_kategori')
                    ->ignore($this->route('kategori')->id_kategori, 'id_kategori'),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
