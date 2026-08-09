<?php

namespace App\Http\Controllers;

use App\Http\Requests\MahasiswaBaru\ProsesMahasiswaBaruRequest;
use App\Models\Bipot;
use App\Models\Khs;
use App\Models\Mhsw;
use App\Models\Pmb;
use App\Models\Prodi;
use App\Models\Tagihan;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Bridges an accepted PMB candidate into an enrolled student: assigns a
 * NIM, copies biodata into a new Mhsw record, opens the first semester's
 * Khs, and (optionally) generates the first term's Tagihan from a Bipot fee
 * scheme. Mirrors legacy `baa/mhswbaru.prosesnim.php` ("Proses NIM").
 *
 * NIM generation note: the legacy `GetNextNIM()` helper lives in an
 * ionCube-encoded shared library and its exact algorithm could not be
 * recovered, so this uses a straightforward {TahunID}{ProdiID}{sequence}
 * scheme instead. Adjust if the institution's real NIM format differs.
 */
class MahasiswaBaruController extends Controller
{
    public function edit(Pmb $pmb): View
    {
        $pmb->load(['prodi', 'program', 'mahasiswa']);

        $tahun = Tahun::where('ProdiID', $pmb->ProdiID)->where('NA', 'N')->orderByDesc('TahunID')->get();
        $bipot = Bipot::where('ProdiID', $pmb->ProdiID)->where('NA', 'N')->orderByDesc('BIPOTID')->get();

        return view('mahasiswa-baru.edit', compact('pmb', 'tahun', 'bipot'));
    }

    public function store(ProsesMahasiswaBaruRequest $request, Pmb $pmb): RedirectResponse
    {
        abort_if($pmb->LulusUjian !== 'Y', 422, 'Calon mahasiswa ini belum dinyatakan lulus ujian PMB.');
        abort_if(filled($pmb->MhswID), 422, 'Calon mahasiswa ini sudah diproses menjadi mahasiswa (NIM: '.$pmb->MhswID.').');

        $tahunId = $request->string('TahunID')->toString();

        $mhsw = DB::transaction(function () use ($request, $pmb, $tahunId) {
            $nim = $this->generateNim($tahunId, $pmb->ProdiID);

            $mhsw = new Mhsw([
                'ProgramID' => $pmb->ProgramID,
                'ProdiID' => $pmb->ProdiID,
                'StatusAwalID' => $pmb->StatusAwalID,
                'StatusMhswID' => 'A',
                'Nama' => $pmb->Nama,
                'Kelamin' => $pmb->Kelamin,
                'WargaNegara' => $pmb->WargaNegara,
                'Kebangsaan' => $pmb->Kebangsaan,
                'TempatLahir' => $pmb->TempatLahir,
                'TanggalLahir' => $pmb->TanggalLahir,
                'Agama' => $pmb->Agama,
                'StatusSipil' => $pmb->StatusSipil,
                'TinggiBadan' => $pmb->TinggiBadan,
                'BeratBadan' => $pmb->BeratBadan,
                'Alamat' => $pmb->Alamat,
                'Kota' => $pmb->Kota,
                'RT' => $pmb->RT,
                'RW' => $pmb->RW,
                'KodePos' => $pmb->KodePos,
                'Propinsi' => $pmb->Propinsi,
                'Negara' => $pmb->Negara,
                'Telepon' => $pmb->Telepon,
                'Handphone' => $pmb->Handphone,
                'Email' => $pmb->Email,
                'AlamatAsal' => $pmb->AlamatAsal,
                'KotaAsal' => $pmb->KotaAsal,
                'PropinsiAsal' => $pmb->PropinsiAsal,
                'NegaraAsal' => $pmb->NegaraAsal,
                'TeleponAsal' => $pmb->TeleponAsal,
                'NamaAyah' => $pmb->NamaAyah,
                'AgamaAyah' => $pmb->AgamaAyah,
                'PendidikanAyah' => $pmb->PendidikanAyah,
                'PekerjaanAyah' => $pmb->PekerjaanAyah,
                'HidupAyah' => $pmb->HidupAyah,
                'PenghasilanAyah' => $pmb->PenghasilanAyah,
                'NamaIbu' => $pmb->NamaIbu,
                'AgamaIbu' => $pmb->AgamaIbu,
                'PendidikanIbu' => $pmb->PendidikanIbu,
                'PekerjaanIbu' => $pmb->PekerjaanIbu,
                'HidupIbu' => $pmb->HidupIbu,
                'PenghasilanIbu' => $pmb->PenghasilanIbu,
                'AlamatOrtu' => $pmb->AlamatOrtu,
                'KotaOrtu' => $pmb->KotaOrtu,
                'PropinsiOrtu' => $pmb->PropinsiOrtu,
                'NegaraOrtu' => $pmb->NegaraOrtu,
                'TeleponOrtu' => $pmb->TeleponOrtu,
                'HandphoneOrtu' => $pmb->HandphoneOrtu,
                'EmailOrtu' => $pmb->EmailOrtu,
                'PendidikanTerakhir' => $pmb->PendidikanTerakhir,
                'AsalSekolah' => $pmb->AsalSekolah,
                'JenisSekolahID' => $pmb->JenisSekolahID,
                'AlamatSekolah' => $pmb->AlamatSekolah,
                'KotaSekolah' => $pmb->KotaSekolah,
                'JurusanSekolah' => $pmb->JurusanSekolah,
                'NilaiSekolah' => $pmb->NilaiSekolah,
                'TahunLulus' => $pmb->TahunLulus,
                'AsalPT' => $pmb->AsalPT,
                'ProdiAsalPT' => $pmb->ProdiAsalPT,
                'LulusAsalPT' => $pmb->LulusAsalPT,
                'TglLulusAsalPT' => $pmb->TglLulusAsalPT,
                'Pilihan1' => $pmb->Pilihan1,
                'Pilihan2' => $pmb->Pilihan2,
                'Pilihan3' => $pmb->Pilihan3,
                'PrestasiTambahan' => $pmb->PrestasiTambahan,
                'LulusUjian' => $pmb->LulusUjian,
                'NilaiUjian' => $pmb->NilaiUjian,
                'GradeNilai' => $pmb->GradeNilai,
                'Syarat' => $pmb->Syarat,
                'SyaratLengkap' => $pmb->SyaratLengkap,
                'TotalBiaya' => $pmb->TotalBiaya,
                'TotalBayar' => $pmb->TotalBayar,
                'BIPOTID' => $pmb->BIPOTID,
                'TahunID' => $tahunId,
                'SemesterAwal' => $tahunId,
            ]);
            $mhsw->MhswID = $nim;
            $mhsw->Login = $nim;
            $mhsw->Password = (string) $pmb->TanggalLahir;
            $mhsw->KDPIN = (string) random_int(100000, 999999);
            $mhsw->PMBID = $pmb->PMBID;
            $mhsw->TanggalMasuk = now();
            $mhsw->BatasStudi = (int) substr($tahunId, 0, 4) + 7;
            $mhsw->LoginBuat = 'system';
            $mhsw->save();

            $pmb->MhswID = $nim;
            $pmb->save();

            $khs = new Khs([
                'TahunID' => $tahunId,
                'ProgramID' => $pmb->ProgramID,
                'ProdiID' => $pmb->ProdiID,
                'MhswID' => $nim,
                'StatusMhswID' => 'A',
                'Sesi' => 1,
                'MaxSKS' => (int) (Prodi::find($pmb->ProdiID)?->DefSKS ?? 0),
                'Keterangan' => 'Auto-registrasi (Proses Mahasiswa Baru)',
            ]);
            $khs->KHSID = Khs::nextId();
            $khs->save();

            if ($bipotId = $request->integer('BIPOTID')) {
                $this->generateTagihanAwal($bipotId, $nim, $tahunId, $pmb);
            }

            return $mhsw;
        });

        return redirect()->route('mahasiswa.show', $mhsw)->with('status', 'Mahasiswa baru berhasil diproses dengan NIM '.$mhsw->MhswID.'.');
    }

