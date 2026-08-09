<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bayarmhsw', function (Blueprint $table) {
            $table->string('BayarMhswID', 50)->default('');
            $table->string('BayarMhswRef', 50)->nullable();
            $table->string('KodeID', 20)->default('UBH');
            $table->string('COAID', 20)->nullable();
            $table->string('TahunID', 10)->default('');
            $table->string('RekeningID', 50)->default('');
            $table->string('PMBID', 20)->nullable();
            $table->string('MhswID', 20)->default('');
            $table->smallInteger('Autodebet')->default(0);
            $table->integer('TrxID')->default(1);
            $table->smallInteger('PMBMhswID')->default(1);
            $table->string('Bank', 50)->nullable();
            $table->string('BuktiSetoran', 30)->nullable();
            $table->date('Tanggal')->nullable();
            $table->bigInteger('Jumlah')->default(0);
            $table->bigInteger('JumlahLain')->default(0);
            $table->bigInteger('CicilanID')->default(0);
            $table->integer('Proses')->default(0);
            $table->string('Keterangan', 255)->nullable();
            $table->integer('Cetak')->default(0);
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TanggalBuat')->nullable();
            $table->string('LoginEdit', 20)->nullable();
            $table->dateTime('TanggalEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('BayarMhswID');
            $table->index(['TahunID', 'RekeningID', 'MhswID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bayarmhsw');
    }
};
