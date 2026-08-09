<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bipot', function (Blueprint $table) {
            $table->integer('BIPOTID');
            $table->string('COAID', 20)->nullable();
            $table->string('Nama', 50)->default('');
            $table->string('Tahun', 10)->default('');
            $table->enum('Def', ['Y', 'N'])->default('N');
            $table->enum('SP', ['Y', 'N'])->default('N');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('ProgramID', 50)->nullable();
            $table->string('ProdiID', 20)->nullable();
            $table->text('Catatan')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TglBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TglEdit')->nullable();

            $table->primary('BIPOTID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bipot');
    }
};
