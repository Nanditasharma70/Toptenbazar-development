<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roleData = [
            [
                'slug' => str()->random(6),
                'name' => "Admin",
                'guard_name' => 'web',   // Add this line
            ],
            [
                'slug' => str()->random(6),
                'name' => "Delivery",
                'guard_name' => 'web',   // Add this line
            ],
            [
                'slug' => str()->random(6),
                'name' => "user",
                'guard_name' => 'web',   // Add this line
            ],
        ];

        foreach($roleData as $role)
        {
            Role::firstOrCreate(['name' => $role['name'], 'guard_name' => $role['guard_name']], $role);
        }
    }
}
