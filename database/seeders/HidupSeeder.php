<?php

namespace Database\Seeders;

use App\Models\Hidup;
use Illuminate\Database\Seeder;

/**
 * Legacy's own data dump has no seed rows for `hidup` — this port's own
 * default status options, not a copy of real legacy data.
 */
class HidupSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Hidup' => 'H', 'Nama' => 'Masih Hidup'],
            ['Hidup' => 'M', 'Nama' => 'Sudah Meninggal'],
        ];

        foreach ($rows as $row) {
            Hidup::updateOrCreate(['Hidup' => $row['Hidup']], $row + ['NA' => 'N']);
        }
    }
}
