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
        Schema::create('master_kelompok_varietas', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 100)->unique();  // ex: CT, BUR, VIR
            $table->string('nama');                // ex: CONNECTICUT, BURLEY, VIRGINIA
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_kelompok_varietas');
    }
};
