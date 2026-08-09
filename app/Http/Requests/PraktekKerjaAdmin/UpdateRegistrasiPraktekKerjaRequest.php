<?php

namespace App\Http\Requests\PraktekKerjaAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRegistrasiPraktekKerjaRequest extends FormRequest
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
            'Status' => ['required', 'in:0,1,2'],
            'TglMulai' => ['nullable', 'date'],
            'TglSelesai' => ['nullable', 'date'],
            'NamaPerusahaan' => ['required', 'string', 'max:100'],
            'AlamatPerusahaan' => ['required', 'string', 'max:255'],
            'KotaPerusahaan' => ['nullable', 'string', 'max:100'],
            'TeleponPerusahaan' => ['nullable', 'string', 'max:20'],
            'NamaPekerjaan' => ['required', 'string', 'max:100'],
            'Deskripsi' => ['nullable', 'string'],
            'Pembimbing1' => ['nullable', 'string', 'exists:dosen,Login'],
            'Pembimbing2' => ['nullable', 'string', 'exists:dosen,Login'],
        ];
    }
}
