<?php

namespace App\Http\Controllers;

use App\Http\Requests\KonversiPindahan\StoreKonversiKrsRequest;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\Nilai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Credit-equivalency (konversi nilai) entry for transfer students — mirrors
 * legacy `jur/konversipindahan.php` + `.edit.php`. Scoped to students whose
 * StatusAwalID marks them as a transfer ('D' pindah-prodi, 'P' pindah dari
 * PT lain), until their conversion is finalized (`Mhsw.KonversiNilai = 1`),
 * after which the record is locked.
 */
class KonversiPindahanController extends Controller
{
    public function index(Request $request): View
    {
        $hasil = collect();
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $hasil = Mhsw::with(['prodi', 'statusAwal'])
                ->whereIn('StatusAwalID', ['D', 'P'])
                ->where(fn ($q) => $q->where('Nama', 'like', $term)->orWhere('MhswID', 'like', $term))
                ->orderBy('Nama')
                ->limit(30)
                ->get();
        }

        return view('konversi-pindahan.index', ['hasil' => $hasil, 'q' => $request->string('q')->toString()]);
    }

    public function edit(Mhsw $mhsw): View
    {
        abort_unless(in_array($mhsw->StatusAwalID, ['D', 'P'], true), 422, 'Mahasiswa ini bukan mahasiswa pindahan.');
        $mhsw->load('prodi');

        $konversi = Krs::with('mataKuliah')
            ->where('MhswID', $mhsw->MhswID)
            ->where('Setara', 'Y')
            ->orderBy('TahunID')
            ->get();

        return view('konversi-pindahan.edit', [
            'mhsw' => $mhsw,
            'konversi' => $konversi,
            'mataKuliah' => MataKuliah::where('ProdiID', $mhsw->ProdiID)->where('NA', 'N')->orderBy('Nama')->get(),
            'nilai' => Nilai::where('ProdiID', $mhsw->ProdiID)->where('NA', 'N')->orderByDesc('Bobot')->get(),
        ]);
    }

    public function store(StoreKonversiKrsRequest $request, Mhsw $mhsw): RedirectResponse
    {
        abort_if($mhsw->KonversiNilai == 1, 422, 'Konversi nilai mahasiswa ini sudah difinalisasi.');

        $mk = MataKuliah::findOrFail($request->string('MKID')->toString());
        $nilai = Nilai::findOrFail($request->integer('NilaiID'));
        $tahunId = $request->string('TahunID')->toString();

        DB::transaction(function () use ($request, $mhsw, $mk, $nilai, $tahunId) {
            $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();
            if (! $khs) {
                $khs = new Khs([
                    'MhswID' => $mhsw->MhswID,
                    'TahunID' => $tahunId,
                    'KodeID' => $mhsw->KodeID,
                    'ProgramID' => $mhsw->ProgramID,
                    'ProdiID' => $mhsw->ProdiID,
                    'StatusMhswID' => $mhsw->StatusMhswID,
                    'Keterangan' => 'Konversi Nilai Pindahan',
                ]);
                $khs->KHSID = Khs::nextId();
                $khs->save();
            }

            $krs = new Krs([
                'KodeID' => $mhsw->KodeID,
                'KHSID' => $khs->KHSID,
                'MhswID' => $mhsw->MhswID,
                'TahunID' => $tahunId,
                'JadwalID' => 0,
                'MKID' => $mk->MKID,
                'MKKode' => $mk->MKKode ?: (string) $mk->MKID,
                'Nama' => $mk->Nama,
                'SKS' => $mk->SKS ?? 0,
            ]);
            $krs->KRSID = Krs::nextId();
            $krs->Setara = 'Y';
            $krs->Final = 'Y';
            $krs->Sah = 'Y';
            $krs->SetaraKode = $request->string('SetaraKode')->toString();
            $krs->SetaraNama = $request->string('SetaraNama')->toString();
            $krs->SetaraGrade = $request->string('SetaraGrade')->toString();
            $krs->GradeNilai = $nilai->Nama;
            $krs->BobotNilai = $nilai->Bobot;
            $krs->NilaiAkhir = $nilai->Bobot;
            $krs->save();
        });

        return back()->with('status', 'Konversi mata kuliah berhasil ditambahkan.');
    }

    public function destroy(Krs $krs): RedirectResponse
    {
        $mhsw = Mhsw::findOrFail($krs->MhswID);
        abort_if($mhsw->KonversiNilai == 1, 422, 'Konversi nilai mahasiswa ini sudah difinalisasi.');
        abort_unless($krs->Setara === 'Y', 422, 'Baris KRS ini bukan hasil konversi.');

        $krs->delete();

        return back()->with('status', 'Baris konversi berhasil dihapus.');
    }

    public function finalisasi(Mhsw $mhsw): RedirectResponse
    {
        abort_if($mhsw->KonversiNilai == 1, 422, 'Konversi nilai mahasiswa ini sudah difinalisasi.');

        $mhsw->KonversiNilai = 1;
        $mhsw->save();

        return redirect()->route('konversi-pindahan.edit', $mhsw)->with('status', 'Konversi nilai berhasil difinalisasi dan dikunci.');
    }
}
