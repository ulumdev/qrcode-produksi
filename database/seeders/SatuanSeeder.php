<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('master_satuan')->insert([
            ['kode_satuan' => 'kg', 'nama_satuan' => 'Kilogram', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1,],
            ['kode_satuan' => 'pack', 'nama_satuan' => 'Pack', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1,],
            ['kode_satuan' => 'dus', 'nama_satuan' => 'Dus', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1,],
        ]);
    }
}
