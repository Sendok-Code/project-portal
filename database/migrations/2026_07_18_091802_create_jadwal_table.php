<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->bigInteger('JadwalID');
            $table->bigInteger('JadwalPar')->default(0);
            $table->integer('JadwalRefID')->default(0);
            $table->bigInteger('JadwalSer')->default(0);
            $table->string('KodeID', 20)->default('UBH');
            $table->enum('EksekusiB', ['Y', 'N'])->default('N');
            $table->string('TahunID', 10)->default('');
            $table->string('ProdiID', 255)->default('');
            $table->string('ProgramID', 255)->default('');
            $table->string('NamaKelas', 50)->nullable();
            $table->integer('MKID')->default(0);
            $table->string('JenisJadwalID', 10)->default('K');
            $table->enum('AdaResponsi', ['Y', 'N'])->default('N');
            $table->string('MKKode', 20)->nullable();
            $table->string('Nama', 50)->nullable();
            $table->smallInteger('HariID')->default(1);
            $table->time('JamMulai')->default('08:00:00');
            $table->time('JamSelesai')->default('09:59:00');
            $table->date('TglMulai')->nullable();
            $table->date('TglSelesai')->nullable();
            $table->integer('SKSAsli')->default(0);
            $table->integer('SKS')->default(0);
            $table->integer('SKSHonor')->default(0);
            $table->string('DosenID', 20)->nullable();
            $table->integer('RencanaKehadiran')->default(0);
            $table->integer('Kehadiran')->default(0);
            $table->integer('KehadiranMin')->default(0);
            $table->integer('MaxAbsen')->default(0);
            $table->integer('JumlahMhsw')->default(0);
            $table->unsignedInteger('JumlahMhswKRS')->default(0);
            $table->integer('JumlahMhswUTS')->default(0);
            $table->integer('JumlahMhswUAS')->default(0);
            $table->integer('Kapasitas')->default(0);
            $table->string('RuangID', 255)->nullable();
            $table->integer('JumlahKelasSerial')->default(0);
            $table->integer('JumlahPraKRS')->default(0);
            $table->decimal('TugasMandiri', 5, 2)->default(0);
            $table->decimal('Tugas1', 5, 2)->default(0);
            $table->decimal('Tugas2', 5, 2)->default(0);
            $table->decimal('Tugas3', 5, 2)->default(0);
            $table->decimal('Tugas4', 5, 2)->default(0);
            $table->decimal('Tugas5', 5, 2)->default(0);
            $table->decimal('Presensi', 5, 2)->default(0);
            $table->decimal('AktivitasPartisipatif', 5, 2);
            $table->decimal('HasilProyek', 5, 2);
            $table->decimal('UTS', 5, 2)->default(0);
            $table->decimal('UAS', 5, 2)->default(0);
            $table->enum('Final', ['Y', 'N'])->default('N');
            $table->decimal('Responsi', 5, 2)->default(0);
            $table->date('KuliahTanggal')->nullable();
            $table->date('UTSTanggal')->nullable();
            $table->time('UTSJamMulai')->default('00:00:00');
            $table->time('UTSJamSelesai')->default('00:00:00');
            $table->string('UTSRuangID', 255)->default('');
            $table->date('UASTanggal')->nullable();
            $table->time('UASJamMulai')->default('00:00:00');
            $table->time('UASJamSelesai')->default('00:00:00');
            $table->string('UASRuangID', 255)->default('');
            $table->integer('JadwalUTSID')->default(0);
            $table->integer('JadwalUASID')->default(0);
            $table->string('Penilaian', 10)->default('web');
            $table->enum('Gagal', ['Y', 'N'])->default('N')->comment('Jika dosen tidak memberikan nilai sampai dengan tanggal akhir penilaian');
            $table->text('CatatanGagal')->nullable()->comment('Catatan gagal');
            $table->char('NilaiGagal', 2)->default('');
            $table->string('NoSurat', 50);
            $table->enum('BiayaKhusus', ['Y', 'N'])->default('N');
            $table->bigInteger('Biaya')->default(0);
            $table->string('NamaBiaya', 100)->nullable();
            $table->date('TglSurat');
            $table->dateTime('TglBuat')->nullable();
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TglEdit')->nullable();
            $table->string('LoginEdit', 20)->nullable();
            $table->enum('Offline', ['Y', 'N'])->default('N');
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->boolean('Diproses');
            $table->text('MeetingLink');
            $table->string('HP', 20);
            $table->string('id_kelas_kuliah', 200);
            $table->string('id_matkul', 200);
            $table->text('id_aktivitas_mengajar');
            $table->text('error_akt_dosen');

            $table->primary('JadwalID');
            $table->index('MKID');
            $table->index('MKKode');
            $table->index('ProdiID', 'jadwal_prodiid_index');
            $table->index('DosenID');
            $table->index('TahunID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
