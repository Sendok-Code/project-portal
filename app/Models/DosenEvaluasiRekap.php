<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Anonymized, aggregated EDOM scores per class (Jadwal) — running sums per
 * question slot (n1..n28, matching the fixed 28-question capacity baked
 * into the legacy schema) plus a respondent counter (nMhsw). Individual
 * student responses are never exposed from here, only the running totals,
 * so a lecturer can never see how one specific student answered.
 */
class DosenEvaluasiRekap extends Model
{
    protected $table = 'dosen_evaluasi_rekap';
    protected $primaryKey = 'JadwalID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $guarded = [];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'JadwalID', 'JadwalID');
    }
}
