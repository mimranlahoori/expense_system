<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        User::insert([
            [
                'name' => 'Admin User',
                'email' => 'admin@test.com',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ],
            [
                'name' => 'imran Accountant',
                'email' => 'imran@test.com',
                'role' => 'accountant',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Ali Teacher',
                'email' => 'ali@test.com',
                'role' => 'teacher',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Sara Staff',
                'email' => 'sara@test.com',
                'role' => 'staff',
                'password' => Hash::make('password'),
            ],
        ]);

        // 1. Admin User
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'), // Use a strong password in production!
            'role' => 'admin',
        ]);

        // 2. Accountant User
        User::create([
            'name' => 'Accountant Manager',
            'email' => 'accountant@school.com',
            'password' => Hash::make('password'),
            'role' => 'accountant',
        ]);

        // 3. Teachers/Staff for tracking (Expense - Salary)
        User::create([
            'name' => 'Aisha Teacher',
            'email' => 'aisha@school.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        User::create([
            'name' => 'Faisal Teacher',
            'email' => 'faisal@school.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);
    }
}
