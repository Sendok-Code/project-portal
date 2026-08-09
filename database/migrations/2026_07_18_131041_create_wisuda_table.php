<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisuda', function (Blueprint $table) {
            $table->bigInteger('WisudaID');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('TahunID', 50);
            $table->string('Nama', 50)->default('');
            $table->date('TglMulai')->nullable();
            $table->date('TglSelesai')->nullable();
            $table->date('TglSidang')->nullable();
            $table->date('TglWisuda')->nullable();
            $table->string('PeriodeID', 12);
            $table->integer('Jumlah')->default(0);
            $table->bigInteger('NoUniversitas')->default(0);
            $table->bigInteger('NoFakultas')->default(0);
            $table->bigInteger('NoProdi')->default(0);
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TglBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TglEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->date('TglBerkas')->nullable();

            $table->primary('WisudaID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisuda');
    }
};
