<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A single item on the graduation clearance checklist (e.g. "Bebas
 * Pustaka", "Bebas Labor", "Bebas Administrasi Fakultas") — institution-wide
 * master data, checked off per-student on Wisudawan.Prasyarat. Mirrors
 * legacy `wisudaprasyarat` table, managed via `baa/wisuda.php` "Prasyarat" tab.
 */
class WisudaPrasyarat extends Model
{
    protected $table = 'wisudaprasyarat';
    protected $primaryKey = 'PrasyaratID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['PrasyaratID', 'KodeID', 'Nama', 'LoginBuat', 'LoginEdit', 'NA'];

    protected static function booted(): void
    {
        static::saving(function (WisudaPrasyarat $item) {
            if (blank($item->KodeID)) {
                $item->KodeID = 'UBH';
            }
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
            if (blank($item->TglBuat)) {
                $item->TglBuat = now()->toDateString();
            }
            $item->TglEdit = now()->toDateString();
        });
    }
}
