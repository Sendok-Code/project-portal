<?php

namespace App\Http\Controllers;

use App\Http\Requests\PraktekKerjaAdmin\UpdateLulusPraktekKerjaRequest;
use App\Http\Requests\PraktekKerjaAdmin\UpdateRegistrasiPraktekKerjaRequest;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\PraktekKerja;
use App\Models\StatusLulus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side Praktek Kerja (KP/PKL) administration: approve/reject
 * registration, assign the two academic supervisors (Pembimbing1/2), and
 * record the final grade (propagating it into the student's Krs row).
 * Mirrors legacy `jur/praktek.edit.php` + `praktek.lulus.php`.
 */
class PraktekKerjaAdminController extends Controller
{
    public function index(Request $request): View
    {
        $praktekKerja = PraktekKerja::query()
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('MhswID', 'like', $term)->orWhere('NamaPerusahaan', 'like', $term));
            })
            ->with(['mahasiswa.prodi', 'dosenPembimbing1', 'statusLulus'])
            ->orderByDesc('TglDaftar')
            ->paginate(25)
            ->withQueryString();

        return view('praktek-kerja-admin.index', compact('praktekKerja'));
    }

    public function edit(PraktekKerja $praktekKerja): View
    {
        $praktekKerja->load(['mahasiswa.prodi', 'dosenPembimbing1', 'dosenPembimbing2', 'statusLulus']);

        return view('praktek-kerja-admin.edit', [
            'praktekKerja' => $praktekKerja,
            'statusLulus' => StatusLulus::where('NA', 'N')->get(),
            'nilai' => Nilai::where('ProdiID', $praktekKerja->mahasiswa->ProdiID ?? '')->where('NA', 'N')->orderByDesc('Bobot')->get(),
            'dosen' => Dosen::orderBy('Nama')->get(),
        ]);
    }

    public function updateRegistrasi(UpdateRegistrasiPraktekKerjaRequest $request, PraktekKerja $praktekKerja): RedirectResponse
    {
        abort_if($praktekKerja->Lulus === 'Y', 422, 'Data Praktek Kerja sudah diset lulus, tidak dapat diubah lagi.');

        $praktekKerja->update($request->validated());

        return back()->with('status', 'Data registrasi Praktek Kerja berhasil diperbarui.');
    }

    public function updateLulus(UpdateLulusPraktekKerjaRequest $request, PraktekKerja $praktekKerja): RedirectResponse
    {
        abort_if($praktekKerja->Lulus === 'Y', 422, 'Data Praktek Kerja sudah diset lulus, tidak dapat diubah lagi.');

        DB::transaction(function () use ($request, $praktekKerja) {
            $statusLulus = StatusLulus::findOrFail($request->string('StatusLulusID')->toString());
            $nilai = Nilai::findOrFail($request->integer('NilaiID'));

            $praktekKerja->StatusLulusID = $statusLulus->StatusLulusID;
            $praktekKerja->Lulus = $statusLulus->Lulus;
            $praktekKerja->GradeNilai = $nilai->Nama;
            $praktekKerja->BobotNilai = $nilai->Bobot;
            $praktekKerja->Keterangan = $request->string('Keterangan')->toString();
            $praktekKerja->save();

            $mkIds = MataKuliah::where('PraktekKerja', 'Y')->pluck('MKID');
            Krs::where('MhswID', $praktekKerja->MhswID)->where('NA', 'N')->whereIn('MKID', $mkIds)
                ->update(['BobotNilai' => $nilai->Bobot, 'GradeNilai' => $nilai->Nama]);
        });

        return redirect()->route('praktek-kerja-admin.index')->with('status', 'Nilai Praktek Kerja berhasil disimpan.');
    }

    public function destroy(PraktekKerja $praktekKerja): RedirectResponse
    {
        abort_if($praktekKerja->Lulus === 'Y', 422, 'Data Praktek Kerja sudah diset lulus, tidak dapat dihapus.');

        $praktekKerja->update(['NA' => 'Y']);

        return redirect()->route('praktek-kerja-admin.index')->with('status', 'Pendaftaran Praktek Kerja berhasil dihapus.');
    }
}
