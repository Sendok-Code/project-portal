<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy `mhsw.Agama`/`AgamaAyah`/`AgamaIbu` are `char(2)`, but the `agama`
 * lookup table's own PK (`agama.Agama`) is `char(3)` (codes like 'ISL',
 * 'KRP', 'KTL') — any real selection truncates/fails to save. Discovered
 * via the new biodata self-service form (first thing to actually write a
 * real Agama code into these columns). Widening to match the referenced
 * table, same fix shape as `alter_karyawan_widen_password_column`.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE mhsw MODIFY Agama CHAR(3) NULL");
        DB::statement("ALTER TABLE mhsw MODIFY AgamaAyah CHAR(3) NULL");
        DB::statement("ALTER TABLE mhsw MODIFY AgamaIbu CHAR(3) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE mhsw MODIFY Agama CHAR(2) NULL");
        DB::statement("ALTER TABLE mhsw MODIFY AgamaAyah CHAR(2) NULL");
        DB::statement("ALTER TABLE mhsw MODIFY AgamaIbu CHAR(2) NULL");
    }
};
