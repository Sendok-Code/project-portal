<?php

namespace App\Http\Controllers;

use App\Http\Requests\MhswPindahan\StorePindahanProdiRequest;
use App\Http\Requests\MhswPindahan\StorePindahanProgramRequest;
use App\Models\Bayarmhsw;
use App\Models\Bipot;
use App\Models\Bipotmhsw;
use App\Models\Jadwal;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\Mhsw;
use App\Models\Pmb;
use App\Models\Prodi;
use App\Models\ProsesStatusMhsw;
use App\Models\Program;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Mahasiswa Pindahan: BAA/Jurusan-side transfer processing, in two distinct
 * shapes mirroring legacy `baa/mhswdropin.php`:
 *  - Pindah Prodi: the student effectively re-enrolls under a brand new NIM
 *    in the target Prodi; the old record is closed out (Keluar='Y').
 *  - Pindah Program: same Prodi, different Program (e.g. Reguler <->
 *    Ekstensi) — no new NIM, but every in-progress KRS row must be
 *    re-mapped to an equivalent Jadwal under the target Program.
 */
class MhswPindahanController extends Controller
{
    public function indexProdi(Request $request): View
    {
        $hasil = collect();
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $hasil = Mhsw::with(['prodi', 'program'])
                ->where('Keluar', '!=', 'Y')
                ->where(fn ($q) => $q->where('Nama', 'like', $term)->orWhere('MhswID', 'like', $term))
                ->orderBy('Nama')
                ->limit(30)
                ->get();
        }

