<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $permissions = [
            'create_barang',
            'view_barang',
            'update_barang',
            'delete_barang',
            'create_produksi',
            'view_produksi',
            'update_produksi',
            'delete_produksi',
            'create_user',
            'update_user',
            'view_user',
            'delete_user'
        ];
        foreach ($permissions as $key => $value) {
            Permission::firstOrCreate(['name' => $value]);
        };
        // assign role permission
        $data = [
            'super-admin' => Permission::all()->pluck('name')->toArray(),
            'admin-gudang' => ['view_barang','update_barang','create_barang'],
            'admin-produksi' => ['view_produksi','update_produksi','delete_produksi'],
        ];
        //save data
        foreach ($data as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }
    }
}
