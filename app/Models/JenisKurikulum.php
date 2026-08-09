<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKurikulum extends Model
{
    protected $table = 'jeniskurikulum';
    protected $primaryKey = 'JenisKurikulumID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['JenisKurikulumID', 'Singkatan', 'Nama', 'ProdiID', 'NA'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('JenisKurikulumID') ?? 0) + 1;
    }
}
