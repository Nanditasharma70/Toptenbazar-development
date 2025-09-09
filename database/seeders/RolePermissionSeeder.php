<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('name', 'Admin')->first();
        $delivery = Role::where('name', 'Delivery')->first();
        $user = Role::where('name', 'User')->first();

        $admin->syncPermissions(Permission::all());

        $delivery->syncPermissions(['manage-orders']);

        $user->syncPermissions(['update-profile']);
    }
}
