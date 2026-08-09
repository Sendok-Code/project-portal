<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statusawal', function (Blueprint $table) {
            $table->string('StatusAwalID', 5)->default('');
            $table->string('KodeID', 5)->default('UBH');
            $table->string('Nama', 50)->nullable();
            $table->enum('BeliFormulir', ['Y', 'N'])->default('Y');
            $table->enum('JalurKhusus', ['Y', 'N'])->default('N');
            $table->enum('TanpaTest', ['Y', 'N'])->default('N');
            $table->string('Catatan', 255)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('StatusAwalID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statusawal');
    }
};
