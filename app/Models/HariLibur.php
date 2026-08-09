<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    protected $table = 'harilibur';
    protected $primaryKey = 'HariLiburID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'HariLiburID', 'Tanggal', 'TanggalMulai', 'TanggalSelesai', 'TidakAdaKuliah',
        'JenisLiburID', 'Keterangan', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
            'TanggalMulai' => 'date',
            'TanggalSelesai' => 'date',
        ];
    }

    public function jenisLibur()
    {
        return $this->belongsTo(JenisLibur::class, 'JenisLiburID', 'JenisLiburID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('HariLiburID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (HariLibur $hariLibur) {
            foreach (['Keterangan', 'LoginBuat', 'LoginEdit'] as $attribute) {
                if (blank($hariLibur->{$attribute})) {
                    $hariLibur->{$attribute} = '';
                }
            }
        });
    }
}
