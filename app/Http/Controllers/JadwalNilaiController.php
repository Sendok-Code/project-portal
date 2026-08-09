<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalNilai\ReopenNilaiRequest;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\Prodi;
use App\Models\RevisiNilai;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side grade governance: finalize (lock) a class's grades even
 * if the lecturer hasn't, or reopen (revisi) an already-finalized class for
 * correction. Also doubles as the "which lecturers haven't submitted grades
 * yet" compliance report. Mirrors legacy `jur/nilai.final.php` +
 * `jur/nilai.buka.php`.
 */
class JadwalNilaiController extends Controller
{
    public function index(Request $request): View
    {
        $tahunId = $request->string('TahunID')->toString() ?: (string) Tahun::max('TahunID');

        $jadwal = Jadwal::query()
            ->where('NA', 'N')
            ->where('TahunID', $tahunId)
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->boolean('belumFinal'), fn ($q) => $q->where('Final', 'N'))
            ->withCount('krs')
            ->with(['mataKuliah', 'dosen', 'prodi'])
            ->orderBy('ProdiID')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('jadwal-nilai.index', [
            'jadwal' => $jadwal,
            'tahunId' => $tahunId,
            'prodi' => Prodi::orderBy('Nama')->get(),
        ]);
    }

    public function finalize(Jadwal $jadwal): RedirectResponse
    {
        abort_if($jadwal->Final === 'Y', 422, 'Mata kuliah ini sudah difinalisasi.');

        DB::transaction(function () use ($jadwal) {
            $ids = collect([$jadwal->JadwalID])
                ->merge(Jadwal::where('JadwalRefID', $jadwal->JadwalID)->pluck('JadwalID'));

            Jadwal::whereIn('JadwalID', $ids)->update(['Final' => 'Y', 'Gagal' => 'N']);
            Krs::whereIn('JadwalID', $ids)->update(['Final' => 'Y']);
        });

        return back()->with('status', 'Mata kuliah berhasil difinalisasi. Nilai tidak dapat diubah oleh dosen.');
    }

    public function reopen(ReopenNilaiRequest $request, Jadwal $jadwal): RedirectResponse
    {
        abort_if($jadwal->Final !== 'Y', 422, 'Mata kuliah ini belum difinalisasi.');

        DB::transaction(function () use ($request, $jadwal) {
            Krs::where('JadwalID', $jadwal->JadwalID)->update(['Final' => 'N']);
            $jadwal->Final = 'N';
            $jadwal->save();

            $revisi = new RevisiNilai([
                'JadwalID' => $jadwal->JadwalID,
                'DosenID' => $jadwal->DosenID,
                'TahunID' => $jadwal->TahunID,
                'Alasan' => $request->string('Alasan')->toString(),
                'TanggalBuat' => now(),
            ]);
            $revisi->RevisiNilaiID = RevisiNilai::nextId();
            $revisi->save();
        });

        return back()->with('status', 'Nilai berhasil dibuka kembali untuk direvisi oleh dosen.');
    }
}
