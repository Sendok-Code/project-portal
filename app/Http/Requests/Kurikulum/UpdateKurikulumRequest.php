<?php

namespace App\Http\Requests\Kurikulum;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKurikulumRequest extends FormRequest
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
            'KurikulumKode' => ['nullable', 'string', 'max:20'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'Sesi' => ['nullable', 'string', 'max:50'],
            'JmlSesi' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
