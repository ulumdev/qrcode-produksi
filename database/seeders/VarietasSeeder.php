<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VarietasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ct = DB::table('master_kelompok_varietas')->where('kode','CT')->first()->id;
        $bur = DB::table('master_kelompok_varietas')->where('kode','BUR')->first()->id;

        DB::table('master_jenis_varietas')->insert([
            ['kode_jenis_varietas' => 'CT-TR', 'jenis_varietas' => 'Connecticut TR', 'kelompok_id' => $ct, 'created_at' => now(), 'updated_at' => now()],
            ['kode_jenis_varietas' => 'CT-PDK', 'jenis_varietas' => 'Connecticut Pendek (Mas Ir)', 'kelompok_id' => $ct, 'created_at' => now(), 'updated_at' => now()],
            ['kode_jenis_varietas' => 'CT-MM1', 'jenis_varietas' => 'Connecticut TR MM1-', 'kelompok_id' => $ct, 'created_at' => now(), 'updated_at' => now()],
            ['kode_jenis_varietas' => 'CT-PTPNX', 'jenis_varietas' => 'Connecticut PTPN X (Belang)', 'kelompok_id' => $ct, 'created_at' => now(), 'updated_at' => now()],
            ['kode_jenis_varietas' => 'BUR-PJG', 'jenis_varietas' => 'LSG Burley Panjang', 'kelompok_id' => $bur, 'created_at' => now(), 'updated_at' => now()],
            ['kode_jenis_varietas' => 'BUR-PNDK', 'jenis_varietas' => 'LSG Burley Pendek', 'kelompok_id' => $bur, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
