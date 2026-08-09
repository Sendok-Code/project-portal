<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ujian\StoreUjianRequest;
use App\Models\Jadwal;
use App\Models\JadwalUas;
use App\Models\JadwalUts;
use App\Models\Krs;
use App\Models\Prodi;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * UTS/UAS exam scheduling — one room/date/time session per class (Jadwal),
 * shared logic for both exam kinds via the {jenis} route segment. Mirrors
 * legacy `jur/uts.php` / `jur/uas.php` (schedule creation/removal only —
 * per-student seat assignment ("pilihkursi") is intentionally out of scope).
 */
class UjianController extends Controller
{
    protected function assertJenis(string $jenis): void
    {
        abort_unless(in_array($jenis, ['uts', 'uas'], true), 404);
    }

    protected function modelClass(string $jenis): string
    {
        return $jenis === 'uts' ? JadwalUts::class : JadwalUas::class;
    }

    protected function krsColumn(string $jenis): string
    {
        return $jenis === 'uts' ? 'JadwalUTSID' : 'JadwalUASID';
    }

    public function index(string $jenis, Request $request): View
    {
        $this->assertJenis($jenis);
        $model = $this->modelClass($jenis);
        $tahunId = $request->string('TahunID')->toString() ?: (string) Tahun::max('TahunID');

        $jadwal = Jadwal::query()
            ->where('NA', 'N')
            ->where('TahunID', $tahunId)
            ->when($request->filled('ProdiID'), fn ($q) => $q->where('ProdiID', $request->string('ProdiID')))
            ->withCount('krs')
            ->with(['mataKuliah', 'dosen', 'prodi'])
            ->orderBy('ProdiID')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        $ujianByJadwal = $model::whereIn('JadwalID', $jadwal->pluck('JadwalID'))->get()->keyBy('JadwalID');

        return view('ujian.index', [
            'jenis' => $jenis,
            'jadwal' => $jadwal,
            'ujianByJadwal' => $ujianByJadwal,
            'tahunId' => $tahunId,
            'prodi' => Prodi::orderBy('Nama')->get(),
        ]);
    }

    public function store(string $jenis, StoreUjianRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $this->assertJenis($jenis);
        $model = $this->modelClass($jenis);
        $krsColumn = $this->krsColumn($jenis);
        $idColumn = $jenis === 'uts' ? 'JadwalUTSID' : 'JadwalUASID';

        DB::transaction(function () use ($model, $krsColumn, $idColumn, $request, $jadwal) {
            $jumlahMhsw = Krs::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->count();

            $ujian = $model::updateOrCreate(
                ['JadwalID' => $jadwal->JadwalID],
                [
                    'TahunID' => $jadwal->TahunID,
                    'Tanggal' => $request->date('Tanggal'),
                    'JamMulai' => $request->string('JamMulai'),
                    'JamSelesai' => $request->string('JamSelesai'),
                    'RuangID' => $request->string('RuangID')->toString(),
                    'Kapasitas' => $jadwal->Kapasitas,
                    'JumlahMhsw' => $jumlahMhsw,
                ]
            );

            Krs::where('JadwalID', $jadwal->JadwalID)->where('NA', 'N')->update([$krsColumn => $ujian->{$idColumn}]);
        });

        return back()->with('status', 'Jadwal '.strtoupper($jenis).' berhasil disimpan.');
    }

    public function destroy(string $jenis, Jadwal $jadwal): RedirectResponse
    {
        $this->assertJenis($jenis);
        $model = $this->modelClass($jenis);
        $krsColumn = $this->krsColumn($jenis);

        DB::transaction(function () use ($model, $krsColumn, $jadwal) {
            Krs::where('JadwalID', $jadwal->JadwalID)->update([$krsColumn => 0]);
            $model::where('JadwalID', $jadwal->JadwalID)->delete();
        });

        return back()->with('status', 'Jadwal '.strtoupper($jenis).' berhasil dihapus.');
    }
}
