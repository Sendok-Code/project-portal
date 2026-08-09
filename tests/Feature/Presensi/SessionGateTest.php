<?php

namespace Tests\Feature\Presensi;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\JenisPresensi;
use App\Models\Khs;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mhsw;
use App\Models\Prodi;
use App\Models\Presensi;
use App\Models\PresensiMhsw;
use Tests\TestCase;

class SessionGateTest extends TestCase
{
    private Dosen $dosen;

    private Jadwal $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        JenisPresensi::firstOrCreate(['JenisPresensiID' => 'H'], ['Nama' => 'Hadir', 'Nilai' => 1, 'Def' => 'Y', 'NA' => 'N']);
        JenisPresensi::firstOrCreate(['JenisPresensiID' => 'A'], ['Nama' => 'Alpa', 'Nilai' => 0, 'Def' => 'N', 'NA' => 'N']);

        Prodi::firstOrCreate(['ProdiID' => 'TSTGATE'], ['KodeID' => 'UBH', 'Nama' => 'Prodi Gate Test', 'JenjangID' => 'S1']);

        $this->dosen = new Dosen(['Nama' => 'Dosen Gate Test']);
        $this->dosen->Login = 'TSTGATED1';
        $this->dosen->Password = 'rahasia123';
        $this->dosen->save();

        $mk = new MataKuliah(['ProdiID' => 'TSTGATE', 'MKKode' => 'GTE101', 'Nama' => 'MK Gate Test', 'SKS' => 3, 'KodeID' => 'UBH']);
        $mk->MKID = MataKuliah::nextId();
        $mk->save();

        $this->jadwal = new Jadwal([
            'TahunID' => '20231', 'ProdiID' => 'TSTGATE', 'ProgramID' => 'R', 'NamaKelas' => 'A',
            'MKID' => $mk->MKID, 'MKKode' => 'GTE101', 'Nama' => 'MK Gate Test', 'DosenID' => $this->dosen->Login,
            'Kapasitas' => 40, 'HariID' => now()->dayOfWeek, 'JamMulai' => now()->format('H:i:s'),
            'JamSelesai' => now()->addHour()->format('H:i:s'), 'NA' => 'N',
        ]);
        $this->jadwal->JadwalID = Jadwal::nextId();
        $this->jadwal->save();

        config(['presensi.ip_prefixes' => []]);
    }

    public function test_session_creation_is_allowed_on_the_right_day_and_time(): void
    {
        $response = $this->actingAs($this->dosen, 'dosen')
            ->post("/dosen/kelas/{$this->jadwal->JadwalID}/presensi", [
                'Tanggal' => now()->toDateString(),
                'Tipe' => 'KULIAH',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertSame(1, Presensi::where('JadwalID', $this->jadwal->JadwalID)->count());
    }

    public function test_session_creation_is_blocked_outside_the_scheduled_time_window(): void
    {
        $this->jadwal->JamMulai = now()->addHours(12)->format('H:i:s');
        $this->jadwal->save();

        $response = $this->actingAs($this->dosen, 'dosen')
            ->post("/dosen/kelas/{$this->jadwal->JadwalID}/presensi", [
                'Tanggal' => now()->toDateString(),
                'Tipe' => 'KULIAH',
            ]);

        $response->assertStatus(422);
        $this->assertSame(0, Presensi::where('JadwalID', $this->jadwal->JadwalID)->count());
    }

    public function test_jenjang_b_prodi_bypasses_the_day_and_time_gate(): void
    {
        Prodi::where('ProdiID', 'TSTGATE')->update(['JenjangID' => 'B']);
        $this->jadwal->JamMulai = now()->addHours(12)->format('H:i:s');
        $this->jadwal->save();

        $response = $this->actingAs($this->dosen, 'dosen')
            ->post("/dosen/kelas/{$this->jadwal->JadwalID}/presensi", [
                'Tanggal' => now()->toDateString(),
                'Tipe' => 'KULIAH',
            ]);

        $response->assertRedirect();
        $this->assertSame(1, Presensi::where('JadwalID', $this->jadwal->JadwalID)->count());
    }

    public function test_student_with_more_than_four_unexcused_absences_has_grading_locked(): void
    {
        $mhsw = new Mhsw(['Nama' => 'Mhsw Gate Test', 'ProdiID' => 'TSTGATE', 'TanggalMasuk' => now()]);
        $mhsw->MhswID = 'TSTGATEM1';
        $mhsw->Login = 'TSTGATEM1';
        $mhsw->Password = 'rahasia123';
        $mhsw->StatusMhswID = 'A';
        $mhsw->save();

        $khs = new Khs(['TahunID' => '20231', 'KodeID' => 'UBH', 'ProdiID' => 'TSTGATE', 'MhswID' => 'TSTGATEM1', 'StatusMhswID' => 'A', 'Sesi' => 1]);
        $khs->KHSID = Khs::nextId();
        $khs->save();

        $krs = new Krs([
            'KodeID' => 'UBH', 'KHSID' => $khs->KHSID, 'MhswID' => 'TSTGATEM1', 'TahunID' => '20231',
            'JadwalID' => $this->jadwal->JadwalID, 'MKID' => $this->jadwal->MKID, 'MKKode' => 'GTE101',
            'Nama' => 'MK Gate Test', 'SKS' => 3, 'NA' => 'N',
        ]);
        $krs->KRSID = Krs::nextId();
        $krs->save();

        // 5 sessions, all marked Alpa (0 points) -> 5 unexcused absences, over the 4-absence threshold.
        for ($i = 1; $i <= 5; $i++) {
            $presensi = Presensi::create([
                'JadwalID' => $this->jadwal->JadwalID, 'Pertemuan' => $i, 'DosenID' => $this->dosen->Login,
                'Tanggal' => now()->subDays(10 - $i), 'JamMulai' => '08:00', 'JamSelesai' => '10:00',
                'Tipe' => 'KULIAH', 'NA' => 'N',
            ]);
            PresensiMhsw::create([
                'JadwalID' => $this->jadwal->JadwalID, 'KRSID' => $krs->KRSID, 'PresensiID' => $presensi->PresensiID,
                'MhswID' => 'TSTGATEM1', 'JenisPresensiID' => 'A', 'Nilai' => 0, 'NA' => 'N',
            ]);
        }
        $krs->_Presensi = 0;
        $krs->Presensi = 0;
        $krs->save();

        $response = $this->actingAs($this->dosen, 'dosen')
            ->put("/dosen/kelas/{$this->jadwal->JadwalID}/nilai", [
                'scores' => [$krs->KRSID => ['Tugas1' => 90, 'UTS' => 90, 'UAS' => 90]],
            ]);

        $response->assertRedirect();
        $krs->refresh();
        // The grade-lock means the submitted score (90) was never written —
        // UTS stays at whatever it started as (the column's own default),
        // not the value the dosen tried to submit.
        $this->assertNotEquals(90, (float) $krs->UTS);
    }
}
