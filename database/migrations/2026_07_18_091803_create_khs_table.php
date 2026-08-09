<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('khs', function (Blueprint $table) {
            $table->bigInteger('KHSID');
            $table->string('TahunID', 10)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('ProgramID', 10)->default('');
            $table->string('ProdiID', 15)->default('');
            $table->string('MhswID', 50)->default('');
            $table->string('StatusMhswID', 5)->default('P');
            $table->enum('Ignored', ['Y', 'N'])->default('N');
            $table->enum('KonfirmasiAktif', ['Y', 'N'])->default('N');
            $table->enum('KonfirmasiKRS', ['Y', 'N'])->default('N');
            $table->enum('SetujuPA', ['Y', 'N', ''])->default('N');
            $table->boolean('ValidasiKe');
            $table->text('Alasan');
            $table->integer('Sesi')->default(0);
            $table->integer('SKS')->default(0);
            $table->decimal('IP', 5, 2)->default(0);
            $table->integer('BIPOTID')->default(0);
            $table->bigInteger('SaldoAwal')->default(0);
            $table->integer('Biaya')->default(0);
            $table->integer('Potongan')->default(0);
            $table->integer('Bayar')->default(0);
            $table->integer('Tarik')->default(0);
            $table->bigInteger('JumlahLain')->default(0);
            $table->integer('TotalSKS')->default(0);
            $table->integer('JumlahMK')->default(0);
            $table->integer('MaxSKS')->default(0);
            $table->decimal('IPS', 5, 2)->default(0);
            $table->integer('CetakKRS')->default(0);
            $table->enum('Cetak', ['Y', 'N'])->default('N');
            $table->integer('KaliCetak')->default(0);
            $table->enum('Tutup', ['Y', 'N'])->default('N');
            $table->smallInteger('Autodebet')->default(0);
            $table->enum('Blok', ['Y', 'N'])->default('N');
            $table->text('KeteranganBlok');
            $table->string('NoSurat', 50)->nullable();
            $table->date('TglSurat')->nullable();
            $table->text('Keterangan')->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 255)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->decimal('IPMigrasi', 5, 2)->default(0);
            $table->decimal('IPSMigrasi', 5, 2)->default(0);
            $table->enum('Cicilan', ['Y', 'N'])->default('N');
            $table->string('BNI_VirtualAccount', 30);
            $table->string('BNI_Trx_ID', 40);
            $table->enum('FeederUploaded', ['Y', 'N'])->default('N');
            $table->boolean('MBKM');

            $table->primary('KHSID');
            $table->index('TahunID');
            $table->index('ProgramID');
            $table->index('ProdiID');
            $table->index('MhswID');
            $table->index('BIPOTID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khs');
    }
};
