<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Karyawan;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\MkPaket;
use App\Models\MkPaketIsi;
use App\Models\Prodi;
use App\Models\Program;
use Tests\TestCase;

class BatchKrsTest extends TestCase
{
    private Karyawan $karyawan;

    private Kelas $kelas;

    private MkPaket $paket;

    protected function setUp(): void
    {
        parent::setUp();

        Prodi::firstOrCreate(['ProdiID' => 'TSTBKP'], ['KodeID' => 'UBH', 'Nama' => 'Prodi Batch Test', 'JenjangID' => 'S1']);
        Program::firstOrCreate(['ProgramID' => 'TSTBKPG'], ['Nama' => 'Program Batch Test']);

        $mk1 = new MataKuliah(['ProdiID' => 'TSTBKP', 'MKKode' => 'BK101', 'Nama' => 'MK Batch Satu', 'SKS' => 3, 'KodeID' => 'UBH']);
        $mk1->MKID = MataKuliah::nextId();
        $mk1->save();
        $mk2 = new MataKuliah(['ProdiID' => 'TSTBKP', 'MKKode' => 'BK102', 'Nama' => 'MK Batch Dua', 'SKS' => 2, 'KodeID' => 'UBH']);
        $mk2->MKID = MataKuliah::nextId();
        $mk2->save();

        foreach ([$mk1, $mk2] as $mk) {
            $jadwal = new Jadwal([
                'TahunID' => '20231', 'ProdiID' => 'TSTBKP', 'ProgramID' => 'TSTBKPG', 'NamaKelas' => 'A',
                'MKID' => $mk->MKID, 'MKKode' => $mk->MKKode, 'Nama' => $mk->Nama, 'DosenID' => '',
                'Kapasitas' => 40, 'NA' => 'N',
            ]);
            $jadwal->JadwalID = Jadwal::nextId();
            $jadwal->save();
        }

        $this->kelas = new Kelas(['Nama' => 'Kelas Batch Test', 'KodeID' => 'UBH', 'ProdiID' => 'TSTBKP', 'ProgramID' => 'TSTBKPG', 'TahunID' => '20231', 'KapasitasSekarang' => 0, 'KapasitasMaksimum' => 40, 'NA' => 'N']);
        $this->kelas->KelasID = (int) (Kelas::max('KelasID') ?? 0) + 1;
        $this->kelas->save();

        foreach (['TSTBKM1', 'TSTBKM2'] as $mhswId) {
            $mhsw = new Mhsw(['Nama' => 'Mhsw '.$mhswId, 'ProdiID' => 'TSTBKP', 'ProgramID' => 'TSTBKPG', 'KelasID' => $this->kelas->KelasID, 'TanggalMasuk' => now()]);
            $mhsw->MhswID = $mhswId;
            $mhsw->Login = $mhswId;
            $mhsw->Password = 'rahasia123';
            $mhsw->StatusMhswID = 'A';
            $mhsw->save();
        }

        $this->paket = new MkPaket(['ProdiID' => 'TSTBKP', 'Nama' => 'Paket Batch Test', 'KodeID' => 'UBH']);
        $this->paket->save();
        MkPaketIsi::create(['MKPaketID' => $this->paket->MKPaketID, 'MKID' => $mk1->MKID, 'NA' => 'N']);
        MkPaketIsi::create(['MKPaketID' => $this->paket->MKPaketID, 'MKID' => $mk2->MKID, 'NA' => 'N']);

        $karyawan = new Karyawan(['Nama' => 'Staff Batch Test', 'LevelID' => 1]);
        $karyawan->Login = 'TSTBKK1';
        $karyawan->Password = 'rahasia123';
        $karyawan->save();
        $this->karyawan = $karyawan;
    }

    public function test_batch_enrolls_every_student_in_the_class_into_every_package_course(): void
    {
        $response = $this->actingAs($this->karyawan, 'karyawan')->post('/batch-krs', [
            'KelasID' => $this->kelas->KelasID,
            'MKPaketID' => $this->paket->MKPaketID,
            'TahunID' => '20231',
        ]);

        $response->assertRedirect();
        $this->assertSame(2, Krs::where('MhswID', 'TSTBKM1')->count());
        $this->assertSame(2, Krs::where('MhswID', 'TSTBKM2')->count());

        $khs = \App\Models\Khs::where('MhswID', 'TSTBKM1')->where('TahunID', '20231')->first();
        $this->assertSame('Y', $khs->SetujuPA);
        $this->assertSame('Y', $khs->KonfirmasiKRS);
        $this->assertSame(5, $khs->SKS);
    }

    public function test_rerunning_the_same_batch_does_not_duplicate_krs_rows(): void
    {
        $payload = ['KelasID' => $this->kelas->KelasID, 'MKPaketID' => $this->paket->MKPaketID, 'TahunID' => '20231'];

        $this->actingAs($this->karyawan, 'karyawan')->post('/batch-krs', $payload);
        $this->actingAs($this->karyawan, 'karyawan')->post('/batch-krs', $payload);

        $this->assertSame(2, Krs::where('MhswID', 'TSTBKM1')->count());
        $this->assertSame(2, Krs::where('MhswID', 'TSTBKM2')->count());
    }
}
