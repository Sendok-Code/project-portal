<?php

namespace App\Http\Requests\StatusCuti;

use Illuminate\Foundation\Http\FormRequest;

class ProsesStatusCutiRequest extends FormRequest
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
            'Tanggal' => ['required', 'date'],
            'SK' => ['nullable', 'string', 'max:50'],
            'Perihal' => ['nullable', 'string', 'max:50'],
            'Pejabat' => ['nullable', 'string', 'max:50'],
            'Jabatan' => ['nullable', 'string', 'max:50'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
