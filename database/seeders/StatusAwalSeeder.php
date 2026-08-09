<?php

namespace Database\Seeders;

use App\Models\StatusAwal;
use Illuminate\Database\Seeder;

/**
 * Legacy's own data dump had no seed rows for this table (same situation as
 * JenisPresensi/PendidikanOrtu/Hidup earlier). Only the codes this port's
 * Mahasiswa Pindahan feature actually assigns/reads are seeded here — 'A'
 * (ordinary new-student intake) plus 'D'/'P' (the two transfer statuses
 * legacy's `mhswdropin.php`/`konversipindahan.php` reference). Staff can add
 * more via the standard master-data pattern once a real StatusAwal admin
 * screen exists.
 */
class StatusAwalSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['StatusAwalID' => 'A', 'Nama' => 'Mahasiswa Baru', 'BeliFormulir' => 'Y', 'JalurKhusus' => 'N', 'TanpaTest' => 'N'],
            ['StatusAwalID' => 'D', 'Nama' => 'Pindahan Antar Program Studi (Drop In)', 'BeliFormulir' => 'N', 'JalurKhusus' => 'Y', 'TanpaTest' => 'Y'],
            ['StatusAwalID' => 'P', 'Nama' => 'Pindahan dari Perguruan Tinggi Lain', 'BeliFormulir' => 'N', 'JalurKhusus' => 'Y', 'TanpaTest' => 'Y'],
        ];

        foreach ($rows as $row) {
            StatusAwal::updateOrCreate(['StatusAwalID' => $row['StatusAwalID']], $row + ['NA' => 'N']);
        }
    }
}
