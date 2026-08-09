<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\JenisPresensi;
use App\Models\Krs;
use App\Models\Presensi;
use App\Models\PresensiMhsw;
use App\Models\Prodi;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Staff-side attendance administration — the oversight counterpart to
 * DosenPresensiController's lecturer self-service. Mirrors legacy
 * `jur/presensi.edit.php` (session edit, no IP/time gate — legacy's own
 * superuser bypass), `presensi.hapus.php` (hard delete + cascade recompute),
 * and `presensi.rekap.php` (cross-class progress report). Legacy's
 * per-student override screen (`presensi.mhswedit.php`) is covered by
 * reusing the same whole-roster-submit shape DosenPresensiController
 * already established, just without the ownership/gate checks.
 */
class PresensiAdminController extends Controller
{
    public function index(Request $request): View
    {
        $hasil = collect();
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $hasil = Jadwal::with(['prodi', 'dosen'])
                ->where('NA', 'N')
                ->where(fn ($q) => $q->where('Nama', 'like', $term)->orWhere('MKKode', 'like', $term)->orWhere('DosenID', 'like', $term))
                ->orderByDesc('TahunID')
                ->limit(30)
                ->get();
        }

        return view('presensi-admin.index', ['hasil' => $hasil, 'q' => $request->string('q')->toString()]);
    }

    public function show(Jadwal $jadwal): View
    {
        $sesi = Presensi::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->orderBy('Pertemuan')->get();

        return view('presensi-admin.show', compact('jadwal', 'sesi'));
    }

    public function store(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $request->validate([
            'Tanggal' => ['required', 'date'],
            'Tipe' => ['required', 'in:KULIAH,UTS,UAS'],
        ]);

        $presensi = DB::transaction(function () use ($request, $jadwal) {
            $pertemuan = (int) Presensi::where('JadwalID', $jadwal->JadwalID)->max('Pertemuan') + 1;

            $presensi = Presensi::create([
                'JadwalID' => $jadwal->JadwalID,
                'Pertemuan' => $pertemuan,
                'DosenID' => $jadwal->DosenID,
                'Tanggal' => $request->date('Tanggal'),
                'JamMulai' => $jadwal->JamMulai,
                'JamSelesai' => $jadwal->JamSelesai,
                'Tipe' => $request->string('Tipe')->toString(),
                'NA' => 'N',
                'LoginBuat' => 'staff',
                'LoginEdit' => 'staff',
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

        return redirect()->route('presensi-admin.session.edit', [$jadwal, $presensi])->with('status', 'Pertemuan baru berhasil ditambahkan.');
    }

    public function editSession(Jadwal $jadwal, Presensi $presensi): View
    {
        abort_if($presensi->JadwalID !== $jadwal->JadwalID, 404);

        $roster = PresensiMhsw::where('PresensiID', $presensi->PresensiID)->where('NA', 'N')
            ->with('mahasiswa')->orderBy('MhswID')->get();
        $jenisPresensi = JenisPresensi::where('NA', 'N')->orderByDesc('Nilai')->get();

        return view('presensi-admin.session-edit', compact('jadwal', 'presensi', 'roster', 'jenisPresensi'));
    }

    public function updateSession(Request $request, Jadwal $jadwal, Presensi $presensi): RedirectResponse
    {
        abort_if($presensi->JadwalID !== $jadwal->JadwalID, 404);

        $validated = $request->validate([
            'Pertemuan' => ['required', 'integer', 'min:1'],
            'Tanggal' => ['required', 'date'],
            'Tipe' => ['required', 'in:KULIAH,UTS,UAS'],
            'DosenID' => ['nullable', 'string'],
            'Catatan' => ['nullable', 'string'],
        ]);

        $presensi->update($validated);

        return back()->with('status', 'Sesi presensi berhasil diperbarui.');
    }

    public function destroySession(Jadwal $jadwal, Presensi $presensi): RedirectResponse
    {
        abort_if($presensi->JadwalID !== $jadwal->JadwalID, 404);

        DB::transaction(function () use ($jadwal, $presensi) {
            $krsIds = PresensiMhsw::where('PresensiID', $presensi->PresensiID)->pluck('KRSID');
            PresensiMhsw::where('PresensiID', $presensi->PresensiID)->delete();
            $presensi->delete();

            $countPresensi = Presensi::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->count();
            foreach (Krs::whereIn('KRSID', $krsIds)->get() as $krs) {
                $this->recomputeKrsPresensi($krs, $countPresensi);
            }

            $jadwal->Kehadiran = $countPresensi;
            $jadwal->save();
        });

        return redirect()->route('presensi-admin.show', $jadwal)->with('status', 'Sesi presensi berhasil dihapus.');
    }

    public function updateMhsw(Request $request, Jadwal $jadwal, Presensi $presensi): RedirectResponse
    {
        abort_if($presensi->JadwalID !== $jadwal->JadwalID, 404);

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

    public function rekap(Request $request): View
    {
        $jadwal = Jadwal::with(['prodi', 'dosen'])
            ->where('NA', 'N')
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->when($request->filled('ProgramID'), fn ($q) => $q->where('ProgramID', $request->string('ProgramID')))
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('HariID'), fn ($q) => $q->where('HariID', $request->integer('HariID')))
            ->orderBy('HariID')
            ->orderBy('Nama')
            ->get()
            ->map(function (Jadwal $j) {
                $j->persenSelesai = $j->RencanaKehadiran > 0
                    ? round(((int) $j->Kehadiran / (int) $j->RencanaKehadiran) * 100)
                    : null;

                return $j;
            });

        return view('presensi-admin.rekap', [
            'jadwal' => $jadwal,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
            'program' => Program::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    private function recomputeKrsPresensi(Krs $krs, int $countPresensi): void
    {
        $krs->_Presensi = (int) PresensiMhsw::where('KRSID', $krs->KRSID)->where('NA', 'N')->sum('Nilai');
        $krs->Presensi = $countPresensi > 0 ? (int) round($krs->_Presensi / $countPresensi * 100) : 0;
        $krs->save();
    }
}
