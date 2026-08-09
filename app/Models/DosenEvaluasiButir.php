<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DosenEvaluasiButir extends Model
{
    protected $table = 'dosenevaluasi_butir';
    protected $primaryKey = 'ButirID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = ['TahunID', 'Kelompok', 'EvaluasiID', 'KategoriID', 'Pertanyaan', 'JenisJawaban'];

    public function kategori()
    {
        return $this->belongsTo(DosenEvaluasiKategori::class, 'KategoriID', 'KategoriID');
    }

    protected static function booted(): void
    {
        static::saving(function (DosenEvaluasiButir $butir) {
            if (blank($butir->Kelompok)) {
                $butir->Kelompok = '';
            }
            if (is_null($butir->EvaluasiID)) {
                $butir->EvaluasiID = 0;
            }
            foreach (['LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($butir->{$attribute})) {
                    $butir->{$attribute} = 'system';
                }
            }
        });
    }
}
