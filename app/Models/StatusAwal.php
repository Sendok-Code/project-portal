<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusAwal extends Model
{
    protected $table = 'statusawal';
    protected $primaryKey = 'StatusAwalID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'StatusAwalID', 'KodeID', 'Nama', 'BeliFormulir', 'JalurKhusus', 'TanpaTest', 'Catatan', 'NA',
    ];

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'StatusAwalID', 'StatusAwalID');
    }
}
