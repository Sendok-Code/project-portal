<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A single graduate's registration for a Wisuda ceremony: thesis title,
 * regalia sizing, and the document/verification checklist for graduating.
 */
class Wisudawan extends Model
{
    protected $table = 'wisudawan';
    protected $primaryKey = 'WisudawanID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    /**
     * Unlike most legacy tables in this schema, `wisudawan` has no `NA`
     * soft-disable column — `Valid` (staff verification) is the closest
     * equivalent, but it's not a delete flag, so cancellation is a hard delete.
     */
    protected $fillable = [
        'WisudaID', 'KodeID', 'TahunID', 'MhswID', 'Judul', 'TglSidang', 'TglDaftar', 'TglMulai',
        'TglSelesai', 'Predikat', 'Toga', 'UkuranToga', 'Topi', 'UkuranTopi', 'Pembimbing',
        'Pembimbing2', 'Toefl', 'IPK', 'Kalung', 'Undangan', 'Foto', 'Prasyarat',
        'PrasyaratLengkap', 'Valid', 'Ijazah', 'NomerIjazah', 'PIN',
    ];

    protected function casts(): array
    {
        return [
            'TglSidang' => 'date',
            'TglDaftar' => 'date',
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'IPK' => 'decimal:2',
        ];
    }

    public function wisuda()
    {
        return $this->belongsTo(Wisuda::class, 'WisudaID', 'WisudaID');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('WisudawanID') ?? 0) + 1;
    }

    protected static function booted(): void
    {
        static::saving(function (Wisudawan $wisudawan) {
            foreach (['Judul_en', 'TanggalLahirFinal', 'NomerTranskrip', 'NomerSeri', 'Pembimbing', 'Pembimbing2', 'NomorSKPI', 'PIN', 'NamaRektor', 'NamaDekan', 'error_desc', 'UkuranToga', 'UkuranTopi'] as $attribute) {
                if (blank($wisudawan->{$attribute})) {
                    $wisudawan->{$attribute} = '';
                }
            }
            foreach (['Seri', 'NomorRegister1', 'NomorRegister2', 'Toefl'] as $attribute) {
                if (is_null($wisudawan->{$attribute})) {
                    $wisudawan->{$attribute} = 0;
                }
            }
            if (is_null($wisudawan->TTD_Draft)) {
                $wisudawan->TTD_Draft = 0;
            }
        });
    }
}
