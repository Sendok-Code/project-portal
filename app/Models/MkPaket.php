<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A predefined bundle of courses (e.g. "Paket Semester 1 Reguler") staff can
 * mass-enroll a cohort into via BatchKrsController, instead of each student
 * building their own KRS one course at a time. Mirrors legacy `mkpaket`.
 */
class MkPaket extends Model
{
    protected $table = 'mkpaket';
    protected $primaryKey = 'MKPaketID';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KodeID', 'ProdiID', 'KurikulumID', 'Nama', 'Deskripsi', 'NA',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function isi()
    {
        return $this->hasMany(MkPaketIsi::class, 'MKPaketID', 'MKPaketID')->where('NA', 'N');
    }

    protected static function booted(): void
    {
        static::saving(function (MkPaket $paket) {
            if (blank($paket->KodeID)) {
                $paket->KodeID = 'UBH';
            }
            if (blank($paket->Deskripsi)) {
                $paket->Deskripsi = '';
            }
        });
    }
}
