<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's individual line-item bill instance generated from a Bipot fee
 * scheme. Only touched here (Mahasiswa Pindahan) to repoint MhswID/ProdiID
 * when a "Mahasiswa Baru?" transfer effectively re-issues the student's
 * identity under a new NIM. Mirrors legacy `bipotmhsw` table.
 */
class Bipotmhsw extends Model
{
    protected $table = 'bipotmhsw';
    protected $primaryKey = 'BIPOTMhswID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'COAID', 'PMBMhswID', 'PMBID', 'MhswID', 'Prodi', 'Fakultas', 'NamaMhs',
        'Sesi', 'TahunID', 'BIPOT2ID', 'BIPOTNamaID', 'TambahanNama', 'Nama', 'TrxID',
        'Jumlah', 'Besar', 'Dibayar', 'Dispensasi', 'NomerDispensasi', 'Catatan', 'Draft', 'NA',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }
}
