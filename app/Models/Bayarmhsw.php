<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's payment record against a bill. Only touched here (Mahasiswa
 * Pindahan) to repoint MhswID when a "Mahasiswa Baru?" transfer re-issues
 * the student's identity under a new NIM. Mirrors legacy `bayarmhsw` table.
 */
class Bayarmhsw extends Model
{
    protected $table = 'bayarmhsw';
    protected $primaryKey = 'BayarMhswID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'COAID', 'TahunID', 'RekeningID', 'PMBID', 'MhswID', 'Autodebet', 'TrxID',
        'PMBMhswID', 'Bank', 'BuktiSetoran', 'Tanggal', 'Jumlah', 'JumlahLain', 'CicilanID',
        'Proses', 'Keterangan', 'Cetak', 'NA',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }
}
