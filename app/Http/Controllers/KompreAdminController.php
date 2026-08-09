<?php

namespace App\Http\Controllers;

use App\Http\Requests\KompreAdmin\StoreKompreRequest;
use App\Http\Requests\KompreAdmin\UpdateKomponenKompreRequest;
use App\Http\Requests\KompreAdmin\UpdateLulusKompreRequest;
use App\Http\Requests\KompreAdmin\UpdateRegistrasiKompreRequest;
use App\Models\Dosen;
use App\Models\Kompre;
use App\Models\KompreDosen;
use App\Models\KompreMataUji;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\Prodi;
use App\Models\Ruang;
use App\Models\StatusLulus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side Komprehensif exam administration: register a student
 * (staff-driven, no student self-service page exists in the legacy app),
 * schedule/assign examiners per exam component, and record the final grade.
 * Mirrors legacy `jur/komprehensif.*.php`.
 */
class KompreAdminController extends Controller
{
    public function index(Request $request): View
    {
        $kompre = Kompre::query()
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('MhswID', 'like', $term));
            })
            ->with(['mahasiswa.prodi', 'dosenKoordinator', 'statusLulus'])
            ->withCount('komponen')
            ->orderByDesc('TanggalDaftar')
            ->paginate(25)
            ->withQueryString();

        return view('kompre-admin.index', [
            'kompre' => $kompre,
            'dosen' => Dosen::orderBy('Nama')->get(),
            'ruang' => Ruang::where('NA', 'N')->orderBy('Nama')->get(),
            'prodi' => Prodi::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function store(StoreKompreRequest $request): RedirectResponse
    {
        $mhsw = Mhsw::findOrFail($request->string('MhswID'));

        abort_if(Kompre::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->exists(), 422, 'Mahasiswa ini sudah terdaftar Komprehensif.');

        $mkIds = MataKuliah::where('Komprehensif', 'Y')->pluck('MKID');
        abort_unless(Krs::where('MhswID', $mhsw->MhswID)->where('NA', 'N')->whereIn('MKID', $mkIds)->exists(), 422, 'Mahasiswa ini belum terdaftar KRS matakuliah Komprehensif.');

        DB::transaction(function () use ($request, $mhsw) {
            $kompre = new Kompre($request->validated());
            $kompre->KompreID = Kompre::nextId();
            $kompre->TahunID = $mhsw->TahunID;
            $kompre->MhswID = $mhsw->MhswID;
            $kompre->LoginBuat = 'system';
            $kompre->LoginEdit = 'system';
            $kompre->save();

            $komponen = KompreMataUji::where('ProdiID', $mhsw->ProdiID)->where('NA', 'N')->get();
            foreach ($komponen as $item) {
                $detail = new KompreDosen([
                    'KompreID' => $kompre->KompreID,
                    'KompreMataUjiID' => $item->KompreMataUjiID,
                    'DosenID' => $kompre->DosenID,
                    'Tanggal' => $kompre->TanggalUjian,
                    'JamMulai' => $kompre->JamMulai,
                    'JamSelesai' => $kompre->JamSelesai,
                    'RuangID' => $kompre->RuangID,
                ]);
                $detail->KompreDosenID = KompreDosen::nextId();
                $detail->save();
            }
        });

        return redirect()->route('kompre-admin.index')->with('status', 'Pendaftaran Komprehensif berhasil disimpan.');
    }

    public function edit(Kompre $kompre): View
    {
        $kompre->load(['mahasiswa.prodi', 'dosenKoordinator', 'statusLulus', 'komponen.mataUji', 'komponen.dosenPenguji']);

        return view('kompre-admin.edit', [
            'kompre' => $kompre,
            'statusLulus' => StatusLulus::where('NA', 'N')->get(),
            'dosen' => Dosen::orderBy('Nama')->get(),
            'ruang' => Ruang::where('NA', 'N')->orderBy('Nama')->get(),
        ]);
    }

    public function updateRegistrasi(UpdateRegistrasiKompreRequest $request, Kompre $kompre): RedirectResponse
    {
        abort_if($kompre->Lulus === 'Y', 422, 'Data Komprehensif sudah diset lulus, tidak dapat diedit lagi.');

        $kompre->update($request->validated());

        return back()->with('status', 'Data registrasi Komprehensif berhasil diperbarui.');
    }

    public function updateKomponen(UpdateKomponenKompreRequest $request, KompreDosen $kompreDosen): RedirectResponse
    {
        $kompreDosen->loadMissing('kompre');
        abort_if($kompreDosen->kompre->Lulus === 'Y', 422, 'Data Komprehensif sudah diset lulus, tidak dapat diedit lagi.');

        $kompreDosen->update($request->validated());

        return back()->with('status', 'Komponen ujian berhasil diperbarui.');
    }

    public function updateLulus(UpdateLulusKompreRequest $request, Kompre $kompre): RedirectResponse
    {
        abort_if($kompre->Lulus === 'Y', 422, 'Data Komprehensif sudah diset lulus, tidak dapat diedit lagi.');

        DB::transaction(function () use ($request, $kompre) {
            $nilaiRata = $kompre->komponen()->avg('Nilai') ?? 0;

            $lulus = $request->string('Lulus')->toString();

            $kompre->StatusLulusID = $request->string('StatusLulusID')->toString();
            $kompre->Lulus = $lulus;
            $kompre->NilaiRata = round((float) $nilaiRata, 2);
            $kompre->Keterangan = $request->string('Keterangan')->toString();
            $kompre->save();

            if ($lulus === 'Y') {
                $kompre->komponen()->where('Lulus', 'N')->update(['Lulus' => 'Y']);
            }
        });

        return redirect()->route('kompre-admin.index')->with('status', 'Nilai Komprehensif berhasil disimpan.');
    }

    public function destroy(Kompre $kompre): RedirectResponse
    {
        abort_if($kompre->Lulus === 'Y', 422, 'Data Komprehensif sudah diset lulus, tidak dapat dihapus.');

        DB::transaction(function () use ($kompre) {
            $kompre->komponen()->update(['NA' => 'Y']);
            $kompre->update(['NA' => 'Y']);
        });

        return redirect()->route('kompre-admin.index')->with('status', 'Pendaftaran Komprehensif berhasil dihapus.');
    }
}
