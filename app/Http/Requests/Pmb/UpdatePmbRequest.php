<?php

namespace App\Http\Requests\Pmb;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePmbRequest extends FormRequest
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
            'TanggalUjian' => ['sometimes', 'nullable', 'date'],
            'NilaiUjian' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'NilaiUjianTotal' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'GradeNilai' => ['sometimes', 'nullable', 'string', 'max:5'],
            'LulusUjian' => ['sometimes', 'required', 'in:Y,N'],
            'SyaratLengkap' => ['sometimes', 'required', 'in:Y,N'],
            'SudahBayar' => ['sometimes', 'required', 'in:Y,N,R'],
            'ukt_verified_group' => ['sometimes', 'nullable', 'string', 'max:20'],
            'ukt_verified_amount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'ukt_verified_status' => ['sometimes', 'required', 'string', 'max:20'],
            'ukt_note' => ['sometimes', 'nullable', 'string'],
            'Catatan' => ['sometimes', 'nullable', 'string', 'max:255'],
            'NA' => ['sometimes', 'required', 'in:Y,N'],
        ];
    }
}
