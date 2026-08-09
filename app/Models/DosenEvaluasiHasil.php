<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Raw per-question response for one student's evaluation of one class.
 * Not exposed to lecturers directly — only the aggregated
 * DosenEvaluasiRekap is, so individual answers stay anonymous in practice.
 */
class DosenEvaluasiHasil extends Model
{
    protected $table = 'dosenevaluasi_hasil';
    protected $primaryKey = 'HasilSurveyID';
    public $timestamps = false;

    protected $fillable = ['JadwalID', 'ProdiID', 'ButirID', 'Jawaban', 'LoginBuat'];
}
