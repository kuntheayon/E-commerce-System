<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@shop.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@shop.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@shop.com'],
            [
                'name' => 'Customer',
                'email' => 'customer@shop.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );
    }
}
