<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DosenEvaluasiKategori extends Model
{
    protected $table = 'dosenevaluasi_kategori';
    protected $primaryKey = 'KategoriID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['Nama'];

    public function butir()
    {
        return $this->hasMany(DosenEvaluasiButir::class, 'KategoriID', 'KategoriID');
    }

    protected static function booted(): void
    {
        static::saving(function (DosenEvaluasiKategori $kategori) {
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($kategori->{$attribute})) {
                    $kategori->{$attribute} = 'system';
                }
            }
        });
    }
}
