<?php

namespace App\Http\Requests\Cicilan;

use Illuminate\Foundation\Http\FormRequest;

class StoreCicilanRequest extends FormRequest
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
            'TahunID' => ['required', 'string'],
            'Urutan' => ['required', 'integer', 'min:1'],
            'Judul' => ['required', 'string', 'max:50'],
            'DariTanggal' => ['required', 'date'],
            'SampaiTanggal' => ['required', 'date', 'after_or_equal:DariTanggal'],
            'Jumlah' => ['required', 'integer', 'min:0'],
            'Keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
