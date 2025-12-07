<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_bersih', function (Blueprint $table) {
            // Ubah semua qty yang negatif menjadi 0
            DB::table('stock_bersih')
                ->where('qty', '<', 0)
                ->update(['qty' => 0]);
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
