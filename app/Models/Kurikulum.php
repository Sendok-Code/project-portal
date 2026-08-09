<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    protected $table = 'kurikulum';
    protected $primaryKey = 'KurikulumID';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['KurikulumID', 'KurikulumKode', 'Nama', 'KodeID', 'ProdiID', 'Sesi', 'JmlSesi', 'NA'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'KurikulumID', 'KurikulumID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('KurikulumID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Kurikulum $kurikulum) {
            if (blank($kurikulum->KurikulumKode)) {
                $kurikulum->KurikulumKode = '';
            }
            if (is_null($kurikulum->JmlSesi)) {
                $kurikulum->JmlSesi = 2;
            }
        });
    }
}
