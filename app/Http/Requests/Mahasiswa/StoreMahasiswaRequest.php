<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMahasiswaRequest extends FormRequest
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
            'MhswID' => ['required', 'string', 'max:50', Rule::unique('mhsw', 'MhswID')],
            'Login' => ['required', 'string', 'max:20', Rule::unique('mhsw', 'Login')],
            'password' => ['required', 'string', 'min:6'],
            'Nama' => ['required', 'string', 'max:100'],
            'ProdiID' => ['required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['nullable', 'string', 'exists:program,ProgramID'],
            'StatusMhswID' => ['required', 'string', 'exists:statusmhsw,StatusMhswID'],
            'StatusAwalID' => ['nullable', 'string', 'exists:statusawal,StatusAwalID'],
            'Agama' => ['nullable', 'string', 'exists:agama,Agama'],
            'TahunID' => ['nullable', 'string', 'max:50'],
            'TanggalMasuk' => ['required', 'date'],
            'Kelamin' => ['nullable', 'string', 'max:3'],
            'TempatLahir' => ['nullable', 'string', 'max:50'],
            'TanggalLahir' => ['nullable', 'date'],
            'Alamat' => ['nullable', 'string'],
            'Kota' => ['nullable', 'string', 'max:50'],
            'Telepon' => ['nullable', 'string', 'max:50'],
            'Handphone' => ['nullable', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
        ];
    }
}
