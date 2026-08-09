<?php

namespace App\Http\Requests\Kampus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKampusRequest extends FormRequest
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
            'Nama' => ['required', 'string', 'max:50'],
            'Kode' => ['required', 'string', 'max:4'],
            'Alamat' => ['nullable', 'string', 'max:255'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'Telepon' => ['nullable', 'string', 'max:50'],
            'Fax' => ['nullable', 'string', 'max:50'],
        ];
    }
}
