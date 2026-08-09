<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsentrasi', function (Blueprint $table) {
            $table->integer('KonsentrasiID');
            $table->string('KonsentrasiKode', 20)->default('');
            $table->string('Nama', 50)->default('');
            $table->string('Nama_en', 50);
            $table->string('KodeID', 20)->default('UBH');
            $table->string('ProdiID', 20)->default('');
            $table->text('Keterangan')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('KonsentrasiID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsentrasi');
    }
};
