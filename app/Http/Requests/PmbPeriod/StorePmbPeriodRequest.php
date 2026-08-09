<?php

namespace App\Http\Requests\PmbPeriod;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePmbPeriodRequest extends FormRequest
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
            'PMBPeriodID' => ['required', 'string', 'max:50', Rule::unique('pmbperiod', 'PMBPeriodID')],
            'Nama' => ['required', 'string', 'max:100'],
            'Tahun' => ['required', 'integer', 'digits:4'],
            'FormatNoPMB' => ['required', 'string', 'max:20'],
            'TglMulai' => ['nullable', 'date'],
            'TglSelesai' => ['nullable', 'date', 'after_or_equal:TglMulai'],
            'UjianMulai' => ['nullable', 'date'],
            'UjianSelesai' => ['nullable', 'date'],
            'BayarMulai' => ['nullable', 'date'],
            'BayarSelesai' => ['nullable', 'date'],
            'TglMulaiKuliah' => ['nullable', 'date'],
            'BiayaTesKesehatan' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
