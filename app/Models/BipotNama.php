<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Shared catalog of fee component names (e.g. "SPP", "Uang Pangkal", "Denda")
 * referenced by BipotItem templates and Tagihan (bipotmhsw) lines.
 */
class BipotNama extends Model
{
    protected $table = 'bipotnama';
    protected $primaryKey = 'BIPOTNamaID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KodeID', 'RekeningID', 'Urutan', 'Nama', 'Singkatan', 'KodeVirtualAccount', 'TrxID',
        'Baris', 'Detil', 'DefJumlah', 'DefBesar', 'Diskon', 'KenaDenda', 'DipotongBeasiswa',
        'KodeTagihan', 'Catatan', 'NA', 'RekeningBiaya',
    ];

    /**
     * BIPOTNamaID is a plain int PK with no AUTO_INCREMENT (legacy schema),
     * so callers must generate the next value before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('BIPOTNamaID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (BipotNama $nama) {
            foreach (['KodeVirtualAccount', 'KodeTagihan', 'RekeningBiaya'] as $attribute) {
                if (blank($nama->{$attribute})) {
                    $nama->{$attribute} = '';
                }
            }
        });
    }
}
