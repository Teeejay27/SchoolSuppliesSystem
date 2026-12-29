<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate([
            'email' => 'admin@school.com',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Staff
        User::updateOrCreate([
            'email' => 'staff@school.com',
        ], [
            'name' => 'Staff Member',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Customer
        User::updateOrCreate([
            'email' => 'customer@school.com',
        ], [
            'name' => 'John Customer',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}
