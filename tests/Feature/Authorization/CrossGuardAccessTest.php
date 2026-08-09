<?php

namespace Tests\Feature\Authorization;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Mhsw;
use App\Models\Prodi;
use Tests\TestCase;

class CrossGuardAccessTest extends TestCase
{
    public function test_a_dosen_cannot_open_another_dosens_class(): void
    {
        Prodi::firstOrCreate(['ProdiID' => 'TSTAUTHP'], ['KodeID' => 'UBH', 'Nama' => 'Prodi Authz Test', 'JenjangID' => 'S1']);

        $owner = new Dosen(['Nama' => 'Dosen Pemilik Kelas']);
        $owner->Login = 'TSTAUTHD1';
        $owner->Password = 'rahasia123';
        $owner->save();

        $intruder = new Dosen(['Nama' => 'Dosen Lain']);
        $intruder->Login = 'TSTAUTHD2';
        $intruder->Password = 'rahasia123';
        $intruder->save();

        $jadwal = new Jadwal([
            'TahunID' => '20231', 'ProdiID' => 'TSTAUTHP', 'ProgramID' => 'R', 'NamaKelas' => 'A',
            'MKID' => 0, 'MKKode' => 'AUTH101', 'Nama' => 'MK Authz Test', 'DosenID' => $owner->Login,
            'Kapasitas' => 40, 'NA' => 'N',
        ]);
        $jadwal->JadwalID = Jadwal::nextId();
        $jadwal->save();

        $response = $this->actingAs($intruder, 'dosen')->get("/dosen/kelas/{$jadwal->JadwalID}/nilai");

        $response->assertStatus(403);
    }

    public function test_a_mahasiswa_cannot_reach_staff_only_routes(): void
    {
        $mhsw = new Mhsw(['Nama' => 'Mhsw Authz Test', 'TanggalMasuk' => now()]);
        $mhsw->MhswID = 'TSTAUTHM1';
        $mhsw->Login = 'TSTAUTHM1';
        $mhsw->Password = 'rahasia123';
        $mhsw->StatusMhswID = 'A';
        $mhsw->save();

        $response = $this->actingAs($mhsw, 'mhsw')->get('/mahasiswa');

        $response->assertRedirect('/login');
        $this->assertGuest('karyawan');
    }

    public function test_a_non_superuser_staff_cannot_manage_staff_accounts(): void
    {
        $staff = new \App\Models\Karyawan(['Nama' => 'Staff Biasa', 'LevelID' => 99]);
        $staff->Login = 'TSTAUTHK1';
        $staff->Password = 'rahasia123';
        $staff->save();

        $response = $this->actingAs($staff, 'karyawan')->get('/karyawan');

        $response->assertStatus(403);
    }
}
