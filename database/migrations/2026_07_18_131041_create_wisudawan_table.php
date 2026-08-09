<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisudawan', function (Blueprint $table) {
            $table->bigInteger('WisudawanID');
            $table->bigInteger('WisudaID');
            $table->string('KodeID', 20)->default('UBH');
            $table->string('TahunID', 50);
            $table->string('MhswID', 50)->default('');
            $table->text('Judul')->nullable();
            $table->text('Judul_en');
            $table->date('TglSidang')->nullable();
            $table->date('TglDaftar')->nullable();
            $table->date('TglMulai')->nullable();
            $table->date('TglSelesai')->nullable();
            $table->string('Predikat', 50)->nullable();
            $table->enum('Toga', ['Y', 'N'])->default('N');
            $table->string('UkuranToga', 5)->default('');
            $table->enum('Topi', ['Y', 'N'])->default('N');
            $table->string('UkuranTopi', 5)->default('');
            $table->string('TanggalLahirFinal', 255);
            $table->enum('Ijazah', ['Y', 'N'])->default('N');
            $table->string('NomerIjazah', 50)->default('');
            $table->string('NomerTranskrip', 50);
            $table->string('NomerSeri', 50);
            $table->integer('Seri');
            $table->integer('NomorRegister1');
            $table->integer('NomorRegister2');
            $table->integer('NomorDuduk')->default(0);
            $table->string('Pembimbing', 50);
            $table->string('Pembimbing2', 70);
            $table->integer('Toefl');
            $table->decimal('IPK', 5, 2);
            $table->enum('Kalung', ['Y', 'N'])->default('N');
            $table->enum('Undangan', ['Y', 'N'])->default('N');
            $table->enum('Foto', ['Y', 'N'])->default('N');
            $table->enum('PrasyaratLengkap', ['Y', 'N'])->default('N');
            $table->text('Prasyarat')->nullable();
            $table->enum('Valid', ['Y', 'N'])->default('N');
            $table->string('LoginBuat', 50)->nullable();
            $table->dateTime('TanggalBuat')->nullable();
            $table->string('LoginEdit', 50)->nullable();
            $table->dateTime('TanggalEdit')->nullable();
            $table->string('NomorSKPI', 30);
            $table->string('PIN', 30);
            $table->boolean('TTD_Draft');
            $table->dateTime('TTD_Draft_time')->nullable();
            $table->string('NamaRektor', 200);
            $table->string('NamaDekan', 200);
            $table->text('error_desc');
            $table->string('LastTranslator', 20)->nullable();
            $table->dateTime('TimeTranslate')->nullable();
            $table->enum('ok_translate', ['Y', 'N'])->default('N');

            $table->primary('WisudawanID');
            $table->index('MhswID');
            $table->index('TahunID');
            $table->index('WisudaID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisudawan');
    }
};
