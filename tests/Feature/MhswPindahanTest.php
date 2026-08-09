<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\Mhsw;
use App\Models\Prodi;
use App\Models\Program;
use App\Models\Tahun;
use Tests\TestCase;

class MhswPindahanTest extends TestCase
{
    public function test_pindah_prodi_issues_a_new_nim_and_closes_the_old_record(): void
    {
        Prodi::firstOrCreate(['ProdiID' => 'TSTPDA'], ['KodeID' => 'UBH', 'Nama' => 'Prodi Asal Test', 'JenjangID' => 'S1', 'DefSKS' => 24]);
        Prodi::firstOrCreate(['ProdiID' => 'TSTPDB'], ['KodeID' => 'UBH', 'Nama' => 'Prodi Tujuan Test', 'JenjangID' => 'S1', 'DefSKS' => 24]);
        Program::firstOrCreate(['ProgramID' => 'TSTPDPG'], ['Nama' => 'Program Test']);

        $tahun = new Tahun(['TahunID' => '20231', 'KodeID' => 'UBH', 'ProdiID' => 'TSTPDB', 'ProgramID' => 'TSTPDPG', 'Nama' => 'Ganjil Test']);
        $tahun->ID = Tahun::nextId();
        $tahun->save();

        $mhsw = new Mhsw(['Nama' => 'Mhsw Pindahan Test', 'ProdiID' => 'TSTPDA', 'ProgramID' => 'TSTPDPG', 'TanggalMasuk' => now(), 'TanggalLahir' => '2000-01-01']);
        $mhsw->MhswID = 'TSTPDM1';
        $mhsw->Login = 'TSTPDM1';
        $mhsw->Password = 'rahasia123';
        $mhsw->StatusMhswID = 'A';
        $mhsw->StatusAwalID = 'A';
        $mhsw->save();

        $karyawan = new Karyawan(['Nama' => 'Staff Pindahan Test', 'LevelID' => 1]);
        $karyawan->Login = 'TSTPDK1';
        $karyawan->Password = 'rahasia123';
        $karyawan->save();

        $response = $this->actingAs($karyawan, 'karyawan')->post('/mhsw-pindahan/prodi/TSTPDM1', [
            'ProdiID' => 'TSTPDB',
            'ProgramID' => 'TSTPDPG',
            'TahunID' => '20231',
        ]);

        $response->assertRedirect();

        $lama = Mhsw::find('TSTPDM1');
        $this->assertSame('Y', $lama->Keluar);
        $this->assertSame('D', $lama->StatusMhswID);

        $expectedNim = substr('20231', 0, 4).'TSTPDB0001';
        $baru = Mhsw::find($expectedNim);
        $this->assertNotNull($baru, 'Expected a new Mhsw row with the generated NIM to exist.');
        $this->assertSame('TSTPDB', $baru->ProdiID);
        $this->assertSame('A', $baru->StatusMhswID);
        $this->assertSame('D', $baru->StatusAwalID);
    }
}
