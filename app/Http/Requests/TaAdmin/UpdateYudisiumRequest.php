<?php

namespace App\Http\Requests\TaAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYudisiumRequest extends FormRequest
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
            'SKYudisium' => ['required', 'string', 'max:100'],
            'TglSKYudisium' => ['required', 'date'],
        ];
    }
}
