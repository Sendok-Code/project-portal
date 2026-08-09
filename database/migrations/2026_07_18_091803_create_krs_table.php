<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
            $table->bigInteger('KRSID');
            $table->string('KodeID', 20)->default('UBH');
            $table->bigInteger('KHSID')->default(0);
            $table->string('MhswID', 20)->default('');
            $table->string('TahunID', 10)->default('');
            $table->bigInteger('JadwalID')->default(0);
            $table->integer('JadwalResponsiID')->default(0);
            $table->bigInteger('MKID')->default(0);
            $table->string('MKKode', 20)->nullable();
            $table->string('Nama', 150)->nullable();
            $table->integer('SKS')->default(0);
            $table->string('DosenID', 50);
            $table->enum('EvaluasiDosen', ['Y', 'N'])->default('N');
            $table->enum('HargaStandar', ['Y', 'N'])->default('Y');
            $table->bigInteger('Harga')->default(0);
            $table->bigInteger('Bayar')->default(0);
            $table->integer('Tugas1')->default(0);
            $table->integer('Tugas2')->default(0);
            $table->integer('Tugas3')->default(0);
            $table->integer('Tugas4')->default(0);
            $table->integer('Tugas5')->default(0);
            $table->integer('Presensi')->default(0);
            $table->integer('_Presensi')->default(0);
            $table->integer('UTS')->default(0);
            $table->integer('UAS')->default(0);
            $table->bigInteger('JadwalUTSID');
            $table->bigInteger('JadwalUASID');
            $table->decimal('Responsi', 4, 2)->default(0);
            $table->decimal('NilaiAkhir', 4, 1)->default(0);
            $table->string('GradeNilai', 10)->default('-');
            $table->decimal('BobotNilai', 4, 2)->default(0);
            $table->string('StatusKRSID', 10)->default('A');
            $table->char('Tinggi', 1)->default('');
            $table->enum('Final', ['Y', 'N'])->default('N');
            $table->enum('Setara', ['Y', 'N'])->default('N');
            $table->string('SetaraKode', 50)->default('');
            $table->string('SetaraGrade', 4)->default('');
            $table->string('SetaraNama', 50)->default('');
            $table->enum('Dispensasi', ['Y', 'N'])->default('N');
            $table->string('DispensasiOleh', 50)->nullable();
            $table->date('TanggalDispensasi')->nullable();
            $table->text('CatatanDispensasi')->nullable();
            $table->text('Catatan')->nullable();
            $table->text('CatatanError')->nullable();
            $table->enum('SedangRemedial', ['Y', 'N'])->default('N');
            $table->string('RuangID', 30);
            $table->integer('UrutanUTS')->default(0);
            $table->integer('UrutanUAS')->default(0);
            $table->enum('Sah', ['Y', 'N'])->default('N');
            $table->string('LoginBuat', 20)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 20)->nullable();
            $table->dateTime('TanggalEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->integer('Term')->nullable()->comment('Import dari table tempuh_mt, field TERM');
            $table->enum('FeederUploaded', ['Y', 'N'])->default('N');
            $table->enum('NilaiUploaded', ['Y', 'N'])->default('N');

            $table->primary('KRSID');
            $table->index('KHSID');
            $table->index('MhswID');
            $table->index('TahunID');
            $table->index('JadwalID');
            $table->index('MKID');
            $table->index('MKKode');
            $table->index('NA');
            $table->index('Final');
            $table->index('KodeID');
            $table->index('Nama');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
