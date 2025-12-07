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
        Schema::create('stock_kotor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grade_id')->nullable();
            $table->unsignedBigInteger('jenis_varietas_id')->nullable();
            $table->unsignedBigInteger('satuan_id')->nullable();
            $table->string('varietas')->nullable();
            $table->decimal('qty', 12, 2)->default(0);
            $table->string('status')->default('available'); // available / sorted / out
            $table->unsignedBigInteger('user_id')->nullable();
             $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_kotor');
    }
};
