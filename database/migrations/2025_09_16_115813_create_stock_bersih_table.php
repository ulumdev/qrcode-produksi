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
        Schema::create('stock_bersih', function (Blueprint $table) {
            $table->id();
            $table->string('no_ball')->nullable(); // nomor ball
            $table->unsignedBigInteger('jenis_varietas_id')->nullable();
            $table->unsignedBigInteger('grade_id')->nullable();
            $table->unsignedBigInteger('satuan_id')->nullable();
            $table->string('varietas')->nullable();
            $table->decimal('qty', 12, 2);
            $table->string('barcode')->unique();   // kode unik bahan bersih
            $table->enum('status', ['pending','available','used','returned'])->default('pending');
            $table->foreignId('from_kotor_id')->nullable()->constrained('stock_kotor')->nullOnDelete(); // link ke bahan kotor asal
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_bersih');
    }
};
