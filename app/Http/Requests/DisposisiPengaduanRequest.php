<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DisposisiPengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_petugas' => [
                'required',
                'integer',
                Rule::exists('pengguna', 'id_pengguna')->where('peran', 'petugas'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_petugas.required' => 'Petugas wajib dipilih.',
            'id_petugas.exists' => 'Petugas yang dipilih tidak valid.',
        ];
    }
}
