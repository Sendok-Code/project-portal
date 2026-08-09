<?php

namespace App\Http\Controllers;

use App\Models\JadwalUas;
use App\Models\JadwalUts;
use App\Models\Krs;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student-facing exam admission card (kartu ujian) — one printable card per
 * scheduled UTS/UAS session for a course the student is registered in.
 * Mirrors legacy `mhsw/uts.kartu.cetak.php` / `uas.kartu.cetak.php`.
 */
class KartuUjianController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $krs = Krs::where('MhswID', $mhsw->MhswID)
            ->where('NA', 'N')
            ->with(['mataKuliah', 'dosen'])
            ->orderBy('Nama')
            ->get();

        $utsIds = $krs->pluck('JadwalUTSID')->filter()->unique();
        $uasIds = $krs->pluck('JadwalUASID')->filter()->unique();

        $utsByid = JadwalUts::whereIn('JadwalUTSID', $utsIds)->get()->keyBy('JadwalUTSID');
        $uasById = JadwalUas::whereIn('JadwalUASID', $uasIds)->get()->keyBy('JadwalUASID');

        return view('kartu-ujian.index', compact('mhsw', 'krs', 'utsByid', 'uasById'));
    }

    public function show(string $jenis, Krs $krs): View
    {
        abort_unless(in_array($jenis, ['uts', 'uas'], true), 404);

        $mhsw = Auth::guard('mhsw')->user();
        if ($krs->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }

        $ujian = $jenis === 'uts'
            ? JadwalUts::where('JadwalUTSID', $krs->JadwalUTSID)->firstOrFail()
            : JadwalUas::where('JadwalUASID', $krs->JadwalUASID)->firstOrFail();

        $krs->load(['mataKuliah', 'dosen']);

        return view('kartu-ujian.show', compact('mhsw', 'krs', 'ujian', 'jenis'));
    }
}
