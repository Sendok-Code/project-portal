<?php

namespace Database\Seeders;

use App\Models\PendidikanOrtu;
use Illuminate\Database\Seeder;

/**
 * Legacy's own data dump has no seed rows for `pendidikanortu` — this port's
 * own sensible default education-level options, not a copy of real legacy
 * data.
 */
class PendidikanOrtuSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Pendidikan' => 'SD', 'Nama' => 'SD/Sederajat'],
            ['Pendidikan' => 'SMP', 'Nama' => 'SMP/Sederajat'],
            ['Pendidikan' => 'SMA', 'Nama' => 'SMA/Sederajat'],
            ['Pendidikan' => 'D3', 'Nama' => 'Diploma (D1-D3)'],
            ['Pendidikan' => 'S1', 'Nama' => 'Sarjana (S1)'],
            ['Pendidikan' => 'S2', 'Nama' => 'Magister (S2)'],
            ['Pendidikan' => 'S3', 'Nama' => 'Doktor (S3)'],
            ['Pendidikan' => 'LAI', 'Nama' => 'Lainnya'],
        ];

        foreach ($rows as $row) {
            PendidikanOrtu::updateOrCreate(['Pendidikan' => $row['Pendidikan']], $row + ['NA' => 'N']);
        }
    }
}
