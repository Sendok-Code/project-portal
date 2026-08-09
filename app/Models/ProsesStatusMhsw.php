<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProsesStatusMhsw extends Model
{
    protected $table = 'prosesstatusmhsw';
    protected $primaryKey = 'ProsesStatusMhswID';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KodeID', 'Tanggal', 'TahunID', 'SK', 'Perihal', 'MhswID',
        'StatusMhswLama', 'StatusMhswID', 'Pejabat', 'Jabatan', 'Lampiran', 'Keterangan', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function statusLama()
    {
        return $this->belongsTo(StatusMhsw::class, 'StatusMhswLama', 'StatusMhswID');
    }

    public function statusBaru()
    {
        return $this->belongsTo(StatusMhsw::class, 'StatusMhswID', 'StatusMhswID');
    }

    protected static function booted(): void
    {
        static::saving(function (ProsesStatusMhsw $psm) {
            if (blank($psm->Lampiran)) {
                $psm->Lampiran = '';
            }
        });
    }
}
