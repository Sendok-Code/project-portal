<?php

namespace App\Http\Controllers;

use App\Models\Identitas;
use App\Models\Ta;
use App\Models\TaSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Printable TA/Skripsi documents (SK penunjukan penguji, berita acara
 * sidang, surat pengantar penelitian) — mirrors legacy `jur/ta.SK.*.php`,
 * `ta.beritaacara*.php`, `ta.surat.pengantar.php`. All six are plain
 * HTML-for-print (see <x-print-layout>), matching legacy's own approach —
 * no PDF library involved. None of these auto-generate a surat number
 * (legacy leaves "Nomor:" blank for manual fill/stamp after printing,
 * except Surat Pengantar which only shows the print date) — that's
 * intentional, not a gap.
 */
class TaDokumenController extends Controller
{
    private function loadTa(Ta $ta): Ta
    {
        return tap($ta)->load([
            'mahasiswa.prodi.fakultas', 'dosenPembimbing', 'dosenPembimbing2',
            'dosenPenguji', 'dosenPengujiProposal', 'panelHasil.dosen', 'panelProposal.dosen',
        ]);
    }

    public function skPengujiProposal(Ta $ta): View
    {
        return view('ta-dokumen.sk-penguji', [
            'ta' => $this->loadTa($ta),
            'identitas' => Identitas::first(),
            'jenis' => 'proposal',
            'judulSk' => 'PENUNJUKAN TIM PENGUJI SEMINAR PROPOSAL TUGAS AKHIR/SKRIPSI',
        ]);
    }

    public function skPengujiHasil(Ta $ta): View
    {
        return view('ta-dokumen.sk-penguji', [
            'ta' => $this->loadTa($ta),
            'identitas' => Identitas::first(),
            'jenis' => 'hasil',
            'judulSk' => 'PENUNJUKAN TIM PENGUJI SEMINAR HASIL/UJIAN TUGAS AKHIR/SKRIPSI',
        ]);
    }

    public function beritaAcaraProposal(Ta $ta): View
    {
        return view('ta-dokumen.berita-acara', [
            'ta' => $this->loadTa($ta),
            'identitas' => Identitas::first(),
            'jenis' => 'proposal',
            'judul' => 'BERITA ACARA SEMINAR PROPOSAL TUGAS AKHIR/SKRIPSI',
        ]);
    }

    public function beritaAcaraHasil(Ta $ta): View
    {
        return view('ta-dokumen.berita-acara', [
            'ta' => $this->loadTa($ta),
            'identitas' => Identitas::first(),
            'jenis' => 'hasil',
            'judul' => 'BERITA ACARA SEMINAR HASIL/UJIAN TUGAS AKHIR/SKRIPSI',
        ]);
    }

    public function formSk(Ta $ta): View
    {
        return view('ta-dokumen.form-sk', [
            'ta' => $this->loadTa($ta),
            'identitas' => Identitas::first(),
        ]);
    }

    public function suratPengantar(Ta $ta): View
    {
        $surat = TaSurat::where('MhswID', $ta->MhswID)->latest('TASuratID')->first();

        return view('ta-dokumen.surat-pengantar', [
            'ta' => $this->loadTa($ta),
            'identitas' => Identitas::first(),
            'surat' => $surat,
        ]);
    }

    public function updateSuratPengantar(Request $request, Ta $ta): RedirectResponse
    {
        $validated = $request->validate([
            'Instansi' => ['required', 'string', 'max:150'],
            'Tujuan' => ['required', 'string', 'max:100'],
            'cq' => ['nullable', 'string', 'max:100'],
            'Kota' => ['required', 'string', 'max:50'],
        ]);

        $surat = TaSurat::where('MhswID', $ta->MhswID)->latest('TASuratID')->first();
        if ($surat) {
            $surat->update($validated);
            $surat->XEdit = (int) $surat->XEdit + 1;
            $surat->save();
        } else {
            $surat = new TaSurat($validated + ['MhswID' => $ta->MhswID, 'XEdit' => 0]);
            $surat->LoginBuat = Auth::guard('karyawan')->user()->Login ?? 'system';
            $surat->save();
        }

        return redirect()->route('ta-dokumen.surat-pengantar', $ta);
    }
}
