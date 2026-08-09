<?php

namespace App\Http\Requests\Dosen;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'Login' => ['required', 'string', 'max:20', Rule::unique('dosen', 'Login')],
            'password' => ['required', 'string', 'min:6'],
            'Nama' => ['required', 'string', 'max:50'],
            'ProdiID' => ['nullable', 'string', 'exists:prodi,ProdiID'],
            'NIDN' => ['nullable', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
            'Handphone' => ['nullable', 'string', 'max:50'],
            'TempatLahir' => ['nullable', 'string', 'max:50'],
            'TanggalLahir' => ['nullable', 'date'],
            'Alamat' => ['nullable', 'string'],
            'Gelar' => ['nullable', 'string', 'max:100'],
            'JenjangID' => ['nullable', 'string', 'max:5'],
        ];
    }
}
