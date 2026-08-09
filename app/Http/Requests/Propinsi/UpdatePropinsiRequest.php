<?php

namespace App\Http\Requests\Propinsi;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropinsiRequest extends FormRequest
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
            'NamaPropinsi' => ['required', 'string', 'max:100'],
            'NamaDaerah' => ['required', 'string', 'max:100'],
        ];
    }
}
