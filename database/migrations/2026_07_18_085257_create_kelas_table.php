<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->integer('KelasID');
            $table->string('Nama', 50);
            $table->string('KodeID', 10)->default('UBH');
            $table->string('ProdiID', 20);
            $table->string('ProgramID', 20);
            $table->string('TahunID', 10);
            $table->integer('KapasitasSekarang');
            $table->integer('KapasitasMaksimum');
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('KelasID');
            $table->index(['ProdiID', 'TahunID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
