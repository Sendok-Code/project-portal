<?php

namespace App\Http\Requests\TaAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRegistrasiRequest extends FormRequest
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
            'Pembimbing' => ['nullable', 'string', 'exists:dosen,Login'],
            'NoSK' => ['nullable', 'string', 'max:100'],
            'TglMulai' => ['nullable', 'date'],
            'TglSelesai' => ['nullable', 'date'],
        ];
    }
}
