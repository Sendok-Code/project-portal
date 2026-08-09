<?php

namespace Tests\Feature\Auth;

use App\Models\Dosen;
use App\Models\Karyawan;
use App\Models\Mhsw;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Rate limiter state lives in the cache store, not the DB — it
        // survives DatabaseTransactions rollback, so each test starts with
        // a clean throttle counter explicitly.
        Cache::flush();
    }

    private function makeMhsw(): Mhsw
    {
        $mhsw = new Mhsw(['Nama' => 'Test Login Mhsw', 'TanggalMasuk' => now()]);
        $mhsw->MhswID = 'TSTLGN01';
        $mhsw->Login = 'TSTLGN01';
        $mhsw->Password = 'rahasia123';
        $mhsw->StatusMhswID = 'A';
        $mhsw->save();

        return $mhsw;
    }

    private function makeDosen(): Dosen
    {
        $dosen = new Dosen(['Nama' => 'Test Login Dosen']);
        $dosen->Login = 'TSTLGND1';
        $dosen->Password = 'rahasia123';
        $dosen->save();

        return $dosen;
    }

    private function makeKaryawan(): Karyawan
    {
        $karyawan = new Karyawan(['Nama' => 'Test Login Staff', 'LevelID' => 1]);
        $karyawan->Login = 'TSTLGNK1';
        $karyawan->Password = 'rahasia123';
        $karyawan->save();

        return $karyawan;
    }

    public function test_mhsw_can_log_in_and_reaches_dashboard(): void
    {
        $this->makeMhsw();

        $response = $this->post('/login', ['Login' => 'TSTLGN01', 'password' => 'rahasia123']);

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs(Mhsw::find('TSTLGN01'), 'mhsw');
    }

    public function test_dosen_can_log_in_and_reaches_dashboard(): void
    {
        $this->makeDosen();

        $response = $this->post('/login', ['Login' => 'TSTLGND1', 'password' => 'rahasia123']);

        $response->assertRedirect(route('dosen.dashboard'));
        $this->assertAuthenticatedAs(Dosen::find('TSTLGND1'), 'dosen');
    }

    public function test_karyawan_can_log_in_and_reaches_dashboard(): void
    {
        $this->makeKaryawan();

        $response = $this->post('/login', ['Login' => 'TSTLGNK1', 'password' => 'rahasia123']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs(Karyawan::find('TSTLGNK1'), 'karyawan');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->makeMhsw();

        $response = $this->from('/login')->post('/login', ['Login' => 'TSTLGN01', 'password' => 'salah']);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('Login');
        $this->assertGuest('mhsw');
    }

    public function test_login_priority_is_karyawan_then_dosen_then_mhsw_for_same_login_id(): void
    {
        // Mirrors legacy loginprc.php's check order: if the same Login ID
        // exists on more than one guard, the karyawan (staff) record wins.
        $karyawan = new Karyawan(['Nama' => 'Same ID Staff', 'LevelID' => 1]);
        $karyawan->Login = 'TSTSAMEID';
        $karyawan->Password = 'rahasia123';
        $karyawan->save();

        $dosen = new Dosen(['Nama' => 'Same ID Dosen']);
        $dosen->Login = 'TSTSAMEID';
        $dosen->Password = 'rahasia123';
        $dosen->save();

        $response = $this->post('/login', ['Login' => 'TSTSAMEID', 'password' => 'rahasia123']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($karyawan->fresh(), 'karyawan');
        $this->assertGuest('dosen');
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $this->makeMhsw();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['Login' => 'TSTLGN01', 'password' => 'salah']);
        }

        $response = $this->post('/login', ['Login' => 'TSTLGN01', 'password' => 'salah']);

        $response->assertStatus(429);
    }
}
