<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agama', function (Blueprint $table) {
            $table->char('Agama', 3)->default('');
            $table->string('Nama', 50)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('NamaKU', 20);
            $table->string('AgamaID', 2)->nullable();

            $table->primary('Agama');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agama');
    }
};
