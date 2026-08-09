<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bipot2', function (Blueprint $table) {
            $table->bigInteger('BIPOT2ID');
            $table->integer('BIPOTID')->default(0);
            $table->integer('BIPOTNamaID')->default(0);
            $table->string('TambahanNama', 255);
            $table->string('COAID', 20)->nullable();
            $table->integer('TrxID')->default(1);
            $table->integer('Prioritas')->default(0);
            $table->bigInteger('Jumlah')->default(0);
            $table->integer('KaliSesi')->default(0);
            $table->integer('MulaiSesi')->default(0);
            $table->enum('Otomatis', ['Y', 'N'])->default('Y');
            $table->enum('PerMataKuliah', ['Y', 'N'])->default('N');
            $table->enum('PerSKS', ['Y', 'N'])->default('N');
            $table->enum('PerSKSPraktek', ['Y', 'N'])->default('N');
            $table->enum('PerLab', ['Y', 'N'])->default('N');
            $table->enum('Remedial', ['Y', 'N'])->default('N');
            $table->enum('PraktekKerja', ['Y', 'N'])->default('N');
            $table->enum('PerSkripsi', ['Y', 'N'])->default('N');
            $table->integer('SaatID')->default(1);
            $table->string('StatusMhswID', 100)->nullable();
            $table->string('StatusPotonganID', 100)->nullable();
            $table->string('StatusAwalID', 100)->nullable();
            $table->enum('GunakanGradeNilai', ['Y', 'N'])->default('N');
            $table->string('GradeNilai', 255)->nullable();
            $table->enum('GunakanGradeIPK', ['Y', 'N'])->default('N');
            $table->string('GradeIPK', 255)->nullable();
            $table->enum('GunakanScript', ['Y', 'N'])->default('N');
            $table->string('NamaScript', 255)->nullable();
            $table->string('LoginBuat', 50)->nullable();
            $table->date('TglBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->date('TglEdit')->nullable();
            $table->enum('NA', ['Y', 'N'])->default('N');

            $table->primary('BIPOT2ID');
            $table->index(['BIPOTID', 'BIPOTNamaID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bipot2');
    }
};
