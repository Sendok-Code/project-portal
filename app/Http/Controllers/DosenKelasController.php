<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\Nilai;
use App\Models\Presensi;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * The lecturer-facing "input nilai" flow — this is the missing link between
 * KRS (student course registration) and KHS (semester transcript): without
 * a lecturer entering final grades here, KHS numbers stay at zero forever.
 */
class DosenKelasController extends Controller
{
    /**
     * The classes this lecturer teaches, with a link into the grading roster.
     */
    public function index(Request $request): View
    {
        $dosen = Auth::guard('dosen')->user();

        $jadwal = Jadwal::query()
            ->where('DosenID', $dosen->Login)
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->with('mataKuliah')
            ->orderByDesc('TahunID')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('dosen.kelas.index', compact('jadwal', 'dosen'));
    }

    /**
     * Grading roster for one class — every student who KRS'd into it, with
     * editable score-component inputs.
     */
    public function nilai(Jadwal $jadwal): View
    {
        $dosen = Auth::guard('dosen')->user();
        if ($jadwal->DosenID !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $krs = Krs::query()
            ->where('JadwalID', $jadwal->JadwalID)
            ->where('NA', 'N')
            ->with('mahasiswa')
            ->orderBy('MhswID')
            ->get();

        [$bypassPresensi, $countPresensi] = $this->presensiGateInputs($jadwal);

        return view('dosen.kelas.nilai', compact('jadwal', 'krs', 'dosen', 'bypassPresensi', 'countPresensi'));
    }

    /**
     * Save score components for the whole roster in one submit, computing
     * NilaiAkhir from the class's grading weights and looking up the letter
     * grade (GradeNilai/BobotNilai) from the Nilai master scale, then
     * recomputing each affected student's KHS (IP/IPS/SKS) totals.
     */
    public function updateNilai(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        if ($jadwal->DosenID !== $dosen->Login) {
            throw new AuthorizationException;
        }
        abort_if($jadwal->Final === 'Y', 422, 'Kelas ini sudah difinalisasi. Ajukan revisi nilai ke Jurusan/BAA untuk membuka kembali.');

        $scores = $request->array('scores');
        $finalisasi = $request->boolean('finalisasi');

        [$bypassPresensi, $countPresensi] = $this->presensiGateInputs($jadwal);
        $diblokir = [];

        DB::transaction(function () use ($scores, $jadwal, $finalisasi, $bypassPresensi, $countPresensi, &$diblokir) {
            $skalaNilai = Nilai::where('ProdiID', $jadwal->ProdiID)->where('NA', 'N')->get();

            $krsList = Krs::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->with('mahasiswa')->get();

            foreach ($krsList as $krs) {
                $s = $scores[$krs->KRSID] ?? null;
                if ($s === null) {
                    continue;
                }

                // Presensi is no longer a manually-typed score — it's the
                // attendance percentage computed by DosenPresensiController.
                // A student with more than 4 unrecorded/absent sessions has
                // their whole grade row locked, mirroring legacy jur/nilai.php.
                if ($this->isPresensiLocked($jadwal, $krs, $bypassPresensi, $countPresensi)) {
                    $diblokir[] = $krs->mahasiswa->Nama ?? $krs->MhswID;

                    continue;
                }

                $tugas1 = (float) ($s['Tugas1'] ?? 0);
                $uts = (float) ($s['UTS'] ?? 0);
                $uas = (float) ($s['UAS'] ?? 0);
                $presensi = (float) $krs->Presensi;

                $nilaiAkhir = ($tugas1 * (float) $jadwal->Tugas1
                        + $presensi * (float) $jadwal->Presensi
                        + $uts * (float) $jadwal->UTS
                        + $uas * (float) $jadwal->UAS) / 100;

                $grade = $skalaNilai->first(fn ($n) => $nilaiAkhir >= $n->NilaiMin && $nilaiAkhir <= $n->NilaiMax);

                $krs->Tugas1 = $tugas1;
                $krs->UTS = $uts;
                $krs->UAS = $uas;
                $krs->NilaiAkhir = round($nilaiAkhir, 1);
                $krs->GradeNilai = $grade->Nama ?? '-';
                $krs->BobotNilai = $grade->Bobot ?? 0;
                if ($finalisasi) {
                    $krs->Sah = 'Y';
                    $krs->Final = 'Y';
                }
                $krs->save();
            }

            foreach ($krsList->pluck('MhswID')->unique() as $mhswId) {
                Khs::recomputeNilai($mhswId, $jadwal->TahunID);
            }

            if ($finalisasi) {
                $jadwal->Final = 'Y';
                $jadwal->Gagal = 'N';
                $jadwal->save();
            }
        });

        $status = $finalisasi ? 'Nilai berhasil disimpan dan difinalisasi.' : 'Nilai berhasil disimpan.';
        if ($diblokir !== []) {
            $status .= ' Nilai untuk '.implode(', ', $diblokir).' tidak disimpan karena melebihi batas ketidakhadiran (lebih dari 4 kali tidak hadir).';
        }

        return back()->with('status', $status);
    }

    /**
     * [$bypassPresensi, $countPresensi] for this class — shared by the GET
     * roster view (to show a warning badge) and the update gate itself.
     */
    private function presensiGateInputs(Jadwal $jadwal): array
    {
        $mataKuliah = $jadwal->mataKuliah;
        $bypassPresensi = $mataKuliah && (
            $mataKuliah->TugasAkhir === 'Y'
            || $mataKuliah->PraktekKerja === 'Y'
            || ((float) $mataKuliah->SKSPraktikum > 0 && (float) $mataKuliah->SKSTatapMuka == 0)
        );
        $countPresensi = Presensi::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->count();

        return [$bypassPresensi, $countPresensi];
    }

    /**
     * Mirrors legacy jur/nilai.php's $ro2: only regular-program (`ProgramID
     * === 'R'`) classes are gated, and only when the course isn't a
     * practicum-without-lecture/thesis/internship class.
     */
    private function isPresensiLocked(Jadwal $jadwal, Krs $krs, bool $bypassPresensi, int $countPresensi): bool
    {
        $countMangkir = $countPresensi - (int) $krs->_Presensi;

        return $countMangkir > 4 && $jadwal->ProgramID === 'R' && ! $bypassPresensi;
    }
}
