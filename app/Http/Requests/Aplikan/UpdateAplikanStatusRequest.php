<?php

namespace App\Http\Requests\Aplikan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAplikanStatusRequest extends FormRequest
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
            'StatusAplikanID' => ['required', 'string', 'exists:statusaplikan,StatusAplikanID'],
            'Catatan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
