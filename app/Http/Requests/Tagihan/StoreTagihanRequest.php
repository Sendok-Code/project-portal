<?php

namespace App\Http\Requests\Tagihan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagihanRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'exists:tahun,TahunID'],
            'BIPOTNamaID' => ['required', 'integer', 'exists:bipotnama,BIPOTNamaID'],
            'TrxID' => ['required', 'in:1,-1'],
            'Jumlah' => ['required', 'integer', 'min:1'],
            'Besar' => ['required', 'integer', 'min:0'],
            'Catatan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
