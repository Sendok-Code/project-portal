<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session', function (Blueprint $table) {
            $table->string('sessionId', 50);
            $table->string('user', 100);
            $table->integer('LevelID');
            $table->string('address', 30);
            $table->integer('sessionTime');
            $table->integer('sessionStart');

            $table->primary('sessionId');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session');
    }
};
