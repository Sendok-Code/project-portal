<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMahasiswaRequest extends FormRequest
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
            'Nama' => ['sometimes', 'required', 'string', 'max:100'],
            'ProdiID' => ['sometimes', 'required', 'string', 'exists:prodi,ProdiID'],
            'ProgramID' => ['sometimes', 'nullable', 'string', 'exists:program,ProgramID'],
            'StatusMhswID' => ['sometimes', 'required', 'string', 'exists:statusmhsw,StatusMhswID'],
            'StatusAwalID' => ['sometimes', 'nullable', 'string', 'exists:statusawal,StatusAwalID'],
            'Agama' => ['sometimes', 'nullable', 'string', 'exists:agama,Agama'],
            'KonsentrasiID' => ['sometimes', 'nullable', 'integer', 'exists:konsentrasi,KonsentrasiID'],
            'KelasID' => ['sometimes', 'nullable', 'string', 'exists:kelas,KelasID'],
            'PenasehatAkademik' => ['sometimes', 'nullable', 'string', 'exists:dosen,Login'],
            'Kelamin' => ['sometimes', 'nullable', 'string', 'max:3'],
            'TempatLahir' => ['sometimes', 'nullable', 'string', 'max:50'],
            'TanggalLahir' => ['sometimes', 'nullable', 'date'],
            'Alamat' => ['sometimes', 'nullable', 'string'],
            'Kota' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Propinsi' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Telepon' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Handphone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Email' => ['sometimes', 'nullable', 'email', 'max:100'],
        ];
    }
}
