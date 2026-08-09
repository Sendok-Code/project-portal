<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevisiNilai extends Model
{
    protected $table = 'revisinilai';
    protected $primaryKey = 'RevisiNilaiID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['JadwalID', 'DosenID', 'TahunID', 'Alasan', 'TanggalBuat'];

    protected function casts(): array
    {
        return [
            'TanggalBuat' => 'datetime',
        ];
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'JadwalID', 'JadwalID');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'DosenID', 'Login');
    }

    /**
     * RevisiNilaiID is a plain int PK with no AUTO_INCREMENT (legacy schema),
     * so callers must generate the next value themselves before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('RevisiNilaiID') ?? 0) + 1;
    }
}
