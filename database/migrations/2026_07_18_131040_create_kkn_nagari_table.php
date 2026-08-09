<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kkn_nagari', function (Blueprint $table) {
            $table->integer('NagariID');
            $table->string('Nama', 200)->nullable();
            $table->integer('KabupatenID')->nullable();
            $table->integer('KecamatanID')->nullable();
            $table->string('DosenID', 40)->nullable();
            $table->enum('NA', ['Y', 'N'])->nullable();
            $table->string('LoginBuat', 20)->nullable();
            $table->dateTime('TanggalBuat')->nullable();
            $table->string('LoginEdit', 20)->nullable();
            $table->dateTime('TanggalEdit')->nullable();

            $table->primary('NagariID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kkn_nagari');
    }
};
