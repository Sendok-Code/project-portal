<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsentrasi extends Model
{
    protected $table = 'konsentrasi';
    protected $primaryKey = 'KonsentrasiID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['KonsentrasiID', 'KonsentrasiKode', 'Nama', 'Nama_en', 'KodeID', 'ProdiID', 'Keterangan', 'NA'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mhsw::class, 'KonsentrasiID', 'KonsentrasiID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('KonsentrasiID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Konsentrasi $konsentrasi) {
            foreach (['Nama_en', 'KonsentrasiKode'] as $attribute) {
                if (blank($konsentrasi->{$attribute})) {
                    $konsentrasi->{$attribute} = '';
                }
            }
        });
    }
}
