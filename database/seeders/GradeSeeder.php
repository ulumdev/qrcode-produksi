<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('master_grade')->insert([
            ['kode_grade' => 'Filler', 'nama_grade' => 'Grade Filler', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1],
            ['kode_grade' => 'Binder', 'nama_grade' => 'Grade Binder', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1],
            ['kode_grade' => 'Wrapper', 'nama_grade' => 'Grade Wrapper', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1],
            ['kode_grade' => 'B/F', 'nama_grade' => 'Grade Binder/Filler', 'created_at' => now(), 'updated_at' => now(),'user_id' => 1],
        ]);
    }
}
