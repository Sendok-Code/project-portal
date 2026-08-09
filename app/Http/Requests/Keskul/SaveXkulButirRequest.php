<?php

namespace App\Http\Requests\Keskul;

use Illuminate\Foundation\Http\FormRequest;

class SaveXkulButirRequest extends FormRequest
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
            'Nilai' => ['required', 'integer', 'min:0'],
        ];
    }
}
