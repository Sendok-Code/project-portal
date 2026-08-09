<?php

namespace App\Http\Requests\Ta;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaRequest extends FormRequest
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
            'Judul' => ['required', 'string', 'max:500'],
            'Deskripsi' => ['nullable', 'string'],
        ];
    }
}
