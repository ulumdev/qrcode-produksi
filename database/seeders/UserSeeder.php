<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'superadmin@mail.com' => 'super-admin',
            'adminproduksi@mail.com' => 'admin-produksi',
            'admingudang@mail.com' => 'admin-gudang',
        ];
        foreach ($data as $key => $value) {
            $user = User::updateOrCreate(
            [
                'email' => $key,
            ],
            [
                'name' => $key,
                'username' => $key,
                'email' => $key,
                'password' => Hash::make('password'),
            ]);
            $user->assignRole($value);
        }
    }
}
