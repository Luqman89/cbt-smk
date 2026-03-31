<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
        ];

        foreach($permissions as $permission){
            Permission::create([
                'name' => $permission,
            ]);
        }

        $adminRole = Role::create([
            'name' => 'admin'
        ]);

        $adminRole->givePermissionTo([
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
        ]);

        $pegawaiRole = Role::create([
            'name' => 'pegawai'
        ]);

        $pegawaiRole->givePermissionTo([
            'view courses'
        ]);

        //Membuat data akun super admin
        $user = User::create([
            'name'     => 'Fanny',
            'email'    => 'fany@smk.com',
            'password' => bcrypt('25678'),
        ]);

        $user->assignRole($adminRole);
    }
}
