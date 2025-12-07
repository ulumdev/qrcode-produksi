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
        // Ubah enum menjadi termasuk 'received'
        DB::statement("ALTER TABLE stock_bersih MODIFY status ENUM('pending','available','used','returned','received') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Kembalikan ke enum sebelumnya tanpa 'received'
        DB::statement("ALTER TABLE stock_bersih MODIFY status ENUM('pending','available','used','returned') DEFAULT 'pending'");
    }
};
