<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\Mhsw;
use App\Models\MkPaket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Mass KRS registration for a whole Kelas cohort against a predefined
 * MkPaket course bundle — mirrors legacy `baa/batch.krs.php` +
 * `.prc.php`'s cohort-wide enrollment, but as one synchronous DB
 * transaction rather than legacy's per-student page-reload loop (this
 * codebase avoids queues elsewhere too — a cohort is small enough that a
 * single request is simpler and safer than background job infrastructure).
 * Auto-approves KRS (Khs.SetujuPA/KonfirmasiKRS='Y'), bypassing the
 * advisor-approval gate the student self-service KrsController enforces —
 * intentionally staff-privileged, same rationale as legacy.
 */
class BatchKrsController extends Controller
{
    public function index(Request $request): View
    {
        $kelasId = $request->integer('KelasID') ?: null;
        $kelas = $kelasId ? Kelas::find($kelasId) : null;

        return view('batch-krs.index', [
            'kelasList' => Kelas::where('NA', 'N')->orderByDesc('TahunID')->orderBy('Nama')->get(),
            'kelas' => $kelas,
            'paketList' => $kelas ? MkPaket::where('ProdiID', $kelas->ProdiID)->where('NA', 'N')->with('isi.mataKuliah')->orderBy('Nama')->get() : collect(),
            'jumlahMahasiswa' => $kelas ? Mhsw::where('KelasID', $kelas->KelasID)->where('NA', 'N')->count() : 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'KelasID' => ['required', 'exists:kelas,KelasID'],
            'MKPaketID' => ['required', 'exists:mkpaket,MKPaketID'],
            'TahunID' => ['required', 'string'],
        ]);

        $kelas = Kelas::findOrFail($request->integer('KelasID'));
        $paket = MkPaket::with('isi.mataKuliah')->findOrFail($request->integer('MKPaketID'));
        $tahunId = $request->string('TahunID')->toString();
        $hapusLama = $request->boolean('HapusKRSLama');

        $mahasiswa = Mhsw::where('KelasID', $kelas->KelasID)->where('NA', 'N')->get();

        $ringkasan = ['diproses' => 0, 'ditambahkan' => 0, 'dilewati' => 0];

        DB::transaction(function () use ($mahasiswa, $paket, $tahunId, $kelas, $hapusLama, &$ringkasan) {
            foreach ($mahasiswa as $mhsw) {
                $ringkasan['diproses']++;

                if ($hapusLama) {
                    $lamaKrs = Krs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('Final', '!=', 'Y')->get();
                    foreach ($lamaKrs as $lama) {
                        Jadwal::where('JadwalID', $lama->JadwalID)->where('JumlahMhswKRS', '>', 0)->decrement('JumlahMhswKRS');
                        $lama->delete();
                    }
                }

                $khs = Khs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->first();
                if (! $khs) {
                    $khs = new Khs([
                        'TahunID' => $tahunId,
                        'ProgramID' => $kelas->ProgramID,
                        'ProdiID' => $kelas->ProdiID,
                        'MhswID' => $mhsw->MhswID,
                        'StatusMhswID' => $mhsw->StatusMhswID,
                        'Sesi' => 1,
                        'MaxSKS' => 24,
                        'Keterangan' => 'Auto-registrasi (Batch KRS)',
                    ]);
                    $khs->KHSID = Khs::nextId();
                    $khs->save();
                }

                $sksTerpakai = (int) Krs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')->sum('SKS');

                foreach ($paket->isi as $item) {
                    $mk = $item->mataKuliah;
                    if (! $mk) {
                        continue;
                    }

                    $sudahAmbil = Krs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('MKID', $mk->MKID)->where('NA', 'N')->exists();
                    if ($sudahAmbil) {
                        $ringkasan['dilewati']++;

                        continue;
                    }

                    if ($sksTerpakai + $mk->SKS > 24) {
                        $ringkasan['dilewati']++;

                        continue;
                    }

                    $jadwal = Jadwal::where('ProdiID', $kelas->ProdiID)->where('ProgramID', $kelas->ProgramID)
                        ->where('TahunID', $tahunId)->where('MKID', $mk->MKID)->where('NA', 'N')->first();
                    if (! $jadwal || ($jadwal->JumlahMhswKRS ?? 0) >= $jadwal->Kapasitas) {
                        $ringkasan['dilewati']++;

                        continue;
                    }

                    $krs = new Krs([
                        'KodeID' => $mhsw->KodeID,
                        'KHSID' => $khs->KHSID,
                        'MhswID' => $mhsw->MhswID,
                        'TahunID' => $tahunId,
                        'JadwalID' => $jadwal->JadwalID,
                        'MKID' => $mk->MKID,
                        'MKKode' => $mk->MKKode,
                        'Nama' => $mk->Nama,
                        'SKS' => $mk->SKS,
                        'DosenID' => $jadwal->DosenID ?: '',
                        'RuangID' => $jadwal->RuangID ?: '',
                    ]);
                    $krs->KRSID = Krs::nextId();
                    $krs->save();

                    $jadwal->increment('JumlahMhswKRS');
                    $sksTerpakai += (int) $mk->SKS;
                    $ringkasan['ditambahkan']++;
                }

                $khs->SKS = $sksTerpakai;
                $khs->TotalSKS = $sksTerpakai;
                $khs->JumlahMK = Krs::where('MhswID', $mhsw->MhswID)->where('TahunID', $tahunId)->where('NA', 'N')->count();
                $khs->SetujuPA = 'Y';
                $khs->KonfirmasiKRS = 'Y';
                $khs->save();
            }
        });

        return back()->with(
            'status',
            "Batch KRS selesai: {$ringkasan['diproses']} mahasiswa diproses, {$ringkasan['ditambahkan']} baris KRS ditambahkan, {$ringkasan['dilewati']} dilewati (sudah ada/kelas penuh/SKS penuh)."
        );
    }
}
