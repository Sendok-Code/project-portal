<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mk', function (Blueprint $table) {
            $table->bigInteger('MKID');
            $table->integer('KurikulumID')->default(0);
            $table->string('TempTahunID', 10);
            $table->string('NoUrut', 10)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('ProdiID', 20)->default('');
            $table->boolean('MKU');
            $table->boolean('MBKM');
            $table->string('ProdiPengampuID', 20)->nullable();
            $table->string('KonsentrasiID', 50)->default('0');
            $table->string('MKKode', 20)->default('');
            $table->string('Nama', 100)->default('');
            $table->string('Nama_en', 100)->default('');
            $table->string('Singkatan', 100)->default('');
            $table->enum('Wajib', ['Y', 'N'])->default('N');
            $table->enum('Responsi', ['Y', 'N'])->default('N');
            $table->string('JenisMKID', 10)->default('0');
            $table->string('_JenisMKID', 100);
            $table->string('JenisPilihanID', 10)->default('0');
            $table->string('JenisKurikulumID', 10)->default('0');
            $table->string('JenisNilai', 10);
            $table->integer('Sesi')->default(1);
            $table->text('Deskripsi')->nullable();
            $table->enum('AdaResponsi', ['Y', 'N', 'P', 'S'])->default('N');
            $table->enum('AdaTutorial', ['Y', 'N'])->default('N');
            $table->integer('SKS')->default(0);
            $table->integer('SKSTatapMuka')->default(0);
            $table->integer('SKSPraktikum')->default(0);
            $table->integer('SKSPraktekLap')->default(0);
            $table->integer('SKSMin')->default(0);
            $table->double('IPKMin', 4, 2)->default(0);
            $table->string('Silabus', 10)->nullable();
            $table->string('SatuanAcara', 10)->nullable();
            $table->string('BahanAjar', 10)->nullable();
            $table->string('Diktat', 10);
            $table->string('Penanggungjawab', 20)->nullable();
            $table->string('Prasyarat', 255)->nullable();
            $table->enum('TugasAkhir', ['Y', 'N'])->default('N');
            $table->enum('PerSKS', ['Y', 'N'])->default('Y')->comment('HitungBiayaPerSKS');
            $table->enum('Komprehensif', ['Y', 'N'])->default('N');
            $table->enum('PraktekKerja', ['Y', 'N'])->default('N');
            $table->enum('KKN', ['Y', 'N'])->default('N');
            $table->string('MKSetara', 255)->nullable();
            $table->text('Keterangan')->nullable();
            $table->dateTime('TglBuat')->nullable();
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TglEdit')->nullable();
            $table->string('LoginEdit', 20)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('TempJenisPilihanID', 10);
            $table->string('TempJenisMKID', 10);
            $table->string('TempJenisKurikulumID', 10);

            $table->primary('MKID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mk');
    }
};
