<?php

namespace App\Http\Requests\Wisuda;

use Illuminate\Foundation\Http\FormRequest;

class StoreWisudaRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'max:50'],
            'Nama' => ['required', 'string', 'max:50'],
            'TglMulai' => ['nullable', 'date'],
            'TglSelesai' => ['nullable', 'date'],
            'TglSidang' => ['nullable', 'date'],
            'TglWisuda' => ['nullable', 'date'],
            'PeriodeID' => ['required', 'string', 'max:12'],
        ];
    }
}
