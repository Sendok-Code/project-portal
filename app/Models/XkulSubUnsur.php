<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Second-level Keskul category, belongs to an Unsur. Mirrors legacy
 * `xkul_subunsur` table.
 *
 * Note: unlike XkulUnsur.NA (enum Y/N), this table's `NA` is a legacy
 * tinyint(1) flag (0=active) — an inconsistency preserved from the
 * original schema rather than silently "fixed" into a different meaning.
 */
class XkulSubUnsur extends Model
{
    protected $table = 'xkul_subunsur';
    protected $primaryKey = 'SubUnsurID';
    public $timestamps = false;

    protected $fillable = ['Nama', 'UnsurID', 'NA', 'English'];

    public function unsur()
    {
        return $this->belongsTo(XkulUnsur::class, 'UnsurID', 'UnsurID');
    }

    public function subSubUnsur()
    {
        return $this->hasMany(XkulSubSubUnsur::class, 'SubUnsurID', 'SubUnsurID');
    }

    protected static function booted(): void
    {
        static::saving(function (XkulSubUnsur $item) {
            if (blank($item->English)) {
                $item->English = '';
            }
            if (is_null($item->NA)) {
                $item->NA = 0;
            }
        });
    }
}
