<?php

namespace App\Http\Requests\Propinsi;

use Illuminate\Foundation\Http\FormRequest;

class StorePropinsiRequest extends FormRequest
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
            'PropinsiID' => ['required', 'string', 'max:20'],
            'NamaPropinsi' => ['required', 'string', 'max:100'],
            'NamaDaerah' => ['required', 'string', 'max:100'],
        ];
    }
}
