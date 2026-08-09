<?php

namespace App\Http\Requests\PraktekKerja;

use Illuminate\Foundation\Http\FormRequest;

class StorePraktekKerjaRequest extends FormRequest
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
            'NamaPerusahaan' => ['required', 'string', 'max:100'],
            'AlamatPerusahaan' => ['required', 'string', 'max:255'],
            'KotaPerusahaan' => ['nullable', 'string', 'max:100'],
            'NamaPekerjaan' => ['required', 'string', 'max:100'],
        ];
    }
}
