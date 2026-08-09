<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->string('Login', 20)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('NIDN', 50)->nullable();
            $table->string('NIK', 20);
            $table->string('NIP', 27);
            $table->string('NUPN', 20);
            $table->string('NIRA', 20);
            $table->text('Fingerprint');
            $table->string('HomebaseInduk', 15);
            $table->string('NIPPNS', 30);
            $table->string('Nama', 50)->default('');
            $table->string('TempatLahir', 50)->default('');
            $table->date('TanggalLahir')->nullable();
            $table->string('Foto', 255);
            $table->unsignedInteger('LevelID')->default(100);
            $table->string('KTP', 50)->default('');
            $table->string('Telephone', 50)->nullable();
            $table->string('Password', 32)->nullable();
            $table->string('Handphone', 50)->nullable();
            $table->string('Email', 100)->nullable();
            $table->text('Alamat')->nullable();
            $table->string('Kota', 50)->nullable();
            $table->string('KodePos', 50)->default('');
            $table->string('Propinsi', 50)->nullable();
            $table->string('Negara', 50)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('Homebase', 50)->default('');
            $table->string('ProdiID', 255)->nullable();
            $table->string('Gelar1', 20);
            $table->string('Gelar', 100)->nullable();
            $table->string('JenjangID', 5)->nullable();
            $table->string('Keilmuan', 255)->nullable();
            $table->string('LulusanPT', 255)->nullable();
            $table->char('AgamaID', 3)->nullable();
            $table->char('KelaminID', 3)->nullable();
            $table->string('GolonganID', 30)->nullable();
            $table->string('KategoriID', 10)->default('');
            $table->string('IkatanID', 10)->default('');
            $table->string('JabatanID', 10)->nullable();
            $table->string('JabatanDiktiID', 5)->nullable();
            $table->string('InstitusiInduk', 10)->nullable();
            $table->string('StatusDosenID', 5)->nullable();
            $table->string('StatusKerjaID', 5)->nullable();
            $table->string('SemesterBekerja', 10);
            $table->string('SemesterBerhenti', 10);
            $table->dateTime('TglBekerja')->nullable();
            $table->string('NamaBank', 50)->nullable();
            $table->string('NamaAkun', 50)->nullable();
            $table->string('NomerAkun', 50)->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->dateTime('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->dateTime('TanggalEdit')->nullable();
            $table->enum('email_confirmed', ['Y', 'N'])->default('N');
            $table->string('email_vrf_code', 200);

            $table->primary('Login');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};
