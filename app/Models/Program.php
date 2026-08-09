<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'program';
    protected $primaryKey = 'ProgramID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['ProgramID', 'Nama', 'KodeID', 'Def', 'Keterangan', 'NA'];

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'ProgramID', 'ProgramID');
    }
}
