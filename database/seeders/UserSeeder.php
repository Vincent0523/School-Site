<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@school.com',
            'phone' => '0244000001',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Teachers
        User::create([
            'name' => 'Mr. Kwame Mensah',
            'email' => 'teacher1@school.com',
            'phone' => '0244000002',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        User::create([
            'name' => 'Mrs. Ama Serwaa',
            'email' => 'teacher2@school.com',
            'phone' => '0244000003',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // Parents
        User::create([
            'name' => 'Mr. Kofi Annan',
            'email' => 'parent1@school.com',
            'phone' => '0244000004',
            'password' => Hash::make('password'),
            'role' => 'parent',
        ]);

        User::create([
            'name' => 'Mrs. Grace Osei',
            'email' => 'parent2@school.com',
            'phone' => '0244000005',
            'password' => Hash::make('password'),
            'role' => 'parent',
        ]);
    }
}