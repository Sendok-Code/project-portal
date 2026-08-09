<?php

namespace App\Http\Requests\DosenEvaluasiKategori;

use Illuminate\Foundation\Http\FormRequest;

class StoreDosenEvaluasiKategoriRequest extends FormRequest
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
        ];
    }
}
