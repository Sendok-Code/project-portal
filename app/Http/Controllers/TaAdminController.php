<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaAdmin\StoreTaDosenRequest;
use App\Http\Requests\TaAdmin\UpdateLulusTaRequest;
use App\Http\Requests\TaAdmin\UpdateRegistrasiRequest;
use App\Http\Requests\TaAdmin\UpdateUjianTaRequest;
use App\Http\Requests\TaAdmin\UpdateYudisiumRequest;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\Nilai;
use App\Models\StatusLulus;
use App\Models\Ta;
use App\Models\TaDosen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Jurusan/BAA-side TA/Skripsi administration: approve/reject registration,
 * assign advisor(s), schedule Seminar Proposal / Seminar Hasil, and record
 * the final grade (propagating it into the student's Krs/transcript row).
 * Mirrors legacy `jur/ta.edit.php` + `ta.pembimbing.php` + `ta.ujian*.php` +
 * `ta.lulus.php`.
 */
class TaAdminController extends Controller
{
    public function index(Request $request): View
    {
        $ta = Ta::query()
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($sub) => $sub->where('MhswID', 'like', $term)->orWhere('Judul', 'like', $term));
            })
            ->with(['mahasiswa.prodi', 'dosenPembimbing', 'statusLulus'])
            ->withCount('bimbingan')
            ->orderByDesc('TglDaftar')
            ->paginate(25)
            ->withQueryString();

        return view('ta-admin.index', compact('ta'));
    }

    public function edit(Ta $ta): View
    {
        $ta->load([
            'mahasiswa.prodi', 'dosenPembimbing', 'dosenPembimbing2', 'dosenPenguji', 'dosenPengujiProposal',
            'statusLulus', 'coAdvisors.dosen', 'panelHasil.dosen', 'panelProposal.dosen', 'bimbingan',
        ]);

        return view('ta-admin.edit', [
            'ta' => $ta,
            'statusLulus' => StatusLulus::where('NA', 'N')->get(),
            'nilai' => Nilai::where('ProdiID', $ta->mahasiswa->ProdiID ?? '')->where('NA', 'N')->orderByDesc('Bobot')->get(),
            'dosen' => Dosen::orderBy('Nama')->get(),
        ]);
    }

    public function updateRegistrasi(UpdateRegistrasiRequest $request, Ta $ta): RedirectResponse
    {
        abort_if($ta->Lulus === 'Y', 422, 'Data TA sudah lulus, tidak dapat diubah lagi.');

        $ta->update($request->validated());

        return back()->with('status', 'Data registrasi TA berhasil diperbarui.');
    }

    public function storeDosen(StoreTaDosenRequest $request, Ta $ta): RedirectResponse
    {
        abort_if($ta->Lulus === 'Y', 422, 'Data TA sudah lulus, tidak dapat diubah lagi.');

        $dosenId = $request->string('DosenID')->toString();
        $tipe = $request->integer('Tipe');

        abort_if(in_array($dosenId, [$ta->Pembimbing, $ta->Penguji, $ta->PengujiProposal], true), 422, 'Dosen ini sudah memiliki peran lain pada TA ini.');
        abort_if($ta->dosenTambahan()->where('Tipe', $tipe)->where('DosenID', $dosenId)->where('NA', 'N')->exists(), 422, 'Dosen ini sudah ditambahkan.');

        $taDosen = new TaDosen([
            'TAID' => $ta->TAID,
            'Tipe' => $tipe,
            'MhswID' => $ta->MhswID,
            'DosenID' => $dosenId,
        ]);
        $taDosen->save();

        if ($tipe === 0 && blank($ta->Pembimbing2)) {
            $ta->Pembimbing2 = $dosenId;
            $ta->save();
        }

        return back()->with('status', 'Dosen berhasil ditambahkan.');
    }

    public function destroyDosen(TaDosen $taDosen): RedirectResponse
    {
        $ta = $taDosen->ta;
        abort_if($ta->Lulus === 'Y', 422, 'Data TA sudah lulus, tidak dapat diubah lagi.');

        $wasP2 = $ta->Pembimbing2 === $taDosen->DosenID;
        $taDosen->delete();

        if ($wasP2) {
            $ta->Pembimbing2 = $ta->coAdvisors()->value('DosenID') ?? '';
            $ta->save();
        }

        return back()->with('status', 'Dosen berhasil dihapus.');
    }

    public function updateUjian(Ta $ta, string $jenis, UpdateUjianTaRequest $request): RedirectResponse
    {
        abort_unless(in_array($jenis, ['proposal', 'hasil'], true), 404);
        abort_if($ta->Lulus === 'Y', 422, 'Data TA sudah lulus, tidak dapat diubah lagi.');

        if ($jenis === 'proposal') {
            $ta->PengujiProposal = $request->string('Penguji');
            $ta->TglUjianProposal = $request->date('Tanggal');
            $ta->JamUjianProposal = $request->string('Jam');
        } else {
            $ta->Penguji = $request->string('Penguji');
            $ta->TglUjian = $request->date('Tanggal');
            $ta->JamUjian = $request->string('Jam');
        }
        $ta->save();

        return back()->with('status', 'Jadwal '.($jenis === 'proposal' ? 'Seminar Proposal' : 'Seminar Hasil/Ujian').' berhasil disimpan.');
    }

    public function updateLulus(UpdateLulusTaRequest $request, Ta $ta): RedirectResponse
    {
        abort_if($ta->Lulus === 'Y', 422, 'Data TA sudah lulus, tidak dapat diubah lagi.');

        DB::transaction(function () use ($request, $ta) {
            $statusLulus = StatusLulus::findOrFail($request->string('StatusLulusID'));
            $nilai = Nilai::findOrFail($request->integer('NilaiID'));

            $ta->StatusLulusID = $statusLulus->StatusLulusID;
            $ta->Lulus = $statusLulus->Lulus;
            $ta->GradeNilai = $nilai->Nama;
            $ta->BobotNilai = $nilai->Bobot;
            $ta->Keterangan = $request->string('Keterangan')->toString();
            $ta->save();

            $mkIds = MataKuliah::where('TugasAkhir', 'Y')->pluck('MKID');
            Krs::where('MhswID', $ta->MhswID)->where('NA', 'N')->whereIn('MKID', $mkIds)
                ->update(['BobotNilai' => $nilai->Bobot, 'GradeNilai' => $nilai->Nama]);
        });

        return redirect()->route('ta-admin.index')->with('status', 'Nilai TA berhasil disimpan.');
    }

    /**
     * Issue the SK Yudisium (graduation decree number) for a passed thesis
     * and flip the student's academic status to Lulus. Mirrors legacy
     * `modules/baa/skyudisium.php`, simplified to a per-student action
     * instead of a bulk picker.
     */
    public function updateYudisium(UpdateYudisiumRequest $request, Ta $ta): RedirectResponse
    {
        abort_unless($ta->Lulus === 'Y', 422, 'TA harus dinyatakan lulus sebelum SK Yudisium dapat diterbitkan.');
        abort_if(filled($ta->SKYudisium), 422, 'SK Yudisium untuk TA ini sudah diterbitkan.');

        DB::transaction(function () use ($request, $ta) {
            $ta->SKYudisium = $request->string('SKYudisium')->toString();
            $ta->TglSKYudisium = $request->date('TglSKYudisium');
            $ta->save();

            Mhsw::where('MhswID', $ta->MhswID)->update(['StatusMhswID' => 'L']);
        });

        return back()->with('status', 'SK Yudisium berhasil diterbitkan.');
    }
}
