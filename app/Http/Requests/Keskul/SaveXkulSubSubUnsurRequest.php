<?php

namespace App\Http\Requests\Keskul;

use Illuminate\Foundation\Http\FormRequest;

class SaveXkulSubSubUnsurRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:100'],
            'English' => ['nullable', 'string'],
        ];
    }
}
