<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun', function (Blueprint $table) {
            $table->integer('ID');
            $table->string('TahunID', 10)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('ProdiID', 20)->default('');
            $table->string('ProgramID', 20)->default('');
            $table->string('Nama', 50)->default('');
            $table->date('TglKRSMulai')->nullable();
            $table->date('TglKRSSelesai')->nullable();
            $table->date('TglKRSOnlineMulai')->nullable();
            $table->date('TglKRSOnlineSelesai')->nullable();
            $table->date('TglUbahKRSMulai')->nullable();
            $table->date('TglUbahKRSSelesai')->nullable();
            $table->date('TglCetakKSS1')->nullable();
            $table->date('TglCetakKSS2')->nullable();
            $table->date('TglCuti')->nullable();
            $table->date('TglMundur')->nullable();
            $table->date('TglBayarMulai')->nullable();
            $table->date('TglBayarSelesai')->nullable();
            $table->date('TglAutodebetSelesai')->nullable();
            $table->date('TglAutodebetSelesai2')->nullable();
            $table->date('TglKembaliUangKuliah')->nullable();
            $table->dateTime('TglKuliahMulai')->nullable();
            $table->dateTime('TglKuliahSelesai')->nullable();
            $table->dateTime('TglUTSMulai')->nullable();
            $table->dateTime('TglUTSSelesai')->nullable();
            $table->dateTime('TglUASMulai')->nullable();
            $table->dateTime('TglUASSelesai')->nullable();
            $table->dateTime('TglNilai')->nullable();
            $table->dateTime('TglAkhirKSS')->nullable();
            $table->string('HanyaAngkatan', 10)->nullable();
            $table->integer('ProsesBuka')->default(0);
            $table->integer('ProsesIPK');
            $table->integer('ProsesTutup')->default(0);
            $table->enum('SP', ['N', 'Y'])->default('N');
            $table->dateTime('TglBuat')->nullable();
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TglEdit')->nullable();
            $table->string('LoginEdit', 20)->nullable();
            $table->text('Catatan')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('ID');
            $table->index('TahunID');
            $table->index('ProdiID');
            $table->index('ProgramID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahun');
    }
};
