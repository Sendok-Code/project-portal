<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * An evaluation period (EDOM) — the active row (NA='N') for a TahunID
 * governs which student-facing evaluation form is shown. Mirrors legacy
 * `dosenevaluasi` table.
 */
class DosenEvaluasi extends Model
{
    protected $table = 'dosenevaluasi';
    protected $primaryKey = 'EvaluasiID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['Nama', 'TahunID', 'KodeID', 'Catatan', 'NA'];

    public function butir()
    {
        return $this->hasMany(DosenEvaluasiButir::class, 'TahunID', 'TahunID');
    }

    protected static function booted(): void
    {
        static::saving(function (DosenEvaluasi $evaluasi) {
            if (blank($evaluasi->KodeID)) {
                $evaluasi->KodeID = 'UBH';
            }
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($evaluasi->{$attribute})) {
                    $evaluasi->{$attribute} = 'system';
                }
            }
        });
    }
}
