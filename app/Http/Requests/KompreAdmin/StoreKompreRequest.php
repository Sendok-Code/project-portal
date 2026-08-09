<?php

namespace App\Http\Requests\KompreAdmin;

use Illuminate\Foundation\Http\FormRequest;

class StoreKompreRequest extends FormRequest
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
            'MhswID' => ['required', 'string', 'exists:mhsw,MhswID'],
            'NoSK' => ['nullable', 'string', 'max:100'],
            'TanggalDaftar' => ['nullable', 'date'],
            'TanggalUjian' => ['required', 'date'],
            'JamMulai' => ['required'],
            'JamSelesai' => ['required'],
            'RuangID' => ['nullable', 'string', 'exists:ruang,RuangID'],
            'DosenID' => ['nullable', 'string', 'exists:dosen,Login'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
