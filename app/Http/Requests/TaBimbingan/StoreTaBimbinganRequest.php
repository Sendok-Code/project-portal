<?php

namespace App\Http\Requests\TaBimbingan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaBimbinganRequest extends FormRequest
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
            'TglBimbingan' => ['required', 'date'],
            'Catatan' => ['required', 'string'],
            'Tipe' => ['required', 'in:1,2'],
        ];
    }
}
