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

        Permission::query()->delete();

        // Permissions
        Permission::create(['name' => 'create user']);
        Permission::create(['name' => 'view user']);
        Permission::create(['name' => 'delete user']);
        Permission::create(['name' => 'edit user']);
        
        Permission::create(['name' => 'create role']);
        Permission::create(['name' => 'view role']);
        Permission::create(['name' => 'delete role']);
        Permission::create(['name' => 'edit role']);
        
        Permission::create(['name' => 'create course']);
        Permission::create(['name' => 'view course']);
        Permission::create(['name' => 'delete course']);
        Permission::create(['name' => 'edit course']);

        Permission::create(['name' => 'create student']);
        Permission::create(['name' => 'view student']);
        Permission::create(['name' => 'delete student']);
        Permission::create(['name' => 'edit student']);

        Permission::create(['name' => 'create course enroll']);
        Permission::create(['name' => 'view course enroll']);
        Permission::create(['name' => 'delete course enroll']);
        Permission::create(['name' => 'edit course enroll']);



        // // roles
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());
        $studentRole = Role::create(['name' => 'student']);

    }
}
