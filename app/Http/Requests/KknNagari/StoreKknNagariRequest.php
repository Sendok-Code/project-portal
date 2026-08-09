<?php

namespace App\Http\Requests\KknNagari;

use Illuminate\Foundation\Http\FormRequest;

class StoreKknNagariRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:200'],
            'KabupatenID' => ['nullable', 'integer'],
            'KecamatanID' => ['nullable', 'integer'],
            'DosenID' => ['nullable', 'string', 'exists:dosen,Login'],
        ];
    }
}
