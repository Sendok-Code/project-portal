<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bipotmhsw', function (Blueprint $table) {
            $table->bigInteger('BIPOTMhswID');
            $table->bigInteger('BIPOTMhswRef')->default(0);
            $table->string('KodeID', 20)->default('UBH');
            $table->string('COAID', 20)->nullable();
            $table->smallInteger('PMBMhswID')->default(1);
            $table->string('PMBID', 20)->nullable();
            $table->string('MhswID', 20)->default('');
            $table->string('Prodi', 50);
            $table->string('Fakultas', 50);
            $table->string('NamaMhs', 200);
            $table->integer('Sesi');
            $table->string('TahunID', 10)->default('');
            $table->bigInteger('BIPOT2ID')->default(0);
            $table->bigInteger('BIPOTNamaID')->default(0);
            $table->string('TambahanNama', 255);
            $table->string('Nama', 50)->nullable();
            $table->integer('TrxID')->default(1);
            $table->integer('Jumlah')->default(1);
            $table->bigInteger('Besar')->default(0);
            $table->bigInteger('Dibayar')->default(0);
            $table->enum('Dispensasi', ['Y', 'N'])->default('N');
            $table->string('NomerDispensasi', 100)->nullable();
            $table->string('Catatan', 255)->nullable();
            $table->enum('Draft', ['Y', 'N'])->default('Y');
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TanggalBuat')->nullable();
            $table->string('LoginEdit', 255)->nullable();
            $table->dateTime('TanggalEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('FieldLama', 50)->default('');
            $table->integer('flag');
            $table->string('BayarMhswID', 30);
            $table->string('Password', 64);
            $table->string('id_soal', 30);
            $table->string('Email', 200);

            $table->primary('BIPOTMhswID');
            $table->index('MhswID');
            $table->index('BIPOTNamaID');
            $table->index('PMBID');
            $table->index('BIPOT2ID');
            $table->index('BayarMhswID');
            $table->index('TahunID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bipotmhsw');
    }
};
