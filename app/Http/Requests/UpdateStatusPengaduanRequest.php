<?php

namespace App\Http\Requests;

use App\Enums\StatusPengaduan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusPengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->adalahAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_column(StatusPengaduan::cases(), 'value'))],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'id_petugas' => ['nullable', 'integer', Rule::exists('pengguna', 'id_pengguna')->where('peran', 'petugas')],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_petugas' => 'petugas',
        ];
    }
}
