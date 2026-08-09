<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AjuanCuti extends Model
{
    protected $table = 'ajuan_cuti';
    protected $primaryKey = 'AjuanCutiID';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'KodeID', 'MhswID', 'TahunID', 'ProdiID', 'ProgramID',
        'StatusMhswLama', 'StatusMhswID', 'SetujuPA', 'SetujuProdi', 'Diproses', 'NA',
        'LoginBuat', 'LoginEdit',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function statusLama()
    {
        return $this->belongsTo(StatusMhsw::class, 'StatusMhswLama', 'StatusMhswID');
    }

    public function statusBaru()
    {
        return $this->belongsTo(StatusMhsw::class, 'StatusMhswID', 'StatusMhswID');
    }
}
