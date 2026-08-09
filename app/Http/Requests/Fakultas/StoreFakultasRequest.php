<?php

namespace App\Http\Requests\Fakultas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFakultasRequest extends FormRequest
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
            'FakultasID' => ['required', 'string', 'max:20', Rule::unique('fakultas', 'FakultasID')],
            'Nama' => ['required', 'string', 'max:100'],
            'Singkatan' => ['required', 'string', 'max:11'],
            'NamaLengkap' => ['required', 'string', 'max:200'],
            'NamaLengkap_en' => ['nullable', 'string', 'max:200'],
            'Pejabat' => ['nullable', 'string', 'max:200'],
            'Jabatan' => ['nullable', 'string', 'max:200'],
            'Wakil' => ['nullable', 'string', 'max:50'],
            'NIDN' => ['nullable', 'string', 'max:20'],
            'Alamat' => ['nullable', 'string', 'max:200'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'Propinsi' => ['nullable', 'string', 'max:100'],
            'Telepon' => ['nullable', 'string', 'max:50'],
            'Fax' => ['nullable', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:255'],
            'Website' => ['nullable', 'string', 'max:100'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
