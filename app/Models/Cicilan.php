<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One installment ("cicilan") slice of a student's tuition/admission fee —
 * a dated, titled portion of a total amount due, tracked separately from
 * the underlying Tagihan bill lines. Mirrors legacy `cicilanmhsw` table
 * and `modules/mhsw/mhswbaru.cicilan.php`.
 */
class Cicilan extends Model
{
    protected $table = 'cicilanmhsw';
    protected $primaryKey = 'CicilanID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'CicilanRef', 'TahunID', 'PMBID', 'MhswID', 'PMBMhswID', 'Urutan', 'DariTanggal',
        'SampaiTanggal', 'Judul', 'Keterangan', 'Jumlah', 'SudahDibayar', 'TanggalDibayar',
        'Denda', 'LoginBuat', 'LoginEdit', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'DariTanggal' => 'date',
            'SampaiTanggal' => 'date',
            'TanggalDibayar' => 'date',
            'Jumlah' => 'integer',
            'Denda' => 'integer',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    /**
     * CicilanID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('CicilanID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Cicilan $item) {
            foreach (['LoginBuat', 'LoginEdit', 'Keterangan', 'TahunID', 'MhswID', 'Judul'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            if (blank($item->SudahDibayar)) {
                $item->SudahDibayar = 'N';
            }
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
            if (is_null($item->PMBMhswID)) {
                $item->PMBMhswID = 1;
            }
            if (is_null($item->CicilanRef)) {
                $item->CicilanRef = 0;
            }
            if (is_null($item->Denda)) {
                $item->Denda = 0;
            }
        });
    }
}
