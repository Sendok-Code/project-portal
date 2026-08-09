<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $table = 'ruang';
    protected $primaryKey = 'RuangID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'RuangID', 'RuangInduk', 'Nama', 'KampusID', 'Lantai', 'ProdiID', 'RuangKuliah',
        'Kapasitas', 'KapasitasUjian', 'KolomUjian', 'UntukUSM', 'Keterangan', 'NA',
    ];

    public function kampus()
    {
        return $this->belongsTo(Kampus::class, 'KampusID', 'KampusID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    protected static function booted(): void
    {
        static::saving(function (Ruang $ruang) {
            if (blank($ruang->RuangInduk)) {
                $ruang->RuangInduk = '';
            }
        });
    }
}
