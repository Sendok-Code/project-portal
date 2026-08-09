<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bipotnama', function (Blueprint $table) {
            $table->integer('BIPOTNamaID');
            $table->string('KodeID', 10)->default('UBH');
            $table->string('RekeningID', 50)->nullable();
            $table->integer('Urutan')->default(0);
            $table->string('Nama', 50)->default('');
            $table->string('Singkatan', 10)->nullable();
            $table->string('KodeVirtualAccount', 2);
            $table->integer('TrxID')->default(0);
            $table->integer('Baris')->default(0);
            $table->enum('Detil', ['Y', 'N'])->default('N');
            $table->bigInteger('DefJumlah')->default(0);
            $table->bigInteger('DefBesar')->default(0);
            $table->enum('Diskon', ['Y', 'N'])->default('N');
            $table->enum('KenaDenda', ['Y', 'N'])->default('N');
            $table->enum('DipotongBeasiswa', ['Y', 'N'])->default('N');
            $table->string('KodeTagihan', 4);
            $table->string('Catatan', 255)->nullable();
            $table->date('TglBuat')->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TglEdit')->nullable();
            $table->string('LoginEdit', 50)->default('');
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('RekeningBiaya', 30);

            $table->primary('BIPOTNamaID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bipotnama');
    }
};
