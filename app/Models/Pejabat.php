<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pejabat extends Model
{
    protected $table = 'pejabat';
    protected $primaryKey = 'PejabatID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'PejabatID', 'Urutan', 'Nama', 'KodeJabatan', 'Jabatan', 'NIP', 'FakultasID', 'ProdiID', 'NA',
    ];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'FakultasID', 'FakultasID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('PejabatID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Pejabat $pejabat) {
            if (is_null($pejabat->Urutan)) {
                $pejabat->Urutan = 0;
            }
        });
    }
}
