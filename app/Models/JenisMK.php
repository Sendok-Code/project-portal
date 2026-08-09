<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisMK extends Model
{
    protected $table = 'jenismk';
    protected $primaryKey = 'JenisMKID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['JenisMKID', 'Urutan', 'Singkatan', 'Nama', 'Nama_en', 'ProdiID', 'NA'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('JenisMKID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (JenisMK $jenisMK) {
            if (blank($jenisMK->Nama_en)) {
                $jenisMK->Nama_en = '';
            }
            if (is_null($jenisMK->Urutan)) {
                $jenisMK->Urutan = 0;
            }
        });
    }
}
