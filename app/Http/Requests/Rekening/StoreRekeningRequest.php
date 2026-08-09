<?php

namespace App\Http\Requests\Rekening;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRekeningRequest extends FormRequest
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
            'RekeningID' => ['required', 'string', 'max:50', Rule::unique('rekening', 'RekeningID')],
            'COAID' => ['nullable', 'string', 'max:10'],
            'Nama' => ['required', 'string', 'max:50'],
            'Bank' => ['required', 'string', 'max:50'],
            'Cabang' => ['nullable', 'string', 'max:100'],
            'Def' => ['required', 'in:Y,N'],
        ];
    }
}
