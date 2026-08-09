<?php

namespace App\Http\Requests\Identitas;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIdentitasRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:100'],
            'Yayasan' => ['nullable', 'string', 'max:100'],
            'Pejabat' => ['nullable', 'string', 'max:100'],
            'Jabatan' => ['nullable', 'string', 'max:50'],
            'TglMulai' => ['nullable', 'date'],
            'Alamat1' => ['nullable', 'string', 'max:100'],
            'Alamat2' => ['nullable', 'string', 'max:100'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'KodePos' => ['nullable', 'string', 'max:20'],
            'Telepon' => ['nullable', 'string', 'max:20'],
            'Fax' => ['nullable', 'string', 'max:20'],
            'Email' => ['nullable', 'email', 'max:50'],
            'Website' => ['nullable', 'string', 'max:50'],
            'Logo' => ['nullable', 'string', 'max:100'],
            'NoAkreditasi' => ['nullable', 'string', 'max:100'],
            'NoAkta' => ['nullable', 'string', 'max:50'],
            'TglAkta' => ['nullable', 'date'],
            'NoSah' => ['nullable', 'string', 'max:50'],
            'TglSah' => ['nullable', 'date'],
        ];
    }
}