        return view('mhsw-pindahan.prodi-index', ['hasil' => $hasil, 'q' => $request->string('q')->toString()]);
    }

    public function editProdi(Request $request, Mhsw $mhsw): View
    {
        abort_if($mhsw->Keluar === 'Y', 422, 'Mahasiswa ini sudah berstatus keluar.');
        $mhsw->load(['prodi', 'program']);

        $targetProdiId = $request->string('ProdiID')->toString();

        return view('mhsw-pindahan.prodi-edit', [
            'mhsw' => $mhsw,
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
            'program' => Program::where('NA', 'N')->orderBy('Nama')->get(),
            'targetProdiId' => $targetProdiId,
            'tahun' => $targetProdiId !== ''
                ? Tahun::where('ProdiID', $targetProdiId)->where('NA', 'N')->orderByDesc('TahunID')->get()
                : collect(),
        ]);
    }

    public function storeProdi(StorePindahanProdiRequest $request, Mhsw $mhsw): RedirectResponse
    {
        abort_if($mhsw->Keluar === 'Y', 422, 'Mahasiswa ini sudah berstatus keluar.');

        $tahunId = $request->string('TahunID')->toString();
        $targetProdiId = $request->string('ProdiID')->toString();
        $targetProgramId = $request->string('ProgramID')->toString();

        $tahunAda = Tahun::where('ProdiID', $targetProdiId)->where('TahunID', $tahunId)->where('NA', 'N')->exists();
        abort_unless($tahunAda, 422, 'Tahun akademik yang dipilih tidak tersedia untuk program studi tujuan.');

        $maba = $request->boolean('MahasiswaBaru');
        $staff = Auth::guard('karyawan')->user();

        $nim = DB::transaction(function () use ($request, $mhsw, $tahunId, $targetProdiId, $targetProgramId, $maba, $staff) {
            $baru = $mhsw->replicate([
                'MhswID', 'Login', 'Password', 'LevelID', 'token', 'KDPIN', 'PasswordMicrosoft',
                'LoginBuat', 'TanggalBuat', 'LoginEdit', 'TanggalEdit', 'Blokir', 'akses_terakhir',
                'PMBID', 'StatusMhswID', 'StatusAwalID', 'ProdiID', 'ProgramID', 'TahunID', 'SemesterAwal',
                'BatasStudi', 'Keluar', 'TahunKeluar', 'CatatanKeluar', 'KonversiNilai',
            ]);

            $nim = $this->generateNim($tahunId, $targetProdiId);

            $baru->ProdiID = $targetProdiId;
            $baru->ProgramID = $targetProgramId;
            $baru->TahunID = $tahunId;
            $baru->SemesterAwal = $tahunId;
            $baru->StatusAwalID = 'D';
            $baru->StatusMhswID = 'A';
            $baru->BIPOTID = Bipot::where('ProdiID', $targetProdiId)->where('Def', 'Y')->value('BIPOTID') ?: $mhsw->BIPOTID;
            $baru->BatasStudi = (int) substr($tahunId, 0, 4) + 7;
            $baru->KonversiNilai = 0;
            $baru->MhswID = $nim;
            $baru->Login = $nim;
            $baru->Password = (string) $mhsw->TanggalLahir;
            $baru->KDPIN = (string) random_int(100000, 999999);
            $baru->TanggalMasuk = now();
            $baru->LoginBuat = $staff->Login ?: 'system';
            $baru->save();

            $khs = new Khs([
                'TahunID' => $tahunId,
                'ProgramID' => $targetProgramId,
                'ProdiID' => $targetProdiId,
                'MhswID' => $nim,
                'StatusMhswID' => 'A',
                'Sesi' => 1,
                'MaxSKS' => (int) (Prodi::find($targetProdiId)?->DefSKS ?? 0),
                'Keterangan' => "Auto-registrasi (Pindah Prodi dari {$mhsw->MhswID})",
            ]);
            $khs->KHSID = Khs::nextId();
            $khs->save();

            $catatan = $request->string('CatatanKeluar')->toString()
                ?: "Pindah program studi ke {$targetProdiId}, NIM baru {$nim}.";

            $statusLama = $mhsw->StatusMhswID;
            $mhsw->Keluar = 'Y';
            $mhsw->StatusMhswID = 'D';
            $mhsw->TahunKeluar = $tahunId;
            $mhsw->CatatanKeluar = $catatan;
            $mhsw->save();

            $log = new ProsesStatusMhsw([
                'Tanggal' => now(),
                'TahunID' => $tahunId,
                'SK' => '',
                'Perihal' => 'Pindah Program Studi',
                'MhswID' => $mhsw->MhswID,
                'StatusMhswLama' => $statusLama,
                'StatusMhswID' => 'D',
                'Pejabat' => $staff->Nama ?? '',
                'Jabatan' => $staff->Jabatan ?? '',
                'Keterangan' => "{$catatan} (NIM baru: {$nim})",
            ]);
            $log->LoginBuat = $staff->Login ?: 'system';
            $log->LoginEdit = $staff->Login ?: 'system';
            $log->save();

            if ($maba) {
                Pmb::where('MhswID', $mhsw->MhswID)->update(['MhswID' => $nim, 'ProdiID' => $targetProdiId]);
                Bipotmhsw::where('MhswID', $mhsw->MhswID)->update(['MhswID' => $nim]);
                Bayarmhsw::where('MhswID', $mhsw->MhswID)->update(['MhswID' => $nim]);
            }

            return $nim;
        });

        return redirect()->route('mahasiswa.show', $nim)
            ->with('status', "Mahasiswa berhasil dipindahkan ke prodi {$targetProdiId} dengan NIM baru {$nim}.");
    }

    public function indexProgram(Request $request): View
    {
        $hasil = collect();
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $hasil = Mhsw::with(['prodi', 'program'])
                ->where('Keluar', '!=', 'Y')
                ->where(fn ($q) => $q->where('Nama', 'like', $term)->orWhere('MhswID', 'like', $term))
                ->orderBy('Nama')
                ->limit(30)
                ->get();
        }

        return view('mhsw-pindahan.program-index', ['hasil' => $hasil, 'q' => $request->string('q')->toString()]);
    }

    public function editProgram(Request $request, Mhsw $mhsw): View
    {
        abort_if($mhsw->Keluar === 'Y', 422, 'Mahasiswa ini sudah berstatus keluar.');
        $mhsw->load(['prodi', 'program']);

        $krsAktif = Krs::with('mataKuliah')
            ->where('MhswID', $mhsw->MhswID)
            ->where('Final', '!=', 'Y')
            ->where('NA', 'N')
            ->orderBy('Nama')
            ->get();

        $targetProgramId = $request->string('ProgramID')->toString();
        $opsiJadwal = [];

        if ($targetProgramId !== '' && $targetProgramId !== $mhsw->ProgramID) {
            foreach ($krsAktif as $krs) {
                $opsiJadwal[$krs->KRSID] = Jadwal::where('ProdiID', $mhsw->ProdiID)
                    ->where('ProgramID', $targetProgramId)
                    ->where('TahunID', $krs->TahunID)
                    ->where('MKID', $krs->MKID)
                    ->where('NA', 'N')
                    ->orderBy('NamaKelas')
                    ->get();
            }
        }

        return view('mhsw-pindahan.program-edit', [
            'mhsw' => $mhsw,
            'krsAktif' => $krsAktif,
            'program' => Program::where('NA', 'N')->where('ProgramID', '!=', $mhsw->ProgramID)->orderBy('Nama')->get(),
            'targetProgramId' => $targetProgramId,
            'opsiJadwal' => $opsiJadwal,
        ]);
    }

    public function storeProgram(StorePindahanProgramRequest $request, Mhsw $mhsw): RedirectResponse
    {
        abort_if($mhsw->Keluar === 'Y', 422, 'Mahasiswa ini sudah berstatus keluar.');

        $targetProgramId = $request->string('ProgramID')->toString();
        $tahunId = $request->string('TahunID')->toString();
        $mapping = $request->array('Mapping');

        $krsRows = Krs::where('MhswID', $mhsw->MhswID)->where('Final', '!=', 'Y')->where('NA', 'N')->whereIn('KRSID', array_keys($mapping))->get();
        abort_if($krsRows->count() !== count($mapping), 422, 'Terdapat KRS yang tidak valid dalam pemetaan.');

        $jadwalTarget = Jadwal::whereIn('JadwalID', array_values($mapping))->get()->keyBy('JadwalID');
        foreach ($mapping as $krsId => $jadwalId) {
            $jadwal = $jadwalTarget->get($jadwalId);
            abort_if(! $jadwal, 422, 'Jadwal tujuan tidak ditemukan.');
            abort_if($jadwal->ProgramID !== $targetProgramId, 422, 'Jadwal tujuan tidak sesuai dengan program yang dipilih.');
            abort_if(($jadwal->JumlahMhswKRS ?? 0) >= $jadwal->Kapasitas, 422, "Kelas {$jadwal->Nama} ({$jadwal->NamaKelas}) sudah penuh.");
        }

        DB::transaction(function () use ($mhsw, $krsRows, $mapping, $jadwalTarget, $targetProgramId, $tahunId) {
            foreach ($krsRows as $krs) {
                $jadwal = $jadwalTarget->get($mapping[$krs->KRSID]);
                $krs->JadwalID = $jadwal->JadwalID;
                $krs->DosenID = $jadwal->DosenID;
                $krs->RuangID = $jadwal->RuangID;
                $krs->save();
            }

            $mhsw->ProgramID = $targetProgramId;
            $mhsw->save();

            Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->update(['ProgramID' => $targetProgramId]);
        });

        return redirect()->route('mahasiswa.show', $mhsw)
            ->with('status', "Mahasiswa berhasil dipindahkan ke program {$targetProgramId}.");
    }

    /**
     * Mirrors MahasiswaBaruController's own generateNim() — the legacy
     * GetNextNIM() helper lives in an ionCube-encoded shared library and
     * couldn't be recovered, so both controllers use this same
     * {TahunID}{ProdiID}{sequence} scheme independently rather than sharing
     * a service, consistent with this codebase's per-controller helper style.
     */
    protected function generateNim(string $tahunId, string $prodiId): string
    {
        $prefix = substr($tahunId, 0, 4).$prodiId;

        $last = Mhsw::where('MhswID', 'like', $prefix.'%')->orderByDesc('MhswID')->value('MhswID');
        $urut = $last ? ((int) substr($last, strlen($prefix)) + 1) : 1;

        return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
