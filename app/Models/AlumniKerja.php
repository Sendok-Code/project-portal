<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One employer/job entry in an alumnus's work history — a repeatable child
 * record of Alumni. Mirrors legacy `alumnikerja` table.
 */
class AlumniKerja extends Model
{
    protected $table = 'alumnikerja';
    protected $primaryKey = 'AlumniKerjaID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'MhswID', 'KodeID', 'MulaiKerja', 'KeluarKerja', 'Nama', 'Jabatan', 'Alamat', 'Kota',
        'KodePos', 'Propinsi', 'Negara', 'Telepon', 'Facsimile', 'Website', 'GajiPertama',
        'StatusKerja', 'LoginBuat', 'LoginEdit', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'MulaiKerja' => 'date',
            'KeluarKerja' => 'date',
            'TanggalBuat' => 'date',
            'TanggalEdit' => 'date',
        ];
    }

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'MhswID', 'MhswID');
    }

    /**
     * AlumniKerjaID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value themselves.
     */
    public static function nextId(): int
    {
        return (int) (static::max('AlumniKerjaID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (AlumniKerja $item) {
            if (blank($item->KodeID)) {
                $item->KodeID = 'UBH';
            }
            if (blank($item->StatusKerja)) {
                $item->StatusKerja = 'N';
            }
            if (blank($item->NA)) {
                $item->NA = 'N';
            }
            if (is_null($item->GajiPertama)) {
                $item->GajiPertama = 0;
            }
            foreach (['LoginBuat', 'LoginEdit', 'Nama', 'Jabatan', 'Alamat', 'Kota', 'KodePos', 'Propinsi', 'Negara', 'Telepon', 'Facsimile', 'Website'] as $attribute) {
                if (blank($item->{$attribute})) {
                    $item->{$attribute} = '';
                }
            }
            foreach (['MulaiKerja', 'KeluarKerja'] as $attribute) {
                if (is_null($item->{$attribute})) {
                    $item->{$attribute} = '1970-01-01';
                }
            }
        });
    }
}
