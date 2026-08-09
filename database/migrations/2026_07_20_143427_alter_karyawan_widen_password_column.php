<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy `karyawan.Password` is `varchar(10)`, holding `LEFT(PASSWORD(x),10)`
 * — old MySQL PASSWORD() truncated to 10 chars. That function no longer
 * exists in MySQL 8, and 10 chars of hash is trivially brute-forceable
 * regardless, so it can't be carried forward for this new staff-auth
 * module. The table has zero rows (never migrated/seeded), so widening it
 * for bcrypt (via Laravel's Hash facade) is a safe, no-data-loss fix.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE karyawan MODIFY Password VARCHAR(255) NOT NULL DEFAULT \'\'');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE karyawan MODIFY Password VARCHAR(10) NOT NULL DEFAULT \'\'');
    }
};
