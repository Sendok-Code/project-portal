<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->integer('KurikulumID');
            $table->string('KurikulumKode', 20)->default('');
            $table->string('Nama', 50)->nullable();
            $table->string('KodeID', 10)->default('UBH');
            $table->string('ProdiID', 20)->default('');
            $table->string('Sesi', 50)->nullable();
            $table->integer('JmlSesi')->default(2);
            $table->dateTime('TglBuat')->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->dateTime('TglEdit')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('KurikulumID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum');
    }
};
