<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One course line inside an MkPaket bundle. Mirrors legacy `mkpaketisi`.
 */
class MkPaketIsi extends Model
{
    protected $table = 'mkpaketisi';
    protected $primaryKey = 'MKPaketIsiID';

    const CREATED_AT = 'TglTambah';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'MKPaketID', 'KurikulumID', 'MKID', 'NA',
    ];

    public function paket()
    {
        return $this->belongsTo(MkPaket::class, 'MKPaketID', 'MKPaketID');
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'MKID', 'MKID');
    }
}
