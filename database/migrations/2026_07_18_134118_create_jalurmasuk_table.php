<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jalurmasuk', function (Blueprint $table) {
            $table->string('JalurID', 50);
            $table->string('ProgramID', 50);
            $table->text('Nama');
            $table->text('Harga');
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('JalurID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jalurmasuk');
    }
};
