<?php

namespace App\Http\Requests\BipotItem;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBipotItemRequest extends FormRequest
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
            'BIPOTNamaID' => ['required', 'integer', 'exists:bipotnama,BIPOTNamaID'],
            'TambahanNama' => ['nullable', 'string', 'max:100'],
            'TrxID' => ['required', 'in:1,-1'],
            'Jumlah' => ['required', 'integer', 'min:0'],
            'Prioritas' => ['nullable', 'integer'],
            'Otomatis' => ['required', 'in:Y,N'],
            'PerMataKuliah' => ['required', 'in:Y,N'],
            'PerSKS' => ['required', 'in:Y,N'],
            'PerSKSPraktek' => ['required', 'in:Y,N'],
            'PerLab' => ['required', 'in:Y,N'],
            'Remedial' => ['required', 'in:Y,N'],
            'PraktekKerja' => ['required', 'in:Y,N'],
            'PerSkripsi' => ['required', 'in:Y,N'],
            'KaliSesi' => ['nullable', 'integer', 'min:0'],
            'MulaiSesi' => ['nullable', 'integer', 'min:0'],
            'StatusMhswID' => ['nullable', 'string', 'exists:statusmhsw,StatusMhswID'],
            'StatusAwalID' => ['nullable', 'string', 'exists:statusawal,StatusAwalID'],
            'GunakanGradeIPK' => ['required', 'in:Y,N'],
            'GradeIPK' => ['nullable', 'string', 'exists:gradeipk,GradeIPK'],
        ];
    }
}
