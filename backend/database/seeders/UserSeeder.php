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
            ['email' => 'kunthea@gmail.com'],
            [
                'name' => 'Kunthea',
                'email' => 'kunthea@gmail.com',
                'password' => '12345678',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@shop.com'],
            [
                'name' => 'Customer',
                'email' => 'customer@shop.com',
                'password' => 'password',
                'role' => 'customer',
            ]
        );
    }
}