<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fakultas', function (Blueprint $table) {
            $table->string('FakultasID', 20)->default('');
            $table->string('Nama', 100)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('Pejabat', 200)->default('');
            $table->string('Jabatan', 200)->default('');
            $table->string('PejabatKeskul', 100);
            $table->string('JabatanKeskul', 100);
            $table->string('PejabatSKPembimbing', 60);
            $table->string('JabatanSKPembimbing', 20);
            $table->string('PejabatSuratAktif', 60);
            $table->string('JabatanSuratAktif', 20);
            $table->string('NomorInduk', 50);
            $table->string('NamaInduk', 15);
            $table->string('Wakil', 50);
            $table->string('Alamat', 200);
            $table->string('Kota', 50);
            $table->string('Propinsi', 100);
            $table->string('Telepon', 50);
            $table->string('Fax', 50);
            $table->text('Email');
            $table->string('Website', 100);
            $table->string('Singkatan', 11);
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->text('Keterangan')->nullable();
            $table->bigInteger('StartNoFakultas')->default(0);
            $table->bigInteger('NoFakultas')->default(0);
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('NamaLengkap', 200);
            $table->string('NamaLengkap_en', 200);
            $table->string('NIDN', 20);
            $table->text('FileProfil');
            $table->text('Video1');
            $table->text('Video2');
            $table->text('link')->nullable();

            $table->primary('FakultasID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fakultas');
    }
};
