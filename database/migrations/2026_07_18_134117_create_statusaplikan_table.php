<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statusaplikan', function (Blueprint $table) {
            $table->string('StatusAplikanID', 3);
            $table->smallInteger('Urutan')->default(0);
            $table->string('Nama', 50)->nullable();
            $table->string('KodeID', 10)->default('UBH');
            $table->string('StatusAplikanBefore', 3)->nullable();
            $table->string('StatusAplikanAfter', 3)->nullable();
            $table->text('Keterangan');
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('StatusAplikanID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statusaplikan');
    }
};
