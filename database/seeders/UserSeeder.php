<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'is_approved' => true
        ]);

        // Imam
        User::create([
            'name' => 'Test Imam',
            'email' => 'imam@test.com',
            'password' => Hash::make('password'),
            'role' => 'Imam',
            'is_approved' => true
        ]);

        // User
        User::create([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'User',
            'is_approved' => true
        ]);
    }
}
