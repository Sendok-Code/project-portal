<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrtuRequest extends FormRequest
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
            'NamaAyah' => ['nullable', 'string', 'max:50'],
            'InstansiAyah' => ['nullable', 'string', 'max:50'],
            'PekerjaanAyah' => ['nullable', 'string', 'max:200'],
            'PangkatGolAyah' => ['nullable', 'string', 'max:50'],
            'NIPAyah' => ['nullable', 'string', 'max:50'],
            'NIKAyah' => ['nullable', 'string', 'max:30'],
            'AgamaAyah' => ['nullable', 'string', 'exists:agama,Agama'],
            'PendidikanAyah' => ['nullable', 'string', 'exists:pendidikanortu,Pendidikan'],
            'HidupAyah' => ['nullable', 'string', 'exists:hidup,Hidup'],
            'PenghasilanAyah' => ['nullable', 'string', 'max:50'],

            'NamaIbu' => ['nullable', 'string', 'max:50'],
            'InstansiIbu' => ['nullable', 'string', 'max:50'],
            'PekerjaanIbu' => ['nullable', 'string', 'max:200'],
            'PangkatGolIbu' => ['nullable', 'string', 'max:50'],
            'NIPIbu' => ['nullable', 'string', 'max:50'],
            'NIKIbu' => ['nullable', 'string', 'max:30'],
            'AgamaIbu' => ['nullable', 'string', 'exists:agama,Agama'],
            'PendidikanIbu' => ['nullable', 'string', 'exists:pendidikanortu,Pendidikan'],
            'HidupIbu' => ['nullable', 'string', 'exists:hidup,Hidup'],
            'PenghasilanIbu' => ['nullable', 'string', 'max:50'],

            'AlamatOrtu' => ['nullable', 'string', 'max:255'],
            'RTOrtu' => ['nullable', 'string', 'max:10'],
            'RWOrtu' => ['nullable', 'string', 'max:10'],
            'KodePosOrtu' => ['nullable', 'string', 'max:50'],
            'PropinsiOrtuID' => ['nullable', 'string', 'exists:propinsi,PropinsiID', 'required_with:DaerahOrtuID'],
            'DaerahOrtuID' => ['nullable', 'string', 'exists:propinsi,DaerahID', 'required_with:PropinsiOrtuID'],
            'NegaraOrtu' => ['nullable', 'string', 'max:50'],
            'TeleponOrtu' => ['nullable', 'string', 'max:50'],
            'HandphoneOrtu' => ['nullable', 'string', 'max:50'],
            'EmailOrtu' => ['nullable', 'email', 'max:100'],
        ];
    }
}
