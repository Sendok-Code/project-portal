<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A student's actual bill line (table `bipotmhsw`), generated from a
 * BipotItem template. `Besar` is the amount owed, `Dibayar` is the running
 * total paid so far (kept in sync via PembayaranDetail allocations).
 * TrxID: 1 = charge, -1 = discount/potongan.
 */
class Tagihan extends Model
{
    protected $table = 'bipotmhsw';
    protected $primaryKey = 'BIPOTMhswID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'BIPOTMhswRef', 'KodeID', 'COAID', 'PMBMhswID', 'PMBID', 'MhswID', 'Prodi', 'Fakultas',
        'NamaMhs', 'Sesi', 'TahunID', 'BIPOT2ID', 'BIPOTNamaID', 'TambahanNama', 'Nama', 'TrxID',
        'Jumlah', 'Besar', 'Dispensasi', 'NomerDispensasi', 'Catatan', 'Draft', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Besar' => 'integer',
            'Dibayar' => 'integer',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function bipotItem()
    {
        return $this->belongsTo(BipotItem::class, 'BIPOT2ID', 'BIPOT2ID');
    }

    public function bipotNama()
    {
        return $this->belongsTo(BipotNama::class, 'BIPOTNamaID', 'BIPOTNamaID');
    }

    public function alokasiPembayaran()
    {
        return $this->hasMany(PembayaranDetail::class, 'BIPOTMhswID', 'BIPOTMhswID');
    }

    public function getSisaAttribute(): int
    {
        return (int) ($this->Jumlah * $this->Besar) - (int) $this->Dibayar;
    }

    /**
     * BIPOTMhswID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('BIPOTMhswID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Tagihan $tagihan) {
            foreach (['Prodi', 'Fakultas', 'NamaMhs', 'TambahanNama', 'FieldLama', 'BayarMhswID', 'Password', 'id_soal', 'Email'] as $attribute) {
                if (blank($tagihan->{$attribute})) {
                    $tagihan->{$attribute} = '';
                }
            }
            if (is_null($tagihan->flag)) {
                $tagihan->flag = 0;
            }
            if (is_null($tagihan->Sesi)) {
                $tagihan->Sesi = 0;
            }
        });
    }
}
