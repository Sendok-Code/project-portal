<?php

namespace App\Http\Requests\DosenEvaluasi;

use Illuminate\Foundation\Http\FormRequest;

class StoreDosenEvaluasiRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'max:5'],
            'Catatan' => ['nullable', 'string', 'max:200'],
            'NA' => ['nullable', 'in:Y,N'],
        ];
    }
}
