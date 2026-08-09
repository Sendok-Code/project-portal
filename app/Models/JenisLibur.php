<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLibur extends Model
{
    protected $table = 'jenislibur';
    protected $primaryKey = 'JenisLiburID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['JenisLiburID', 'Nama', 'Warna', 'Keterangan', 'NA'];

    public function hariLibur()
    {
        return $this->hasMany(HariLibur::class, 'JenisLiburID', 'JenisLiburID');
    }
}
