<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agama extends Model
{
    protected $table = 'agama';
    protected $primaryKey = 'Agama';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['Agama', 'Nama', 'NA', 'KodeID', 'NamaKU', 'AgamaID'];

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'Agama', 'Agama');
    }
}
