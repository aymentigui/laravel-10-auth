<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $perms = [
          'users.view','users.create','users.edit','users.delete',
          'roles.view','roles.create','roles.edit','roles.delete',
        ];
        foreach ($perms as $p) Permission::firstOrCreate(['name'=>$p]);

        $admin = Role::firstOrCreate(['name'=>'admin']);
        $admin->givePermissionTo($perms);

        $manager = Role::firstOrCreate(['name'=>'manager']);
        $manager->givePermissionTo(['users.view','users.edit','roles.view']);
    }
}
