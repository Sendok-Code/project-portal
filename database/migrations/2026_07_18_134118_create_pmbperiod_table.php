<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pmbperiod', function (Blueprint $table) {
            $table->string('PMBPeriodID', 50)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('Nama', 100)->default('');
            $table->smallInteger('Tahun')->nullable();
            $table->smallInteger('Urutan')->nullable();
            $table->string('FormatNoAplikan', 20)->nullable();
            $table->integer('DigitNoAplikan')->default(3);
            $table->string('FormatNoPMB', 20);
            $table->integer('DigitNoPMB')->default(3);
            $table->date('TglMulai')->nullable();
            $table->date('TglSelesai')->nullable();
            $table->date('UjianMulai')->nullable();
            $table->date('UjianSelesai')->nullable();
            $table->date('WawancaraMulai')->nullable();
            $table->date('WawancaraSelesai')->nullable();
            $table->date('BayarMulai')->nullable();
            $table->date('BayarSelesai')->nullable();
            $table->date('BahanPKKMBMulai')->nullable();
            $table->date('BahanPKKMBSelesai')->nullable();
            $table->date('PKKMBMulai')->nullable();
            $table->date('PKKMBSelesai')->nullable();
            $table->date('TglMulaiKuliah')->nullable();
            $table->string('TelitiBayarProdi', 255)->nullable();
            $table->integer('BiayaTesKesehatan')->default(0);
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('LoginBuat', 50)->nullable();
            $table->dateTime('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->dateTime('TanggalEdit')->nullable();

            $table->primary('PMBPeriodID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pmbperiod');
    }
};
