<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Indonesian province + kabupaten/kota reference data. The legacy table is
 * a single flat, denormalized table — one row per (province, kabupaten/kota)
 * pair, not two separate tables (confirmed via legacy `pmb/kabupaten.php`,
 * which just filters this same table by PropinsiID). There's no dedicated
 * primary key column, so DaerahID (unique per kabupaten/kota nationally) is
 * used as one here.
 */
class Propinsi extends Model
{
    protected $table = 'propinsi';
    protected $primaryKey = 'DaerahID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['PropinsiID', 'NamaPropinsi', 'DaerahID', 'NamaDaerah', 'NA'];

    protected static function booted(): void
    {
        static::saving(function (Propinsi $propinsi) {
            foreach (['Luas', 'JmlPenduduk', 'JMDPTTBPRO'] as $attribute) {
                if (blank($propinsi->{$attribute})) {
                    $propinsi->{$attribute} = '';
                }
            }
        });
    }
}
