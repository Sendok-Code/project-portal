<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ta\StoreTaRequest;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Ta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student-facing TA/Skripsi (thesis) registration and status view. Mirrors
 * legacy `jur/ta.form.php`.
 */
class TaController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $ta = Ta::where('MhswID', $mhsw->MhswID)->where('NA', 'N')
            ->with(['dosenPembimbing', 'dosenPembimbing2', 'dosenPenguji', 'dosenPengujiProposal', 'statusLulus', 'coAdvisors.dosen'])
            ->first();

        $bolehDaftar = ! $ta && $this->punyaKrsTugasAkhir($mhsw->MhswID);

        return view('ta.index', compact('mhsw', 'ta', 'bolehDaftar'));
    }

    public function store(StoreTaRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        abort_if(Ta::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->exists(), 422, 'Anda sudah terdaftar TA/Skripsi.');
        abort_unless($this->punyaKrsTugasAkhir($mhsw->MhswID), 422, 'Anda belum terdaftar KRS matakuliah Tugas Akhir/Skripsi.');

        $ta = new Ta($request->validated());
        $ta->TahunID = $mhsw->TahunID;
        $ta->MhswID = $mhsw->MhswID;
        $ta->TglDaftar = now();
        $ta->LoginBuat = $mhsw->Login;
        $ta->LoginEdit = $mhsw->Login;
        $ta->save();

        return redirect()->route('ta.index')->with('status', 'Pendaftaran TA/Skripsi berhasil disimpan, menunggu persetujuan Jurusan.');
    }

    protected function punyaKrsTugasAkhir(string $mhswId): bool
    {
        $mkIds = MataKuliah::where('TugasAkhir', 'Y')->pluck('MKID');

        return Krs::where('MhswID', $mhswId)->where('NA', 'N')->whereIn('MKID', $mkIds)->exists();
    }
}
