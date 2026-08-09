<?php

namespace Tests;

use App\Models\Jadwal;
use App\Models\Karyawan;
use App\Models\MkPaket;
use App\Models\Presensi;
use App\Models\WisudaPrasyarat;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Uses DatabaseTransactions (not RefreshDatabase) because most tables in
 * this app were imported directly into the dev MySQL database from the
 * legacy schema dump and have no Laravel migration to run — see
 * phpunit.xml for the full rationale. Most writes roll back automatically
 * at the end of the test.
 *
 * Exception: `karyawan`, `mkpaket`, `wisudaprasyarat`, and `presensi` use
 * the MyISAM storage engine (a legacy-era default) rather than InnoDB —
 * MyISAM has no transaction support at all, so DatabaseTransactions cannot
 * roll back writes to them. Left unchecked this both leaks `TST`-prefixed
 * rows into the dev database permanently AND corrupts later tests, since a
 * leaked row can end up pointing at a manually-generated ID
 * (`Model::nextId()`) that a *later* test's InnoDB row innocently reuses
 * after its own rollback. Cleaning these four tables at the START of every
 * test (not just at the end) means a test is never affected by whatever a
 * previous one left behind, even if that previous test errored before its
 * own cleanup ran.
 */
abstract class TestCase extends BaseTestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cleanUpNonTransactionalTestData();
    }

    protected function tearDown(): void
    {
        $this->cleanUpNonTransactionalTestData();
        parent::tearDown();
    }

    private function cleanUpNonTransactionalTestData(): void
    {
        Karyawan::where('Login', 'like', 'TST%')->delete();
        MkPaket::where('ProdiID', 'like', 'TST%')->delete();
        WisudaPrasyarat::where('PrasyaratID', 'like', 'TST%')->delete();
        Presensi::whereHas('jadwal', fn ($q) => $q->where('ProdiID', 'like', 'TST%'))
            ->orWhereDoesntHave('jadwal')
            ->delete();
    }
}
