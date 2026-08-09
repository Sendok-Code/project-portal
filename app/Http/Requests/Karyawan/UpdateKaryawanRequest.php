<?php

namespace App\Http\Requests\Karyawan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKaryawanRequest extends FormRequest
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
            'password' => ['nullable', 'string', 'min:6'],
            'Nama' => ['required', 'string', 'max:50'],
            'LevelID' => ['required', 'integer', 'exists:level,LevelID'],
            'Jabatan' => ['nullable', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
        ];
    }
}
