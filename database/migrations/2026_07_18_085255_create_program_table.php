<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program', function (Blueprint $table) {
            $table->string('ProgramID', 50)->default('');
            $table->string('Nama', 100)->nullable();
            $table->string('KodeID', 20)->default('UBH');
            $table->enum('Def', ['Y', 'N'])->default('N');
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->text('Keterangan')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('ProgramID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program');
    }
};
