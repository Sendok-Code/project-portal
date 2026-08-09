<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusMhsw extends Model
{
    protected $table = 'statusmhsw';
    protected $primaryKey = 'StatusMhswID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['StatusMhswID', 'KodeID', 'Nama', 'Nilai', 'Keluar', 'Def', 'Lulus', 'NA'];

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'StatusMhswID', 'StatusMhswID');
    }
}
