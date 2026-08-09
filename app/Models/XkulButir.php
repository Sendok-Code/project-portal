<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Leaf-level Keskul catalog item — the actual point value a student's
 * submission gets, pulled automatically from `Nilai` when they pick this
 * Butir (not entered by the student). Mirrors legacy `xkul_butir` table.
 */
class XkulButir extends Model
{
    protected $table = 'xkul_butir';
    protected $primaryKey = 'ButirID';
    public $timestamps = false;

    protected $fillable = ['Nama', 'SubSubUnsurID', 'Nilai', 'NA'];

    public function subSubUnsur()
    {
        return $this->belongsTo(XkulSubSubUnsur::class, 'SubSubUnsurID', 'SubSubUnsurID');
    }

    protected static function booted(): void
    {
        static::saving(function (XkulButir $item) {
            if (is_null($item->NA)) {
                $item->NA = 0;
            }
            if (is_null($item->Nilai)) {
                $item->Nilai = 0;
            }
        });
    }
}
