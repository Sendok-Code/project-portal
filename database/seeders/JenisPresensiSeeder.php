<?php

namespace Database\Seeders;

use App\Models\JenisPresensi;
use Illuminate\Database\Seeder;

/**
 * Legacy's own data dump has no seed rows for `jenispresensi` (0 INSERTs in
 * the whole SQL dump) — these 4 statuses and point values are this port's
 * own sensible default, not a copy of real legacy data. Hadir/Sakit/Izin earn
 * full attendance credit (excused absences don't count against a student);
 * Alpa earns none.
 */
class JenisPresensiSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['JenisPresensiID' => 'H', 'Nama' => 'Hadir', 'Nilai' => 1, 'Def' => 'Y'],
            ['JenisPresensiID' => 'S', 'Nama' => 'Sakit', 'Nilai' => 1, 'Def' => 'N'],
            ['JenisPresensiID' => 'I', 'Nama' => 'Izin', 'Nilai' => 1, 'Def' => 'N'],
            ['JenisPresensiID' => 'A', 'Nama' => 'Alpa', 'Nilai' => 0, 'Def' => 'N'],
        ];

        foreach ($rows as $row) {
            JenisPresensi::updateOrCreate(['JenisPresensiID' => $row['JenisPresensiID']], $row + ['NA' => 'N']);
        }
    }
}
