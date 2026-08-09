<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Degree level lookup (e.g. S1, S2, D3), referenced by Prodi.JenjangID.
 */
class Jenjang extends Model
{
    protected $table = 'jenjang';
    protected $primaryKey = 'JenjangID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['JenjangID', 'KodeID', 'Nama', 'Keterangan', 'Jenjang', 'Nama_en', 'Def', 'NA'];

    public function prodi()
    {
        return $this->hasMany(Prodi::class, 'JenjangID', 'JenjangID');
    }

    protected static function booted(): void
    {
        static::saving(function (Jenjang $jenjang) {
            foreach (['Jenjang', 'Nama_en'] as $attribute) {
                if (blank($jenjang->{$attribute})) {
                    $jenjang->{$attribute} = '';
                }
            }
        });
    }
}
