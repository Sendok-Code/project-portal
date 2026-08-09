<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenjang', function (Blueprint $table) {
            $table->string('JenjangID', 5)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('Nama', 50)->default('');
            $table->string('Keterangan', 100)->nullable();
            $table->string('Jenjang', 50);
            $table->string('Nama_en', 40);
            $table->enum('Def', ['Y', 'N'])->default('N');
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('JenjangID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenjang');
    }
};
