<?php

namespace App\Http\Requests\Wisudawan;

use Illuminate\Foundation\Http\FormRequest;

class StoreWisudawanRequest extends FormRequest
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
            'WisudaID' => ['required', 'integer', 'exists:wisuda,WisudaID'],
            'Judul' => ['required', 'string'],
            'TglSidang' => ['nullable', 'date'],
            'Pembimbing' => ['nullable', 'string', 'max:50'],
            'Pembimbing2' => ['nullable', 'string', 'max:70'],
            'Toefl' => ['nullable', 'integer', 'min:0'],
            'UkuranToga' => ['nullable', 'string', 'max:5'],
            'UkuranTopi' => ['nullable', 'string', 'max:5'],
        ];
    }
}
