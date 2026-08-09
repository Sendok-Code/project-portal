<?php

namespace App\Http\Controllers;

use App\Models\JadwalRemedial;
use App\Models\JenisPresensi;
use App\Models\KrsRemedial;
use App\Models\PresensiRemedial;
use App\Models\PresensiRemedialMhsw;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Per-session attendance for the lecturer's own remedial classes — the
 * remedial-class analog of DosenPresensiController. Neither
 * PresensiRemedial nor PresensiRemedialMhsw auto-increment (legacy schema),
 * so IDs are generated via nextId() the same way JadwalRemedial/KrsRemedial
 * already do elsewhere in this codebase.
 */
class DosenPresensiRemedialController extends Controller
{
    public function index(JadwalRemedial $remedial): View
    {
        $dosen = Auth::guard('dosen')->user();
        if ($remedial->DosenID !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $sesi = PresensiRemedial::where('JadwalRemedialID', $remedial->JadwalRemedialID)->where('NA', 'N')->orderBy('Tanggal')->get();

        return view('dosen.presensi-remedial.index', compact('remedial', 'sesi', 'dosen'));
    }

    public function store(Request $request, JadwalRemedial $remedial): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        if ($remedial->DosenID !== $dosen->Login) {
            throw new AuthorizationException;
        }

        $request->validate([
            'Tanggal' => ['required', 'date'],
        ]);

        $this->assertSessionCreationAllowed($remedial, $request);

        $presensi = DB::transaction(function () use ($request, $remedial, $dosen) {
            $presensi = new PresensiRemedial([
                'JadwalRemedialID' => $remedial->JadwalRemedialID,
                'Tanggal' => $request->date('Tanggal'),
                'JamMulai' => $remedial->JamMulai,
                'JamSelesai' => $remedial->JamSelesai,
                'NA' => 'N',
                'LoginBuat' => $dosen->Login,
                'LoginEdit' => $dosen->Login,
            ]);
            $presensi->PresensiRemedialID = PresensiRemedial::nextId();
            $presensi->save();

            $defaultJenis = JenisPresensi::where('Def', 'Y')->where('NA', 'N')->first();
            $krsList = KrsRemedial::where('JadwalRemedialID', $remedial->JadwalRemedialID)->where('NA', 'N')->get();
            $countPresensi = PresensiRemedial::where('JadwalRemedialID', $remedial->JadwalRemedialID)->where('NA', 'N')->count();

            foreach ($krsList as $krs) {
                $roster = new PresensiRemedialMhsw([
                    'JadwalRemedialID' => $remedial->JadwalRemedialID,
                    'KRSRemedialID' => $krs->KRSRemedialID,
                    'PresensiRemedialID' => $presensi->PresensiRemedialID,
                    'MhswID' => $krs->MhswID,
                    'JenisPresensiID' => $defaultJenis->JenisPresensiID ?? 'H',
                    'Nilai' => $defaultJenis->Nilai ?? 1,
                    'NA' => 'N',
                ]);
                $roster->PresensiRemedialMhswID = PresensiRemedialMhsw::nextId();
                $roster->save();
                $this->recomputeKrsPresensi($krs, $countPresensi);
            }

            $remedial->Kehadiran = $countPresensi;
            $remedial->save();

            return $presensi;
        });

        return redirect()->route('dosen.presensi-remedial.show', [$remedial, $presensi])->with('status', 'Pertemuan baru berhasil ditambahkan.');
    }

    public function show(JadwalRemedial $remedial, PresensiRemedial $presensi): View
    {
        $dosen = Auth::guard('dosen')->user();
        if ($remedial->DosenID !== $dosen->Login || $presensi->JadwalRemedialID !== $remedial->JadwalRemedialID) {
            throw new AuthorizationException;
        }

        $roster = PresensiRemedialMhsw::where('PresensiRemedialID', $presensi->PresensiRemedialID)->where('NA', 'N')
            ->with('mahasiswa')->orderBy('MhswID')->get();
        $jenisPresensi = JenisPresensi::where('NA', 'N')->orderByDesc('Nilai')->get();

        return view('dosen.presensi-remedial.show', compact('remedial', 'presensi', 'roster', 'jenisPresensi', 'dosen'));
    }

    public function updateMhsw(Request $request, JadwalRemedial $remedial, PresensiRemedial $presensi): RedirectResponse
    {
        $dosen = Auth::guard('dosen')->user();
        if ($remedial->DosenID !== $dosen->Login || $presensi->JadwalRemedialID !== $remedial->JadwalRemedialID) {
            throw new AuthorizationException;
        }

        $statuses = $request->array('status');
        $jenisById = JenisPresensi::where('NA', 'N')->get()->keyBy('JenisPresensiID');
        $countPresensi = PresensiRemedial::where('JadwalRemedialID', $remedial->JadwalRemedialID)->where('NA', 'N')->count();

        DB::transaction(function () use ($statuses, $jenisById, $presensi, $countPresensi) {
            $roster = PresensiRemedialMhsw::where('PresensiRemedialID', $presensi->PresensiRemedialID)->get();

            foreach ($roster as $row) {
                $jenisId = $statuses[$row->PresensiRemedialMhswID] ?? null;
                if ($jenisId === null || ! $jenisById->has($jenisId)) {
                    continue;
                }
                $jenis = $jenisById->get($jenisId);
                $row->JenisPresensiID = $jenis->JenisPresensiID;
                $row->Nilai = $jenis->Nilai;
                $row->save();

                $krs = KrsRemedial::find($row->KRSRemedialID);
                if ($krs) {
                    $this->recomputeKrsPresensi($krs, $countPresensi);
                }
            }
        });

        return back()->with('status', 'Presensi berhasil disimpan.');
    }

    private function recomputeKrsPresensi(KrsRemedial $krs, int $countPresensi): void
    {
        $krs->_Presensi = (int) PresensiRemedialMhsw::where('KRSRemedialID', $krs->KRSRemedialID)->where('NA', 'N')->sum('Nilai');
        $krs->Presensi = $countPresensi > 0 ? (int) round($krs->_Presensi / $countPresensi * 100) : 0;
        $krs->save();
    }

    /**
     * Adapted from DosenPresensiController::assertSessionCreationAllowed —
     * jadwalremedial has no HariID (day-of-week), just a TglMulai/TglSelesai
     * date range, so the "right day" check becomes "today falls within the
     * remedial period" instead of a weekday match.
     */
    private function assertSessionCreationAllowed(JadwalRemedial $remedial, Request $request): void
    {
        if (optional($remedial->prodi)->JenjangID === 'B') {
            return;
        }

        $alreadyToday = PresensiRemedial::where('JadwalRemedialID', $remedial->JadwalRemedialID)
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

        $today = now()->toDateString();
        abort_unless(
            $remedial->TglMulai && $remedial->TglSelesai
                && $today >= $remedial->TglMulai->toDateString() && $today <= $remedial->TglSelesai->toDateString(),
            422,
            'Presensi hanya bisa dibuka dalam rentang tanggal periode kelas remedial ini.'
        );

        $now = now();
        $jamMulaiHariIni = $now->copy()->setTimeFromTimeString((string) $remedial->JamMulai);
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
                substr((string) $remedial->JamMulai, 0, 5)
            )
        );
    }
}
