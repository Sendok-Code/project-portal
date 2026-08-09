<?php

namespace App\Http\Requests\KonversiPindahan;

use Illuminate\Foundation\Http\FormRequest;

class StoreKonversiKrsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'TahunID' => ['required', 'string'],
            'MKID' => ['required', 'exists:mk,MKID'],
            'SetaraKode' => ['required', 'string', 'max:20'],
            'SetaraNama' => ['required', 'string', 'max:100'],
            'SetaraGrade' => ['nullable', 'string', 'max:5'],
            'NilaiID' => ['required', 'exists:nilai,NilaiID'],
        ];
    }
}
