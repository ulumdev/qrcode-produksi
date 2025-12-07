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
        Schema::table('stock_bersih', function (Blueprint $table) {
            $table->decimal('qty_susut',16,2)->default(0)->after('qty');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->decimal('qty_susut',16,2)->default(0)->after('qty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_bersih', function (Blueprint $table) {
            //
        });
    }
};
