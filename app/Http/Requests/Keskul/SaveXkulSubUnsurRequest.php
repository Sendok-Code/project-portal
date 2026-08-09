<?php

namespace App\Http\Requests\Keskul;

use Illuminate\Foundation\Http\FormRequest;

class SaveXkulSubUnsurRequest extends FormRequest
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
            'Nama' => ['required', 'string'],
            'English' => ['nullable', 'string', 'max:200'],
        ];
    }
}
