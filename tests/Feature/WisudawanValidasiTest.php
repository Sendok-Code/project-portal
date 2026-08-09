<?php

namespace Tests\Feature;

use App\Models\Fakultas;
use App\Models\Karyawan;
use App\Models\Mhsw;
use App\Models\Prodi;
use App\Models\Wisuda;
use App\Models\WisudaPrasyarat;
use App\Models\Wisudawan;
use Tests\TestCase;

class WisudawanValidasiTest extends TestCase
{
    private Karyawan $karyawan;

    private Wisudawan $wisudawan;

    private string $prasyaratId;

    protected function setUp(): void
    {
        parent::setUp();

        Fakultas::firstOrCreate(['FakultasID' => 'TSTWSF'], ['Nama' => 'Fakultas Wisuda Test', 'KodeID' => 'UBH']);
        Prodi::firstOrCreate(['ProdiID' => 'TSTWSP'], ['KodeID' => 'UBH', 'FakultasID' => 'TSTWSF', 'Nama' => 'Prodi Wisuda Test', 'JenjangID' => 'S1']);

        $mhsw = new Mhsw(['Nama' => 'Mhsw Wisuda Validasi Test', 'ProdiID' => 'TSTWSP', 'TanggalMasuk' => now()->subYears(4), 'ProgramID' => '']);
        $mhsw->MhswID = 'TSTWSM1';
        $mhsw->Login = 'TSTWSM1';
        $mhsw->Password = 'rahasia123';
        $mhsw->StatusMhswID = 'A';
        $mhsw->save();

        $wisuda = new Wisuda(['KodeID' => 'UBH', 'TahunID' => '20261', 'Nama' => 'Wisuda Validasi Test', 'PeriodeID' => 1, 'NA' => 'N']);
        $wisuda->WisudaID = (int) (Wisuda::max('WisudaID') ?? 0) + 1;
        $wisuda->save();

        $prasyarat = WisudaPrasyarat::create(['PrasyaratID' => 'TSTPRS1', 'Nama' => 'Bebas Perpustakaan Test', 'NA' => 'N']);

        $this->wisudawan = new Wisudawan([
            'WisudaID' => $wisuda->WisudaID, 'KodeID' => 'UBH', 'TahunID' => '20261', 'MhswID' => 'TSTWSM1',
            'Judul' => 'Judul Skripsi Test', 'IPK' => 3.5, 'Prasyarat' => '', 'PrasyaratLengkap' => 'N', 'Valid' => 'N',
        ]);
        $this->wisudawan->WisudawanID = Wisudawan::nextId();
        $this->wisudawan->save();

        $karyawan = new Karyawan(['Nama' => 'Staff Wisuda Test', 'LevelID' => 1]);
        $karyawan->Login = 'TSTWSK1';
        $karyawan->Password = 'rahasia123';
        $karyawan->save();
        $this->karyawan = $karyawan;

        $this->prasyaratId = $prasyarat->PrasyaratID;
    }

    public function test_validasi_is_blocked_until_prasyarat_checklist_is_complete(): void
    {
        $response = $this->actingAs($this->karyawan, 'karyawan')
            ->put("/wisudawan-admin/{$this->wisudawan->WisudawanID}/validasi");

        $response->assertStatus(422);
        $this->assertSame('N', $this->wisudawan->fresh()->Valid);
    }

    public function test_validasi_issues_numbering_and_sets_status_to_lulus_once_prasyarat_is_complete(): void
    {
        $this->actingAs($this->karyawan, 'karyawan')->put(
            "/wisudawan-admin/{$this->wisudawan->WisudawanID}/prasyarat",
            ['Prasyarat' => [$this->prasyaratId]]
        );
        $this->assertSame('Y', $this->wisudawan->fresh()->PrasyaratLengkap);

        $response = $this->actingAs($this->karyawan, 'karyawan')
            ->put("/wisudawan-admin/{$this->wisudawan->WisudawanID}/validasi");

        $response->assertRedirect();
        $this->wisudawan->refresh();
        $this->assertSame('Y', $this->wisudawan->Valid);
        $this->assertNotEmpty($this->wisudawan->NomerIjazah);
        $this->assertNotEmpty($this->wisudawan->NomerTranskrip);
        $this->assertSame('L', Mhsw::find('TSTWSM1')->StatusMhswID);
    }

    public function test_validasi_cannot_run_twice(): void
    {
        $this->actingAs($this->karyawan, 'karyawan')->put(
            "/wisudawan-admin/{$this->wisudawan->WisudawanID}/prasyarat",
            ['Prasyarat' => [$this->prasyaratId]]
        );
        $this->actingAs($this->karyawan, 'karyawan')->put("/wisudawan-admin/{$this->wisudawan->WisudawanID}/validasi");

        $response = $this->actingAs($this->karyawan, 'karyawan')
            ->put("/wisudawan-admin/{$this->wisudawan->WisudawanID}/validasi");

        $response->assertStatus(422);
    }
}
