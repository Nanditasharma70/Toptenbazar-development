<?php

namespace Database\Seeders;

use App\Models\User;
use Spatie\Permission\Models\Role;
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
         $userData = [
            'slug'      => str()->random('10'),
            'role_id'   => 1,
            'name'      => 'admin',
            'email'     => 'admin@gmail.com',
            'password'  => Hash::make('123456'),
            'status'    => 1
        ];
         $user = User::create($userData);
         // Check if the 'Admin' role exists
        $role = Role::where('name', 'Admin')->first();

        if ($role) {
            // Assign the role only if it exists
            $user->assignRole($role);
        } else {
            // Optionally, log or display a message if role is missing
            echo "Role 'Admin' does not exist. Please run RoleSeeder first.\n";
        }
        try {
    $role = Role::findByName('Admin');
    $user->assignRole($role);
} catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
    echo "Role 'Admin' does not exist.\n";
}
    }
}
