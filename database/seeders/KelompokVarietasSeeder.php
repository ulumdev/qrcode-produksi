<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelompokVarietasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('master_kelompok_varietas')->insert([
            ['kode' => 'CT', 'nama' => 'CONNECTICUT', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'BUR', 'nama' => 'BURLEY', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'VIR', 'nama' => 'VIRGINIA', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
