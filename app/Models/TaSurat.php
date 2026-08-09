<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Persisted addressee details for a student's "Surat Pengantar" (research
 * permission cover letter) — the only TA document among the six print
 * templates that legacy writes back to the database (`ta_surat` table),
 * so staff don't have to re-type the destination agency every reprint.
 */
class TaSurat extends Model
{
    protected $table = 'ta_surat';
    protected $primaryKey = 'TASuratID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = null;

    protected $fillable = [
        'MhswID', 'Instansi', 'Tujuan', 'cq', 'Kota', 'XEdit',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }
}
