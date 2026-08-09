<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kkn', function (Blueprint $table) {
            $table->integer('KKN2ID');
            $table->integer('KKNID');
            $table->string('TahunID', 5);
            $table->string('MhswID', 19);
            $table->enum('UkuranJaket', ['M', 'L', 'XL', 'XXL', 'XXXL', '4XL', '5XL', '6XL', '7XL', '8XL'])->default('M');
            $table->string('Status', 1);
            $table->dateTime('TanggalDaftar');
            $table->integer('NagariID');
            $table->dateTime('TanggalEdit')->nullable();
            $table->integer('TotalSKS');
            $table->string('Kabupaten', 30);
            $table->string('Kecamatan', 30);
            $table->string('Nagari', 30);
            $table->string('DPL', 40);
            $table->string('KontakDPL', 30);
            $table->string('Korkab', 50);
            $table->string('KTM', 200);
            $table->string('KTP', 200);
            $table->string('NoKTP', 30);
            $table->enum('NA', ['Y', 'N'])->default('N');
            $table->text('Catatan');
            $table->enum('Mentawai', ['Y', 'N'])->default('N');
            $table->string('PrefKabupaten', 60);
            $table->string('PrefTematik', 5);
            $table->decimal('LRK', 5, 2);
            $table->decimal('GeneralTest', 5, 2);
            $table->decimal('Disiplin', 5, 2);
            $table->decimal('Pelaksanaan', 5, 2);
            $table->decimal('Kerjasama', 5, 2);
            $table->decimal('Responsi', 5, 2);
            $table->decimal('LPK', 5, 2);
            $table->decimal('NilaiAkhir', 5, 2);
            $table->string('MBKM', 4);
            $table->string('Sakit', 4);
            $table->boolean('nilai_masuk');

            $table->primary('KKN2ID');
            $table->index('TahunID');
            $table->index('MhswID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kkn');
    }
};
