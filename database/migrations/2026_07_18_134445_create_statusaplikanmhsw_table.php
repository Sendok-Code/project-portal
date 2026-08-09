<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statusaplikanmhsw', function (Blueprint $table) {
            $table->integer('StatusAplikanMhswID');
            $table->string('KodeID', 10)->default('UBH');
            $table->string('TahunID', 10)->nullable();
            $table->string('StatusAplikanID', 3)->nullable();
            $table->string('AplikanID', 20)->nullable();
            $table->enum('StatusMundur', ['Y', 'N'])->default('N');
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('StatusAplikanMhswID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statusaplikanmhsw');
    }
};
