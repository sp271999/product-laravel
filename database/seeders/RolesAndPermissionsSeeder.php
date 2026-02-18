<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Clear cached roles & permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ✅ Create permissions safely
        $permissions = [
            'create product',
            'delete product',
            'update product',
            'view product',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ✅ Create USER role
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->givePermissionTo('view product');

        // ✅ Create ADMIN role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());
    }
}
