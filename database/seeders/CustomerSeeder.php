<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
                [
                    'status' => 1,
                    'password' => Hash::make('123456'),
                    'mobile' => '8989898989',
                    'role_id'  => '3',
                    'email'   => 'chand@gmail.com',
                    'name'  => 'Chandan',
                    'slug'  => str()->random(15)
                ],
                 [
                    'status' => 0,
                    'password' => Hash::make('123456'),
                    'mobile' => '8988907867',
                    'role_id'  => '3',
                    'email'   => 'bapi@gmail.com',
                    'name'  => 'Bapi',
                    'slug'  => str()->random(15)
                ]
            ];
            foreach($data as $d)
            {
                Customer::create($d);
            }
    }
}
