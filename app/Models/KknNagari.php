<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A KKN placement location ("nagari" — the West Sumatra village-level
 * administrative unit) with its assigned field supervisor (DPL/Dosen).
 */
class KknNagari extends Model
{
    protected $table = 'kkn_nagari';
    protected $primaryKey = 'NagariID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['Nama', 'KabupatenID', 'KecamatanID', 'DosenID', 'NA'];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    public function peserta()
    {
        return $this->hasMany(Kkn::class, 'NagariID', 'NagariID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('NagariID') ?? 0) + 1;
    }
}
