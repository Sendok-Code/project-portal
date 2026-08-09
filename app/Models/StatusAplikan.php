<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Applicant status lookup with the allowed before/after transition
 * (StatusAplikanBefore/After) used to drive the PMB workflow state machine.
 * Actual per-applicant status history lives in StatusAplikanMhsw.
 */
class StatusAplikan extends Model
{
    protected $table = 'statusaplikan';
    protected $primaryKey = 'StatusAplikanID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'Urutan', 'Nama', 'KodeID', 'StatusAplikanBefore', 'StatusAplikanAfter', 'Keterangan', 'NA',
    ];

    public function riwayat()
    {
        return $this->hasMany(StatusAplikanMhsw::class, 'StatusAplikanID', 'StatusAplikanID');
    }
}
