<?php

namespace App\Http\Requests\TaAdmin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaDosenRequest extends FormRequest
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
            'DosenID' => ['required', 'string', 'exists:dosen,Login'],
            'Tipe' => ['required', 'in:0,1,2'],
        ];
    }
}
