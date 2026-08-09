<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prodi', function (Blueprint $table) {
            $table->string('ProdiID', 20)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('FakultasID', 20)->default('');
            $table->string('KodeLama', 3);
            $table->integer('Urutan');
            $table->string('Nama', 120)->default('');
            $table->string('Nama_en', 200)->nullable();
            $table->string('JenjangID', 10)->default('');
            $table->string('Gelar', 50)->default('');
            $table->string('GelarLengkap', 200);
            $table->string('ProdiDiktiID', 20)->default('');
            $table->string('Jurusan', 100);
            $table->string('NamaSesi', 50)->default('Semester');
            $table->string('Akreditasi', 25)->nullable();
            $table->string('FrekuensiPemuktahiran', 10)->nullable();
            $table->string('PelaksanaanPemuktahiran', 10)->nullable();
            $table->string('NoSKDikti', 50)->nullable();
            $table->date('TglSKDikti')->nullable();
            $table->date('TglAkhirSKDikti')->nullable();
            $table->text('NoSKBAN')->nullable();
            $table->date('TglSKBAN')->nullable();
            $table->date('TglAkhirSKBAN')->nullable();
            $table->date('TanggalPendirian');
            $table->string('SemesterAwalID', 10);
            $table->string('Telepon', 20)->nullable();
            $table->string('Email', 255);
            $table->integer('PajakHonorDosen')->default(10);
            $table->string('Pejabat', 50)->default('');
            $table->string('Jabatan', 50)->default('');
            $table->string('NIDN', 20);
            $table->string('NIP', 30);
            $table->string('Wakil', 100);
            $table->string('FormatNIM', 100)->nullable();
            $table->string('FormatNIMBeasiswa', 100);
            $table->enum('GunakanNIMSementara', ['Y', 'N'])->default('N');
            $table->string('FormatNIMSementara', 100)->nullable();
            $table->string('DapatPindahProdi', 255)->nullable();
            $table->integer('DefSKS')->default(0);
            $table->integer('DefSKSPraktek');
            $table->integer('TotalSKS')->default(0);
            $table->integer('DefKehadiran')->default(16);
            $table->integer('BatasStudi')->default(0);
            $table->integer('JumlahSesi')->default(0);
            $table->enum('CekPrasyarat', ['Y', 'N'])->default('Y');
            $table->integer('PersenPMB')->default(0);
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->text('Keterangan')->nullable();
            $table->bigInteger('StartNoProdi')->default(0);
            $table->bigInteger('NoProdi')->default(0);
            $table->integer('Denda1')->default(0);
            $table->integer('Denda2')->default(0);
            $table->enum('PilihanKompre', ['Y', 'N'])->default('N');
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('id_prodi', 200);
            $table->enum('RPL', ['Ada', 'Tidak ada'])->default('Ada');
            $table->enum('KelasKaryawan', ['Ada', 'Tidak ada'])->default('Tidak ada');
            $table->text('ProspekLulusan');
            $table->text('FileAkreditasi');
            $table->text('FileAkreditasi2');
            $table->text('Video1');
            $table->text('Video2');
            $table->string('StringAkreditasi1', 100);
            $table->string('StringAkreditasi2', 100);
            $table->text('WAGRPL');
            $table->text('Form01');
            $table->text('Form03');
            $table->text('WebDeskripsi')->nullable();
            $table->text('WebKarir')->nullable();
            $table->text('WebSyarat')->nullable();
            $table->text('WebBiaya')->nullable();
            $table->text('WebT4Kuliah')->nullable();
            $table->text('WebInfoLain')->nullable();
            $table->text('Target')->nullable();

            $table->primary('ProdiID');
            $table->index('JenjangID');
            $table->index('FakultasID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prodi');
    }
};
