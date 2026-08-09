<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Self-service biodata fields only — deliberately excludes Nama and NIK
 * (identity data that should match official documents, so corrections go
 * through staff) and every academic/administrative field (ProdiID,
 * StatusMhswID, KelasID, etc — staff-only via MahasiswaController).
 */
class UpdateBiodataRequest extends FormRequest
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
            'Kelamin' => ['nullable', 'string', 'max:3'],
            'TempatLahir' => ['nullable', 'string', 'max:50'],
            'TanggalLahir' => ['nullable', 'date'],
            'Agama' => ['nullable', 'string', 'exists:agama,Agama'],
            'Alamat' => ['nullable', 'string'],
            'PropinsiID' => ['nullable', 'string', 'exists:propinsi,PropinsiID', 'required_with:DaerahID'],
            'DaerahID' => ['nullable', 'string', 'exists:propinsi,DaerahID', 'required_with:PropinsiID'],
            'Telepon' => ['nullable', 'string', 'max:50'],
            'Handphone' => ['nullable', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
            'Instagram' => ['nullable', 'string', 'max:100'],
            'Whatsapp' => ['nullable', 'string', 'max:15'],
        ];
    }
}
