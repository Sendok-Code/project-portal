<?php

namespace App\Http\Requests\WisudawanAdmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrasyaratRequest extends FormRequest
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
            'Prasyarat' => ['nullable', 'array'],
            'Prasyarat.*' => ['string', 'exists:wisudaprasyarat,PrasyaratID'],
        ];
    }
}
