<?php

namespace App\Http\Requests;

use App\Enums\Peran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'nomor_induk' => ['nullable', 'string', 'max:30', 'unique:pengguna,nomor_induk'],
            'peran' => ['required', Rule::in(array_column(Peran::cases(), 'value'))],
            'password' => ['required', 'string', 'min:8'],
        ];
    }
}
