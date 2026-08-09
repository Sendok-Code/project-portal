<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'KelasID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'KelasID', 'Nama', 'KodeID', 'ProdiID', 'ProgramID', 'TahunID',
        'KapasitasSekarang', 'KapasitasMaksimum', 'NA',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'KelasID', 'KelasID');
    }

    /**
     * KelasID is a plain int PK with no AUTO_INCREMENT (legacy schema), so
     * callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('KelasID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Kelas $kelas) {
            if (blank($kelas->ProgramID)) {
                $kelas->ProgramID = '';
            }
            if (blank($kelas->TahunID)) {
                $kelas->TahunID = '';
            }
            if (is_null($kelas->KapasitasSekarang)) {
                $kelas->KapasitasSekarang = 0;
            }
        });
    }
}
