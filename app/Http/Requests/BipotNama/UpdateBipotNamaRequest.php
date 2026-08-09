<?php

namespace App\Http\Requests\BipotNama;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBipotNamaRequest extends FormRequest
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
            'Singkatan' => ['nullable', 'string', 'max:20'],
            'RekeningID' => ['nullable', 'string', 'exists:rekening,RekeningID'],
            'TrxID' => ['required', 'in:1,-1'],
            'Urutan' => ['nullable', 'integer'],
            'Diskon' => ['required', 'in:Y,N'],
            'KenaDenda' => ['required', 'in:Y,N'],
            'DipotongBeasiswa' => ['required', 'in:Y,N'],
            'Catatan' => ['nullable', 'string'],
        ];
    }
}
