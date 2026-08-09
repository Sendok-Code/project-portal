<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * UKT/tuition tier bands keyed by IPK (GPA) range — used to determine which
 * fee grade a student's academic performance places them in.
 */
class GradeIPK extends Model
{
    protected $table = 'gradeipk';
    protected $primaryKey = 'GradeIPK';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = ['GradeIPK', 'IPKMin', 'IPKMax', 'SKSMin', 'Keterangan', 'NA'];

    protected function casts(): array
    {
        return [
            'IPKMin' => 'decimal:2',
            'IPKMax' => 'decimal:2',
        ];
    }
}
