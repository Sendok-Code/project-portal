<?php

namespace App\Http\Requests\DosenEvaluasi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDosenEvaluasiRequest extends FormRequest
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
            'Nama' => ['sometimes', 'required', 'string', 'max:50'],
            'TahunID' => ['sometimes', 'required', 'string', 'max:5'],
            'Catatan' => ['sometimes', 'nullable', 'string', 'max:200'],
            'NA' => ['sometimes', 'nullable', 'in:Y,N'],
        ];
    }
}
