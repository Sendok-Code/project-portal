<?php

namespace App\Http\Requests\SkpiPt;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSkpiPtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'PembukaSKPI' => ['nullable', 'string'],
            'PembukaSKPI_en' => ['nullable', 'string'],
            'SK_PT' => ['nullable', 'string', 'max:150'],
            'Nama' => ['nullable', 'string', 'max:150'],
            'Nama_en' => ['nullable', 'string', 'max:150'],
            'SistemPendidikan' => ['nullable', 'string'],
            'SistemPendidikan_en' => ['nullable', 'string'],
        ];
    }
}
