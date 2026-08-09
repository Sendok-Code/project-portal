<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPilihan extends Model
{
    protected $table = 'jenispilihan';
    protected $primaryKey = 'JenisPilihanID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['JenisPilihanID', 'Urutan', 'Singkatan', 'Nama', 'ProdiID', 'TA', 'NA'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('JenisPilihanID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (JenisPilihan $jenisPilihan) {
            if (is_null($jenisPilihan->Urutan)) {
                $jenisPilihan->Urutan = 0;
            }
            if (blank($jenisPilihan->TA)) {
                $jenisPilihan->TA = 'N';
            }
        });
    }
}
