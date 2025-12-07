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
        Schema::create('log_activities', function (Blueprint $table) {
            $table->id();
            $table->string('subject'); // Deskripsi aktivitas
            $table->string('url'); // URL aksi
            $table->string('method'); // GET, POST, PUT, DELETE
            $table->string('ip')->nullable();
            $table->string('agent')->nullable(); // User agent
            $table->string('user_id')->nullable(); // User yang melakukan
            $table->json('old_values')->nullable(); // Data sebelum perubahan
            $table->json('new_values')->nullable(); // Data setelah perubahan
            $table->string('table_name')->nullable(); // Nama tabel yang terpengaruh
            $table->string('record_id')->nullable(); // ID record yang terpengaruh
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('table_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_activities');
    }
};
