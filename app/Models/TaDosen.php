<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Join table overloaded for three roles depending on `Tipe`:
 * 0 = extra/co-advisor, 1 = Seminar Hasil/final-exam panel examiner,
 * 2 = Seminar Proposal panel examiner. Mirrors legacy `tadosen`.
 */
class TaDosen extends Model
{
    protected $table = 'tadosen';
    protected $primaryKey = 'TADosenID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['TAID', 'Tipe', 'MhswID', 'DosenID', 'NA'];

    public function ta()
    {
        return $this->belongsTo(Ta::class, 'TAID', 'TAID');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }
}
