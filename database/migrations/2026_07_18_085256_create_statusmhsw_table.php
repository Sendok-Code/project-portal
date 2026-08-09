<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statusmhsw', function (Blueprint $table) {
            $table->string('StatusMhswID', 5)->default('');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('Nama', 50)->default('');
            $table->smallInteger('Nilai')->default(0);
            $table->enum('Keluar', ['Y', 'N'])->default('N');
            $table->enum('Def', ['Y', 'N'])->default('N');
            $table->enum('Lulus', ['Y', 'N'])->default('N');
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('StatusMhswID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statusmhsw');
    }
};
