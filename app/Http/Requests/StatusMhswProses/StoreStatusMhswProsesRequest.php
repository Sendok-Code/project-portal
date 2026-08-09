<?php

namespace App\Http\Requests\StatusMhswProses;

use Illuminate\Foundation\Http\FormRequest;

class StoreStatusMhswProsesRequest extends FormRequest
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
            'TahunID' => ['required', 'string', 'max:20'],
            'StatusMhswID' => ['required', 'string', 'exists:statusmhsw,StatusMhswID', 'not_in:C'],
            'Tanggal' => ['required', 'date'],
            'SK' => ['nullable', 'string', 'max:50'],
            'Perihal' => ['nullable', 'string', 'max:50'],
            'Pejabat' => ['nullable', 'string', 'max:50'],
            'Jabatan' => ['nullable', 'string', 'max:50'],
            'Keterangan' => ['nullable', 'string'],
        ];
    }
}
