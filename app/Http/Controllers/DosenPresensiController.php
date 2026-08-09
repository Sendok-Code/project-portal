<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\JenisPresensi;
use App\Models\Krs;
use App\Models\Presensi;
use App\Models\PresensiMhsw;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Per-session attendance for the lecturer's own classes. This is the missing
 * link `DosenKelasController::updateNilai` needs: without real attendance
 * records here, the "Presensi" grade component and the excessive-absence
 * grading gate have nothing to compute from.
 */
class DosenPresensiController extends Controller
{
    /**
     * Sessions held so far for one class, oldest first.
     */
    public function index(Jadwal $jadwal): View
    {
        $dosen = Auth::guard('dosen')->user();
        if ($jadwal->DosenID !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $sesi = Presensi::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->orderBy('Pertemuan')->get();

        return view('dosen.presensi.index', compact('jadwal', 'sesi', 'dosen'));
    }

    /**
     * Open a new session (next Pertemuan number) and default every actively
     * enrolled student to the catalog's default status — mirrors legacy
     * `presensi.mhswedit.php`'s `CekKRSMhsw()` auto-insert.
     */
    public function store(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        if ($jadwal->DosenID !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $request->validate([
            'Tanggal' => ['required', 'date'],
            'Tipe' => ['required', 'in:KULIAH,UTS,UAS'],
        ]);

        $this->assertSessionCreationAllowed($jadwal, $request);

        $presensi = DB::transaction(function () use ($request, $jadwal, $dosen) {
            $pertemuan = (int) Presensi::where('JadwalID', $jadwal->JadwalID)->max('Pertemuan') + 1;

            $presensi = Presensi::create([
                'JadwalID' => $jadwal->JadwalID,
                'Pertemuan' => $pertemuan,
                'DosenID' => $dosen->Login,
                'Tanggal' => $request->date('Tanggal'),
                'JamMulai' => $jadwal->JamMulai,
                'JamSelesai' => $jadwal->JamSelesai,
                'Tipe' => $request->string('Tipe')->toString(),
                'NA' => 'N',
                'LoginBuat' => $dosen->Login,
                'LoginEdit' => $dosen->Login,
            ]);

            $defaultJenis = JenisPresensi::where('Def', 'Y')->where('NA', 'N')->first();
            $krsList = Krs::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->get();
            $countPresensi = Presensi::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->count();

            foreach ($krsList as $krs) {
                PresensiMhsw::create([
                    'JadwalID' => $jadwal->JadwalID,
                    'KRSID' => $krs->KRSID,
                    'PresensiID' => $presensi->PresensiID,
                    'MhswID' => $krs->MhswID,
                    'JenisPresensiID' => $defaultJenis->JenisPresensiID ?? 'H',
                    'Nilai' => $defaultJenis->Nilai ?? 1,
                    'NA' => 'N',
                ]);
                $this->recomputeKrsPresensi($krs, $countPresensi);
            }

            $jadwal->Kehadiran = $countPresensi;
            $jadwal->save();

            return $presensi;
        });

        return redirect()->route('dosen.presensi.show', [$jadwal, $presensi])->with('status', 'Pertemuan baru berhasil ditambahkan.');
    }

    /**
     * Per-student attendance roster for one session.
     */
    public function show(Jadwal $jadwal, Presensi $presensi): View
    {
        $dosen = Auth::guard('dosen')->user();
        if ($jadwal->DosenID !== $dosen->Login || $presensi->JadwalID !== $jadwal->JadwalID) {
            throw new AuthorizationException;
        }

        $roster = PresensiMhsw::where('PresensiID', $presensi->PresensiID)->where('NA', 'N')
            ->with('mahasiswa')->orderBy('MhswID')->get();
        $jenisPresensi = JenisPresensi::where('NA', 'N')->orderByDesc('Nilai')->get();

        return view('dosen.presensi.show', compact('jadwal', 'presensi', 'roster', 'jenisPresensi', 'dosen'));
    }

    /**
     * Save the whole roster's status for this session in one submit, then
     * recompute each affected student's attendance percentage.
     */
    public function updateMhsw(Request $request, Jadwal $jadwal, Presensi $presensi): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        if ($jadwal->DosenID !== $dosen->Login || $presensi->JadwalID !== $jadwal->JadwalID) {
            throw new AuthorizationException;
        }

        $statuses = $request->array('status');
        $jenisById = JenisPresensi::where('NA', 'N')->get()->keyBy('JenisPresensiID');
        $countPresensi = Presensi::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->count();

        DB::transaction(function () use ($statuses, $jenisById, $presensi, $countPresensi) {
            $roster = PresensiMhsw::where('PresensiID', $presensi->PresensiID)->get();

            foreach ($roster as $row) {
                $jenisId = $statuses[$row->PresensiMhswID] ?? null;
                if ($jenisId === null || ! $jenisById->has($jenisId)) {
                    continue;
                }
                $jenis = $jenisById->get($jenisId);
                $row->JenisPresensiID = $jenis->JenisPresensiID;
                $row->Nilai = $jenis->Nilai;
                $row->save();

                $krs = Krs::find($row->KRSID);
                if ($krs) {
                    $this->recomputeKrsPresensi($krs, $countPresensi);
                }
            }
        });

        return back()->with('status', 'Presensi berhasil disimpan.');
    }

    private function recomputeKrsPresensi(Krs $krs, int $countPresensi): void
    {
        $krs->_Presensi = (int) PresensiMhsw::where('KRSID', $krs->KRSID)->where('NA', 'N')->sum('Nilai');
        $krs->Presensi = $countPresensi > 0 ? (int) round($krs->_Presensi / $countPresensi * 100) : 0;
        $krs->save();
    }

    /**
     * Mirrors legacy jur/presensi.edit.php's IP + time-window gate around
     * opening a new session — but only for the FIRST session of the day for
     * this class (legacy behavior: once today's session exists, later edits
     * aren't gated). Magister-level programs (JenjangID 'B') are exempt,
     * matching legacy's bypass. The staff-role bypasses legacy also had
     * (specific LevelID values, a magic login name) don't have an analog
     * here — this controller is dosen-guard only, no staff ever reaches it.
     */
    private function assertSessionCreationAllowed(Jadwal $jadwal, Request $request): void
    {
        if (optional($jadwal->prodi)->JenjangID === 'B') {
            return;
        }

        $alreadyToday = Presensi::where('JadwalID', $jadwal->JadwalID)
            ->where('NA', 'N')
            ->whereDate('Tanggal', now()->toDateString())
            ->exists();
        if ($alreadyToday) {
            return;
        }

        $allowedPrefixes = config('presensi.ip_prefixes');
        if (! empty($allowedPrefixes)) {
            $ip = (string) $request->ip();
            $ipAllowed = collect($allowedPrefixes)->contains(fn ($prefix) => str_starts_with($ip, $prefix));
            abort_unless($ipAllowed, 422, 'Presensi hanya bisa dibuka dari jaringan kampus.');
        }

        $now = now();
        abort_unless((int) $jadwal->HariID === (int) $now->dayOfWeek, 422, 'Presensi hanya bisa dibuka pada hari yang sama dengan jadwal perkuliahan kelas ini.');

        $jamMulaiHariIni = $now->copy()->setTimeFromTimeString($jadwal->JamMulai->format('H:i:s'));
        $selisihDetik = $now->timestamp - $jamMulaiHariIni->timestamp;
        $sebelum = (int) config('presensi.window_before_minutes') * 60;
        $sesudah = (int) config('presensi.window_after_minutes') * 60;

        abort_unless(
            $selisihDetik >= -$sebelum && $selisihDetik <= $sesudah,
            422,
            sprintf(
                'Presensi hanya bisa dibuka %d menit sebelum sampai %d menit setelah jadwal kelas dimulai (%s).',
                config('presensi.window_before_minutes'),
                config('presensi.window_after_minutes'),
                $jadwal->JamMulai->format('H:i')
            )
        );
    }
}
