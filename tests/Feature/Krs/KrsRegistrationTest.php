<?php

namespace Tests\Feature\Krs;

use App\Models\Jadwal;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\Prodi;
use Tests\TestCase;

class KrsRegistrationTest extends TestCase
{
    private Mhsw $mhsw;

    private Jadwal $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        Prodi::firstOrCreate(['ProdiID' => 'TSTKRSP'], ['KodeID' => 'UBH', 'Nama' => 'Prodi KRS Test', 'JenjangID' => 'S1', 'DefSKS' => 24]);

        $mk = new MataKuliah(['ProdiID' => 'TSTKRSP', 'MKKode' => 'KRS101', 'Nama' => 'MK KRS Test', 'SKS' => 3, 'KodeID' => 'UBH']);
        $mk->MKID = MataKuliah::nextId();
        $mk->save();

        $this->jadwal = new Jadwal([
            'TahunID' => '20231', 'ProdiID' => 'TSTKRSP', 'ProgramID' => 'R', 'NamaKelas' => 'A',
            'MKID' => $mk->MKID, 'MKKode' => 'KRS101', 'Nama' => 'MK KRS Test', 'DosenID' => '',
            'Kapasitas' => 1, 'NA' => 'N',
        ]);
        $this->jadwal->JadwalID = Jadwal::nextId();
        $this->jadwal->save();

        $this->mhsw = new Mhsw(['Nama' => 'Mhsw KRS Test', 'ProdiID' => 'TSTKRSP', 'ProgramID' => '', 'KodeID' => 'UBH', 'TanggalMasuk' => now()]);
        $this->mhsw->MhswID = 'TSTKRSM1';
        $this->mhsw->Login = 'TSTKRSM1';
        $this->mhsw->Password = 'rahasia123';
        $this->mhsw->StatusMhswID = 'A';
        $this->mhsw->save();
    }

    public function test_student_can_register_an_available_course(): void
    {
        $response = $this->actingAs($this->mhsw, 'mhsw')
            ->post('/krs', ['JadwalID' => $this->jadwal->JadwalID]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertSame(1, Krs::where('MhswID', 'TSTKRSM1')->where('JadwalID', $this->jadwal->JadwalID)->count());
    }

    public function test_student_cannot_register_the_same_course_twice(): void
    {
        $this->actingAs($this->mhsw, 'mhsw')->post('/krs', ['JadwalID' => $this->jadwal->JadwalID]);

        $response = $this->actingAs($this->mhsw, 'mhsw')->post('/krs', ['JadwalID' => $this->jadwal->JadwalID]);

        $response->assertStatus(422);
        $this->assertSame(1, Krs::where('MhswID', 'TSTKRSM1')->where('JadwalID', $this->jadwal->JadwalID)->count());
    }

    public function test_student_cannot_register_a_full_class(): void
    {
        // Kapasitas is 1 — fill it with another student first.
        $other = new Mhsw(['Nama' => 'Mhsw KRS Filler', 'ProdiID' => 'TSTKRSP', 'ProgramID' => '', 'KodeID' => 'UBH', 'TanggalMasuk' => now()]);
        $other->MhswID = 'TSTKRSM2';
        $other->Login = 'TSTKRSM2';
        $other->Password = 'rahasia123';
        $other->StatusMhswID = 'A';
        $other->save();
        $this->actingAs($other, 'mhsw')->post('/krs', ['JadwalID' => $this->jadwal->JadwalID]);

        $response = $this->actingAs($this->mhsw, 'mhsw')->post('/krs', ['JadwalID' => $this->jadwal->JadwalID]);

        $response->assertStatus(422);
        $this->assertSame(0, Krs::where('MhswID', 'TSTKRSM1')->count());
    }

    public function test_krs_cannot_be_changed_once_pa_has_approved_it(): void
    {
        $this->actingAs($this->mhsw, 'mhsw')->post('/krs', ['JadwalID' => $this->jadwal->JadwalID]);
        Khs::where('MhswID', 'TSTKRSM1')->where('TahunID', '20231')->update(['SetujuPA' => 'Y']);
        $krs = Krs::where('MhswID', 'TSTKRSM1')->first();

        $response = $this->actingAs($this->mhsw, 'mhsw')->delete("/krs/{$krs->KRSID}");

        $response->assertStatus(422);
        $this->assertSame(1, Krs::where('MhswID', 'TSTKRSM1')->where('NA', 'N')->count());
    }
}
