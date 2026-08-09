<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Reference tuition amount for a fee component, scoped to a specific
 * intake year (Angkatan) + prodi + program — used to auto-populate the
 * Bipot fee schema for new cohorts.
 */
class BipotRef extends Model
{
    protected $table = 'bipotref';
    protected $primaryKey = 'BIPOTRefID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'BIPOTRefID', 'BIPOTNamaID', 'Angkatan', 'TahunID', 'ProdiID', 'ProgramID',
        'Biaya', 'Cicilan1', 'Cicilan2', 'Cicilan3', 'Urutan', 'RekeningID', 'NA',
    ];

    public function bipotNama()
    {
        return $this->belongsTo(BipotNama::class, 'BIPOTNamaID', 'BIPOTNamaID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function rekening()
    {
        return $this->belongsTo(Rekening::class, 'RekeningID', 'RekeningID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('BIPOTRefID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (BipotRef $ref) {
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($ref->{$attribute})) {
                    $ref->{$attribute} = '';
                }
            }
            foreach (['Cicilan1', 'Cicilan2', 'Cicilan3', 'Urutan'] as $attribute) {
                if (is_null($ref->{$attribute})) {
                    $ref->{$attribute} = 0;
                }
            }
        });
    }
}
