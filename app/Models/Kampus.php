<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kampus extends Model
{
    protected $table = 'kampus';
    protected $primaryKey = 'KampusID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['KampusID', 'Nama', 'Kode', 'Alamat', 'Kota', 'Telepon', 'Fax', 'NA'];

    public function ruang()
    {
        return $this->hasMany(Ruang::class, 'KampusID', 'KampusID');
    }

    protected static function booted(): void
    {
        static::saving(function (Kampus $kampus) {
            if (blank($kampus->Kode)) {
                $kampus->Kode = '';
            }
        });
    }
}
