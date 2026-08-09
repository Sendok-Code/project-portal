<?php

namespace App\Http\Requests\Wisuda;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWisudaRequest extends FormRequest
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
            'TglMulai' => ['sometimes', 'nullable', 'date'],
            'TglSelesai' => ['sometimes', 'nullable', 'date'],
            'TglSidang' => ['sometimes', 'nullable', 'date'],
            'TglWisuda' => ['sometimes', 'nullable', 'date'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
