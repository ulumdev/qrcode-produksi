<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_jenis_varietas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jenis_varietas')->nullable();
            $table->string('jenis_varietas');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('kelompok_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_jenis_varietas');
    }
};
