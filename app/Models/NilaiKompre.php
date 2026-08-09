<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Grade-scale legend for Komprehensif exam scoring, per Prodi (e.g. 80-100
 * = A, Lulus). Referenced by the printable scoring-rubric form
 * (`komprehensif.cetakformulir.php` in legacy) so examiners know how to
 * convert their 0-4 ratings into a final letter grade.
 */
class NilaiKompre extends Model
{
    protected $table = 'nilaikompre';
    protected $primaryKey = 'NilaiKompreID';

    const CREATED_AT = 'TglBuat';
    const UPDATED_AT = 'TglEdit';

    protected $fillable = [
        'KodeID', 'ProdiID', 'Nama', 'Bobot', 'Lulus', 'NilaiMin', 'NilaiMax', 'Deskripsi', 'NA',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }
}
