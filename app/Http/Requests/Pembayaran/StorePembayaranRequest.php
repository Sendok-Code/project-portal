<?php

namespace App\Http\Requests\Pembayaran;

use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranRequest extends FormRequest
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
            'RekeningID' => ['required', 'string', 'max:50'],
            'Bank' => ['nullable', 'string', 'max:50'],
            'BuktiSetoran' => ['nullable', 'string', 'max:30'],
            'Tanggal' => ['required', 'date'],
            'Keterangan' => ['nullable', 'string', 'max:255'],
            'alokasi' => ['required', 'array', 'min:1'],
            'alokasi.*' => ['required', 'integer', 'min:0'],
        ];
    }
}
