<?php

namespace App\Http\Controllers;

use App\Http\Requests\Remedial\StoreJadwalRemedialRequest;
use App\Http\Requests\Remedial\StoreKrsRemedialRequest;
use App\Http\Requests\Remedial\UpdateJadwalRemedialRequest;
use App\Models\Dosen;
use App\Models\JadwalRemedial;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\KrsRemedial;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\Program;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side Remedial (grade-improvement retake) administration:
 * create an offering for a course, enroll students who failed it (grade
 * flagged `nilai.BisaRemedial='Y'` for their prodi), grade the retake, and
 * finalize — propagating the new grade into Krs/Khs only if it's better
 * than the original ("best of" rule). Mirrors legacy `jur/remedial.*.php`.
 *
 * Legacy's custom-weighted grading (`bobotremedial`) and attendance
 * tracking (`presensiremedial*`) are intentionally not ported — the
 * essential workflow (enroll a failing student, record one retake grade,
 * propagate if it improves their transcript) is preserved.
 */
class RemedialController extends Controller
{
    public function index(Request $request): View
    {
        $jadwalRemedial = JadwalRemedial::query()
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->with(['mataKuliah', 'prodi', 'dosen'])
            ->withCount('peserta')
            ->orderByDesc('TahunID')
            ->paginate(25)
            ->withQueryString();

        return view('remedial.index', [
            'jadwalRemedial' => $jadwalRemedial,
            'mataKuliah' => MataKuliah::where('NA', 'N')->orderBy('Nama')->get(),
            'dosen' => Dosen::orderBy('Nama')->get(),
            'ruang' => Ruang::where('NA', 'N')->orderBy('Nama')->get(),
            'program' => Program::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function store(StoreJadwalRemedialRequest $request): RedirectResponse
    {
        $mk = MataKuliah::findOrFail($request->integer('MKID'));

        DB::transaction(function () use ($request, $mk) {
            $item = new JadwalRemedial($request->validated());
            $item->JadwalRemedialID = JadwalRemedial::nextId();
            $item->MKKode = $mk->MKKode;
            $item->Nama = $mk->Nama;
            $item->SKS = $mk->SKS;
            $item->SKSAsli = $mk->SKS;
            $item->ProdiID = $mk->ProdiID;
            $item->save();
        });

        return redirect()->route('remedial.index')->with('status', 'Kelas remedial berhasil dibuat.');
    }

    public function edit(JadwalRemedial $remedial): View
    {
        $remedial->load(['mataKuliah', 'prodi', 'dosen', 'peserta.mahasiswa', 'peserta.krsAsli']);

        $mkIds = MataKuliah::where('MKKode', $remedial->MKKode)->pluck('MKID');
        $enrolledKrsIds = $remedial->peserta->pluck('KRSID');

        $eligibleKrs = Krs::where('NA', 'N')
            ->where('Final', 'Y')
            ->whereIn('MKID', $mkIds)
            ->whereNotIn('KRSID', $enrolledKrsIds)
            ->whereIn('GradeNilai', function ($q) use ($remedial) {
                $q->select('Nama')->from('nilai')
                    ->where('ProdiID', $remedial->ProdiID)
                    ->where('BisaRemedial', 'Y')
                    ->where('NA', 'N');
            })
            ->with('mahasiswa')
            ->orderBy('MhswID')
            ->get();

        return view('remedial.edit', [
            'remedial' => $remedial,
            'eligibleKrs' => $eligibleKrs,
            'nilai' => Nilai::where('ProdiID', $remedial->ProdiID)->where('NA', 'N')->orderByDesc('Bobot')->get(),
            'dosen' => Dosen::orderBy('Nama')->get(),
            'ruang' => Ruang::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function update(UpdateJadwalRemedialRequest $request, JadwalRemedial $remedial): RedirectResponse
    {
        abort_if($remedial->Final === 'Y', 422, 'Kelas remedial ini sudah difinalisasi.');

        $remedial->update($request->validated());

        return back()->with('status', 'Kelas remedial berhasil diperbarui.');
    }

    public function storePeserta(StoreKrsRemedialRequest $request, JadwalRemedial $remedial): RedirectResponse
    {
        abort_if($remedial->Final === 'Y', 422, 'Kelas remedial ini sudah difinalisasi.');

        $krs = Krs::findOrFail($request->integer('KRSID'));
        abort_if(KrsRemedial::where('JadwalRemedialID', $remedial->JadwalRemedialID)->where('KRSID', $krs->KRSID)->where('NA', 'N')->exists(), 422, 'Mahasiswa ini sudah terdaftar di kelas remedial ini.');

        DB::transaction(function () use ($krs, $remedial) {
            $peserta = new KrsRemedial([
                'KRSID' => $krs->KRSID,
                'KHSID' => $krs->KHSID,
                'MhswID' => $krs->MhswID,
                'TahunID' => $remedial->TahunID,
                'JadwalRemedialID' => $remedial->JadwalRemedialID,
                'MKID' => $remedial->MKID,
                'MKKode' => $remedial->MKKode,
                'Nama' => $remedial->Nama,
                'SKS' => $remedial->SKS,
                'DosenID' => $remedial->DosenID,
            ]);
            $peserta->KRSRemedialID = KrsRemedial::nextId();
            $peserta->save();

            $krs->SedangRemedial = 'Y';
            $krs->save();

            $remedial->increment('JmlhMhsw');
        });

        return back()->with('status', 'Mahasiswa berhasil didaftarkan ke kelas remedial.');
    }

    public function destroyPeserta(KrsRemedial $krsRemedial): RedirectResponse
    {
        $remedial = $krsRemedial->jadwalRemedial;
        abort_if($remedial->Final === 'Y', 422, 'Kelas remedial ini sudah difinalisasi.');

        DB::transaction(function () use ($krsRemedial, $remedial) {
            Krs::where('KRSID', $krsRemedial->KRSID)->update(['SedangRemedial' => 'N']);
            $krsRemedial->delete();
            $remedial->decrement('JmlhMhsw');
        });

        return back()->with('status', 'Mahasiswa berhasil dikeluarkan dari kelas remedial.');
    }

    /**
     * Save each participant's retake grade (roster-style, same shape as
     * DosenKelasController::updateNilai) without finalizing yet.
     */
    public function updateNilai(Request $request, JadwalRemedial $remedial): RedirectResponse
    {
        abort_if($remedial->Final === 'Y', 422, 'Kelas remedial ini sudah difinalisasi.');

        $nilaiIds = $request->array('NilaiID');
        $skalaNilai = Nilai::where('ProdiID', $remedial->ProdiID)->where('NA', 'N')->get()->keyBy('NilaiID');

        DB::transaction(function () use ($nilaiIds, $skalaNilai, $remedial) {
            foreach ($remedial->peserta as $peserta) {
                $nilaiId = $nilaiIds[$peserta->KRSRemedialID] ?? null;
                if (blank($nilaiId) || ! $skalaNilai->has($nilaiId)) {
                    continue;
                }

                $grade = $skalaNilai->get($nilaiId);
                $peserta->GradeNilai = $grade->Nama;
                $peserta->BobotNilai = $grade->Bobot;
                $peserta->NilaiAkhir = $grade->Bobot;
                $peserta->save();
            }
        });

        return back()->with('status', 'Nilai remedial berhasil disimpan.');
    }

    /**
     * Lock the offering and propagate each participant's retake grade into
     * their original Krs row — but only if it's an improvement ("best of"
     * rule). Legacy never automated this comparison (see class docblock),
     * so this is new logic designed to close that gap sensibly.
     */
    public function finalisasi(JadwalRemedial $remedial): RedirectResponse
    {
        abort_if($remedial->Final === 'Y', 422, 'Kelas remedial ini sudah difinalisasi.');

        DB::transaction(function () use ($remedial) {
            $affected = [];

            foreach ($remedial->peserta as $peserta) {
                $peserta->Final = 'Y';
                $peserta->save();

                $krsAsli = Krs::find($peserta->KRSID);
                if ($krsAsli && (float) $peserta->BobotNilai > (float) $krsAsli->BobotNilai) {
                    $krsAsli->GradeNilai = $peserta->GradeNilai;
                    $krsAsli->BobotNilai = $peserta->BobotNilai;
                    $krsAsli->save();
                    $affected[$krsAsli->MhswID] = $krsAsli->TahunID;
                }

                Krs::where('KRSID', $peserta->KRSID)->update(['SedangRemedial' => 'N']);
            }

            foreach ($affected as $mhswId => $tahunId) {
                Khs::recomputeNilai($mhswId, $tahunId);
            }

            $remedial->Final = 'Y';
            $remedial->save();
        });

        return redirect()->route('remedial.index')->with('status', 'Kelas remedial berhasil difinalisasi.');
    }

    public function destroy(JadwalRemedial $remedial): RedirectResponse
    {
        abort_if($remedial->Final === 'Y', 422, 'Kelas remedial ini sudah difinalisasi.');

        DB::transaction(function () use ($remedial) {
            foreach ($remedial->peserta as $peserta) {
                Krs::where('KRSID', $peserta->KRSID)->update(['SedangRemedial' => 'N']);
            }
            $remedial->peserta()->update(['NA' => 'Y']);
            $remedial->update(['NA' => 'Y']);
        });

        return redirect()->route('remedial.index')->with('status', 'Kelas remedial berhasil dihapus.');
    }
}
