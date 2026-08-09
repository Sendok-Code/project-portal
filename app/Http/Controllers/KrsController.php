<?php

namespace App\Http\Controllers;

use App\Http\Requests\Krs\StoreKrsRequest;
use App\Models\Jadwal;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\Mhsw;
use App\Models\Presensi;
use App\Models\Tahun;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KrsController extends Controller
{
    /**
     * The student's own KRS for a term (defaults to their current TahunID),
     * plus the open class offerings in their prodi still available to add.
     */
    public function index(Request $request): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        $tahunId = $request->string('TahunID')->toString() ?: $mhsw->TahunID;

        $krs = Krs::query()
            ->where('MhswID', $mhsw->MhswID)
            ->where('TahunID', $tahunId)
            ->where('NA', 'N')
            ->with(['jadwal', 'mataKuliah', 'dosen'])
            ->orderBy('Nama')
            ->get();

        $jadwalTersedia = Jadwal::query()
            ->where('NA', 'N')
            ->where('TahunID', $tahunId)
            ->where('ProdiID', $mhsw->ProdiID)
            ->whereColumn('JumlahMhswKRS', '<', 'Kapasitas')
            ->whereNotIn('JadwalID', $krs->pluck('JadwalID'))
            ->with(['mataKuliah', 'dosen'])
            ->orderBy('Nama')
            ->get();

        $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();
        $tahun = $this->findTahun($mhsw, $tahunId);

        return view('krs.index', [
            'krs' => $krs,
            'jadwalTersedia' => $jadwalTersedia,
            'tahunId' => $tahunId,
            'totalSks' => $krs->sum('SKS'),
            'mhsw' => $mhsw,
            'khs' => $khs,
            'tahun' => $tahun,
        ]);
    }

    /**
     * Student confirms their KRS is final for the term and submits it to
     * their Penasehat Akademik (advisor) for validation. Mirrors legacy
     * `jur/krs.konfirmasikrs.php`.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        $tahunId = $request->string('TahunID')->toString() ?: $mhsw->TahunID;

        $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();
        abort_if(! $khs, 422, 'Belum ada KRS untuk periode ini.');
        abort_if($khs->KonfirmasiKRS === 'Y', 422, 'KRS sudah dikonfirmasi, menunggu validasi dosen PA.');

        $khs->KonfirmasiKRS = 'Y';
        $khs->SetujuPA = '';
        $khs->save();

        return back()->with('status', 'KRS berhasil dikonfirmasi dan dikirim ke dosen PA untuk divalidasi.');
    }

    public function store(StoreKrsRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        DB::transaction(function () use ($request, $mhsw) {
            $jadwal = Jadwal::where('NA', 'N')->lockForUpdate()->findOrFail($request->integer('JadwalID'));

            $this->assertWindowOpenAndUnlocked($mhsw, $jadwal->TahunID);

            abort_if($jadwal->JumlahMhswKRS >= $jadwal->Kapasitas, 422, 'Kelas sudah penuh.');

            $sudahAmbil = Krs::where('MhswID', $mhsw->MhswID)
                ->where('TahunID', $jadwal->TahunID)
                ->where('MKID', $jadwal->MKID)
                ->where('NA', 'N')
                ->exists();
            abort_if($sudahAmbil, 422, 'Mata kuliah ini sudah ada di KRS Anda.');

            $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $jadwal->TahunID)->first();
            if (! $khs) {
                $khs = new Khs([
                    'MhswID' => $mhsw->MhswID,
                    'TahunID' => $jadwal->TahunID,
                    'KodeID' => $mhsw->KodeID,
                    'ProgramID' => $mhsw->ProgramID,
                    'ProdiID' => $mhsw->ProdiID,
                    'StatusMhswID' => $mhsw->StatusMhswID,
                ]);
                $khs->KHSID = Khs::nextId();
                $khs->save();
            }

            $krs = new Krs([
                'KodeID' => $mhsw->KodeID,
                'KHSID' => $khs->KHSID,
                'MhswID' => $mhsw->MhswID,
                'TahunID' => $jadwal->TahunID,
                'JadwalID' => $jadwal->JadwalID,
                'MKID' => $jadwal->MKID,
                'MKKode' => $jadwal->MKKode,
                'Nama' => $jadwal->Nama,
                'SKS' => $jadwal->SKS,
                'DosenID' => $jadwal->DosenID ?? '',
                'RuangID' => $jadwal->RuangID ?? '',
            ]);
            $krs->KRSID = Krs::nextId();
            $krs->save();

            $jadwal->increment('JumlahMhswKRS');
            $khs->increment('SKS', $jadwal->SKS);
            $khs->increment('JumlahMK');
        });

        return back()->with('status', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    /**
     * Per-session attendance detail for one of the student's own courses —
     * the KRS page only shows the aggregate Krs.Presensi percentage; this
     * is the session-by-session breakdown behind that number.
     */
    public function presensi(Krs $krs): View
    {
        $mhsw = Auth::guard('mhsw')->user();
        if ($krs->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }

        $sesi = Presensi::where('JadwalID', $krs->JadwalID)
            ->where('NA', 'N')
            ->with(['mahasiswa' => fn ($q) => $q->where('KRSID', $krs->KRSID)->with('jenisPresensi')])
            ->orderBy('Pertemuan')
            ->get();

        return view('krs.presensi', compact('krs', 'sesi', 'mhsw'));
    }

    public function destroy(Krs $krs): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();

        if ($krs->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }
        abort_if($krs->Final === 'Y' || $krs->Sah === 'Y', 422, 'KRS sudah final, tidak bisa dihapus.');

        $this->assertWindowOpenAndUnlocked($mhsw, $krs->TahunID);

        DB::transaction(function () use ($krs) {
            $krs->jadwal?->decrement('JumlahMhswKRS');
            $khs = Khs::where('MhswID', $krs->MhswID)->where('TahunID', $krs->TahunID)->first();
            $khs?->decrement('SKS', $krs->SKS);
            $khs?->decrement('JumlahMK');
            $krs->delete();
        });

        return back()->with('status', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    /**
     * Look up the Tahun (term) record that governs this student's KRS
     * window for the given TahunID — matched on ProdiID, then ProgramID,
     * since Tahun rows are scoped per Prodi/Program.
     */
    protected function findTahun(Mhsw $mhsw, string $tahunId): ?Tahun
    {
        return Tahun::where('TahunID', $tahunId)
            ->where('ProdiID', $mhsw->ProdiID)
            ->when($mhsw->ProgramID, fn ($q) => $q->where(fn ($sub) => $sub->where('ProgramID', $mhsw->ProgramID)->orWhere('ProgramID', '')))
            ->first();
    }

    /**
     * Enforce the KRS registration/change window (see Tahun::krsWindowOpen())
     * and block edits while the student's KRS is awaiting PA validation.
     */
    protected function assertWindowOpenAndUnlocked(Mhsw $mhsw, string $tahunId): void
    {
        $tahun = $this->findTahun($mhsw, $tahunId);
        if ($tahun && ! $tahun->krsWindowOpen()) {
            abort(422, 'Di luar jadwal pengisian/perubahan KRS untuk periode '.$tahunId.'.');
        }

        $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();
        if ($khs && $khs->KonfirmasiKRS === 'Y') {
            abort(422, 'KRS sudah dikonfirmasi dan menunggu validasi dosen PA, tidak bisa diubah.');
        }
        if ($khs && $khs->SetujuPA === 'Y') {
            abort(422, 'KRS sudah disetujui dosen PA, tidak bisa diubah.');
        }
    }
}
