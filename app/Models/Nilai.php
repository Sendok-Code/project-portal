<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'NilaiID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'NilaiID', 'KodeID', 'ProdiID', 'Nama', 'Bobot', 'Lulus', 'BisaRemedial',
        'NilaiMin', 'NilaiMax', 'MaxSKS', 'HitungIPK', 'Deskripsi', 'NA',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('NilaiID') ?? 0) + 1;
    }
}
