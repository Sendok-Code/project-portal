<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A graduation ceremony period (e.g. "Wisuda Periode I 2026"). Individual
 * graduates registering for it are Wisudawan rows.
 */
class Wisuda extends Model
{
    protected $table = 'wisuda';
    protected $primaryKey = 'WisudaID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KodeID', 'TahunID', 'Nama', 'TglMulai', 'TglSelesai', 'TglSidang', 'TglWisuda',
        'PeriodeID', 'Jumlah', 'NA', 'TglBerkas',
    ];

    protected function casts(): array
    {
        return [
            'TglMulai' => 'date',
            'TglSelesai' => 'date',
            'TglSidang' => 'date',
            'TglWisuda' => 'date',
            'TglBerkas' => 'date',
        ];
    }

    public function wisudawan()
    {
        return $this->hasMany(Wisudawan::class, 'WisudaID', 'WisudaID');
    }

    public static function nextId(): int
    {
        return (int) (static::max('WisudaID') ?? 0) + 1;
    }
}
