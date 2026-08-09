<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Reference tuition amount per jenjang + program + academic year — a
 * simpler, prodi-independent counterpart to BipotRef.
 */
class BiayaMhswRef extends Model
{
    protected $table = 'biayamhswref';
    protected $primaryKey = 'RefID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['RefID', 'JenjangID', 'ProgramID', 'TahunID', 'Sesi', 'Biaya', 'NA'];

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class, 'JenjangID', 'JenjangID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('RefID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (BiayaMhswRef $ref) {
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($ref->{$attribute})) {
                    $ref->{$attribute} = '';
                }
            }
        });
    }
}
