<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    protected $table = 'rekening';
    protected $primaryKey = 'RekeningID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['RekeningID', 'COAID', 'Nama', 'Bank', 'Cabang', 'Def', 'NA'];

    protected static function booted(): void
    {
        static::saving(function (Rekening $rekening) {
            if (blank($rekening->COAID)) {
                $rekening->COAID = '';
            }
        });
    }
}
