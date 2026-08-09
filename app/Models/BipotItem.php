<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A line-item template within a Bipot scheme (table `bipot2`): defines the
 * amount and auto-generation rules (per-SKS, per-matkul, status conditions,
 * etc.) used to generate a student's actual bill lines (Tagihan/bipotmhsw).
 */
class BipotItem extends Model
{
    protected $table = 'bipot2';
    protected $primaryKey = 'BIPOT2ID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'BIPOTID', 'BIPOTNamaID', 'TambahanNama', 'COAID', 'TrxID', 'Prioritas', 'Jumlah',
        'KaliSesi', 'MulaiSesi', 'Otomatis', 'PerMataKuliah', 'PerSKS', 'PerSKSPraktek', 'PerLab',
        'Remedial', 'PraktekKerja', 'PerSkripsi', 'SaatID', 'StatusMhswID', 'StatusPotonganID',
        'StatusAwalID', 'GunakanGradeNilai', 'GradeNilai', 'GunakanGradeIPK', 'GradeIPK',
        'GunakanScript', 'NamaScript', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Jumlah' => 'integer',
        ];
    }

    public function bipot()
    {
        return $this->belongsTo(Bipot::class, 'BIPOTID', 'BIPOTID');
    }

    public function bipotNama()
    {
        return $this->belongsTo(BipotNama::class, 'BIPOTNamaID', 'BIPOTNamaID');
    }

    /**
     * BIPOT2ID is a plain bigint PK with no AUTO_INCREMENT (legacy schema),
     * so callers must generate the next value before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('BIPOT2ID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (BipotItem $item) {
            if (blank($item->TambahanNama)) {
                $item->TambahanNama = '';
            }
        });
    }
}
