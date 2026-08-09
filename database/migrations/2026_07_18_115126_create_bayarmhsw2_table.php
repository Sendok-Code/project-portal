<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bayarmhsw2', function (Blueprint $table) {
            $table->bigInteger('BayarMhsw2ID');
            $table->bigInteger('BayarMhsw2Ref')->default(0);
            $table->string('BayarMhswID', 50)->default('');
            $table->bigInteger('BIPOTMhswID')->default(0);
            $table->bigInteger('BIPOTNamaID')->default(0);
            $table->bigInteger('Jumlah')->default(0);
            $table->string('LoginBuat', 20)->nullable();
            $table->date('TanggalBuat')->nullable();
            $table->string('LoginEdit', 255)->nullable();
            $table->date('TanggalEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('BayarMhsw2ID');
            $table->index('BayarMhswID');
            $table->index('BIPOTMhswID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bayarmhsw2');
    }
};
