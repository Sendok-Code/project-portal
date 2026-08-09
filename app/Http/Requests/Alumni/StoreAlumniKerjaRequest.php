<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlumniKerjaRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:50'],
            'Jabatan' => ['nullable', 'string', 'max:50'],
            'Alamat' => ['nullable', 'string', 'max:255'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'MulaiKerja' => ['nullable', 'date'],
            'KeluarKerja' => ['nullable', 'date'],
            'GajiPertama' => ['nullable', 'integer', 'min:0'],
            'StatusKerja' => ['required', 'in:K,T,N'],
        ];
    }
}
