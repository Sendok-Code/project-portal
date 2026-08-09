<?php

namespace App\Http\Requests\WisudaPrasyarat;

use Illuminate\Foundation\Http\FormRequest;

class StoreWisudaPrasyaratRequest extends FormRequest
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
            'PrasyaratID' => ['required', 'string', 'max:50', 'unique:wisudaprasyarat,PrasyaratID'],
            'Nama' => ['required', 'string', 'max:50'],
        ];
    }
}
