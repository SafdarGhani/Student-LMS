<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        // cache reset (important step)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        Permission::create(['name' => 'create course']);
        Permission::create(['name' => 'view course']);
        Permission::create(['name' => 'enroll course']);


        // roles
        $adminRole = Role::create(['name' => 'admin']);
        $studentRole = Role::create(['name' => 'student']);

        // assign permissions to role
        $adminRole->givePermissionTo(['create course', 'view course']);
        $studentRole->givePermissionTo(['view course', 'enroll course']);
    }
}
