<?php

namespace App\Http\Controllers;

use App\Http\Requests\PraktekKerja\StorePraktekKerjaRequest;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\PraktekKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student-facing Praktek Kerja (KP/PKL) registration and status view.
 * Mirrors legacy `jur/praktek.form.php` (student-mode, _LevelID 120).
 */
class PraktekKerjaController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $praktekKerja = PraktekKerja::where('MhswID', $mhsw->MhswID)->where('NA', 'N')
            ->with(['dosenPembimbing1', 'dosenPembimbing2', 'statusLulus'])
            ->latest('TglDaftar')
            ->first();

        $bolehDaftar = ! $praktekKerja && $this->punyaKrsPraktekKerja($mhsw->MhswID);

        return view('praktek-kerja.index', compact('mhsw', 'praktekKerja', 'bolehDaftar'));
    }

    public function store(StorePraktekKerjaRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        abort_if(PraktekKerja::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->exists(), 422, 'Anda sudah terdaftar Praktek Kerja.');
        abort_unless($this->punyaKrsPraktekKerja($mhsw->MhswID), 422, 'Anda belum terdaftar KRS matakuliah Praktek Kerja.');

        $praktekKerja = new PraktekKerja($request->validated());
        $praktekKerja->TahunID = $mhsw->TahunID;
        $praktekKerja->MhswID = $mhsw->MhswID;
        $praktekKerja->TglDaftar = now();
        $praktekKerja->LoginBuat = $mhsw->Login;
        $praktekKerja->LoginEdit = $mhsw->Login;
        $praktekKerja->save();

        return redirect()->route('praktek-kerja.index')->with('status', 'Pendaftaran Praktek Kerja berhasil disimpan, menunggu persetujuan Jurusan.');
    }

    protected function punyaKrsPraktekKerja(string $mhswId): bool
    {
        $mkIds = MataKuliah::where('PraktekKerja', 'Y')->pluck('MKID');

        return Krs::where('MhswID', $mhswId)->where('NA', 'N')->whereIn('MKID', $mkIds)->exists();
    }
}
