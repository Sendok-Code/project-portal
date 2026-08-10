<?php

namespace Database\Seeders;

use App\Models\Mhsw;
use App\Models\Dosen;
use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Mahasiswa
        Mhsw::create([
            'MhswID' => '202401001',
            'Login' => 'mhsw_test',
            'Password' => md5('123456'),
            'Nama' => 'Budi Santoso (Test)',
            'TanggalLahir' => '2003-01-15',
            'Kelamin' => 'L',
            'TempatLahir' => 'Jakarta',
            'ProdiID' => 1,
            'TahunID' => 1,
            'TanggalMasuk' => now(),
            'Blokir' => 'N',
            'LevelID' => 1,
            'TanggalBuat' => now(),
            'LoginBuat' => 'system',
        ]);

        Mhsw::create([
            'MhswID' => '202401002',
            'Login' => 'siti_test',
            'Password' => md5('123456'),
            'Nama' => 'Siti Nurhaliza (Test)',
            'TanggalLahir' => '2003-05-20',
            'Kelamin' => 'P',
            'TempatLahir' => 'Bandung',
            'ProdiID' => 2,
            'TahunID' => 1,
            'TanggalMasuk' => now(),
            'Blokir' => 'N',
            'LevelID' => 1,
            'TanggalBuat' => now(),
            'LoginBuat' => 'system',
        ]);

        // Dosen (primary key is Login)
        DB::table('dosen')->insertOrIgnore([
            'Login' => 'dosen_test',
            'Password' => md5('123456'),
            'Nama' => 'Dr. Ahmad Wijaya (Test)',
            'Email' => 'ahmad@test.local',
            'ProdiID' => 1,
            'LevelID' => 2,
            'TanggalBuat' => now(),
            'TanggalEdit' => now(),
        ]);

        DB::table('dosen')->insertOrIgnore([
            'Login' => 'rina_test',
            'Password' => md5('123456'),
            'Nama' => 'Prof. Rina Hermawati (Test)',
            'Email' => 'rina@test.local',
            'ProdiID' => 2,
            'LevelID' => 2,
            'TanggalBuat' => now(),
            'TanggalEdit' => now(),
        ]);

        // Karyawan (Admin/Staff) (primary key is Login)
        DB::table('karyawan')->insertOrIgnore([
            'Login' => 'admin_test',
            'Password' => Hash::make('123456'),
            'Nama' => 'Admin Sistem (Test)',
            'Email' => 'admin@test.local',
            'LevelID' => 99,
            'NA' => 'N',
        ]);

        DB::table('karyawan')->insertOrIgnore([
            'Login' => 'karyawan_test',
            'Password' => Hash::make('123456'),
            'Nama' => 'Karyawan (Test)',
            'Email' => 'karyawan@test.local',
            'LevelID' => 50,
            'NA' => 'N',
        ]);
    }
}