    protected function generateNim(string $tahunId, string $prodiId): string
    {
        $prefix = substr($tahunId, 0, 4).$prodiId;

        $last = Mhsw::where('MhswID', 'like', $prefix.'%')->orderByDesc('MhswID')->value('MhswID');
        $urut = $last ? ((int) substr($last, strlen($prefix)) + 1) : 1;

        return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate flat-fee (non per-SKS) first-term bill lines from the
     * chosen Bipot scheme's auto-apply items, filtered to those that apply
     * to this student's StatusAwalID and starting semester 1. Mirrors the
     * flat-fee branch of legacy `ProsesBIPOT()`.
     */
    protected function generateTagihanAwal(int $bipotId, string $mhswId, string $tahunId, Pmb $pmb): void
    {
        $bipot = Bipot::with('items')->find($bipotId);
        if (! $bipot) {
            return;
        }

        foreach ($bipot->items as $item) {
            if ($item->Otomatis !== 'Y' || $item->PerMataKuliah === 'Y' || $item->PerSKS === 'Y' || $item->PerSKSPraktek === 'Y' || $item->PerLab === 'Y') {
                continue;
            }
            if ((int) $item->MulaiSesi > 1) {
                continue;
            }
            if (filled($item->StatusAwalID) && ! str_contains($item->StatusAwalID, '.'.$pmb->StatusAwalID.'.')) {
                continue;
            }

            $tagihan = new Tagihan([
                'KodeID' => $pmb->KodeID,
                'COAID' => $item->COAID,
                'PMBMhswID' => 1,
                'PMBID' => $pmb->PMBID,
                'MhswID' => $mhswId,
                'Sesi' => 1,
                'TahunID' => $tahunId,
                'BIPOT2ID' => $item->BIPOT2ID,
                'BIPOTNamaID' => $item->BIPOTNamaID,
                'Nama' => $item->bipotNama->Nama ?? '',
                'TrxID' => $item->TrxID,
                'Jumlah' => 1,
                'Besar' => $item->Jumlah,
                'Catatan' => 'Auto-registrasi',
                'NA' => 'N',
            ]);
            $tagihan->BIPOTMhswID = Tagihan::nextId();
            $tagihan->save();
        }
    }
}
