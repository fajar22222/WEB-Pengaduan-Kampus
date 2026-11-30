<?php

namespace App\Http\Requests;

use App\Enums\Peran;
use Illuminate\Validation\Rule;

class UpdatePenggunaRequest extends StorePenggunaRequest
{
    public function rules(): array
    {
        $id = $this->route('pengguna')->id_pengguna;

        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('pengguna', 'email')->ignore($id, 'id_pengguna'),
            ],
            'nomor_induk' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('pengguna', 'nomor_induk')->ignore($id, 'id_pengguna'),
            ],
            'peran' => ['required', Rule::in(array_column(Peran::cases(), 'value'))],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}
