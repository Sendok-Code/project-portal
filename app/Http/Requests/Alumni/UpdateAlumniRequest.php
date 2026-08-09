<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAlumniRequest extends FormRequest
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
            'Alamat' => ['nullable', 'string', 'max:255'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'KodePos' => ['nullable', 'string', 'max:50'],
            'Propinsi' => ['nullable', 'string', 'max:50'],
            'Negara' => ['nullable', 'string', 'max:50'],
            'Telepon' => ['nullable', 'string', 'max:50'],
            'Handphone' => ['nullable', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
            'SudahBekerja' => ['required', 'in:Y,N'],
            'MasaTungguKerja' => ['nullable', 'integer', 'min:0'],
            'GajiPertama' => ['nullable', 'integer', 'min:0'],
            'DeskripsiSingkat' => ['nullable', 'string'],
        ];
    }
}
