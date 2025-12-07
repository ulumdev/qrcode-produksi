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
            $table->unsignedBigInteger('from_bersih_id')->nullable()->after('from_kotor_id');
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
