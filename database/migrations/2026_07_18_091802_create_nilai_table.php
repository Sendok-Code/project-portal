<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->integer('NilaiID');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('ProdiID', 20)->default('');
            $table->string('Nama', 10)->default('');
            $table->double('Bobot', 4, 2)->default(0);
            $table->enum('Lulus', ['Y', 'N'])->default('N');
            $table->enum('BisaRemedial', ['Y', 'N'])->default('N');
            $table->double('NilaiMin', 4, 2)->default(0);
            $table->double('NilaiMax', 5, 2)->default(0);
            $table->integer('MaxSKS')->default(0);
            $table->enum('HitungIPK', ['Y', 'N'])->default('Y');
            $table->string('Deskripsi', 255)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->dateTime('TglBuat')->nullable();
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TglEdit')->nullable();
            $table->string('LoginEdit', 20)->nullable();

            $table->primary('NilaiID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
