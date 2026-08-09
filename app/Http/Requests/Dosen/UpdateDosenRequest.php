<?php

namespace App\Http\Requests\Dosen;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDosenRequest extends FormRequest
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
            'Nama' => ['sometimes', 'required', 'string', 'max:50'],
            'ProdiID' => ['sometimes', 'nullable', 'string', 'exists:prodi,ProdiID'],
            'NIDN' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Email' => ['sometimes', 'nullable', 'email', 'max:100'],
            'Handphone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'TempatLahir' => ['sometimes', 'nullable', 'string', 'max:50'],
            'TanggalLahir' => ['sometimes', 'nullable', 'date'],
            'Alamat' => ['sometimes', 'nullable', 'string'],
            'Gelar' => ['sometimes', 'nullable', 'string', 'max:100'],
            'JenjangID' => ['sometimes', 'nullable', 'string', 'max:5'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
