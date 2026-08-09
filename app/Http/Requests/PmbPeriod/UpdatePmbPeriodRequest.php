<?php

namespace App\Http\Requests\PmbPeriod;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePmbPeriodRequest extends FormRequest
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
            'Nama' => ['sometimes', 'required', 'string', 'max:100'],
            'TglMulai' => ['sometimes', 'nullable', 'date'],
            'TglSelesai' => ['sometimes', 'nullable', 'date', 'after_or_equal:TglMulai'],
            'UjianMulai' => ['sometimes', 'nullable', 'date'],
            'UjianSelesai' => ['sometimes', 'nullable', 'date'],
            'BayarMulai' => ['sometimes', 'nullable', 'date'],
            'BayarSelesai' => ['sometimes', 'nullable', 'date'],
            'TglMulaiKuliah' => ['sometimes', 'nullable', 'date'],
            'BiayaTesKesehatan' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
