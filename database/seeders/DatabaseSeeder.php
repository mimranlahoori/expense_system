<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ClassroomSeeder::class,
            StudentSeeder::class,
            TeacherSeeder::class,
            ExpenseCategorySeeder::class,
            IncomeCategorySeeder::class,
            ExpenseSeeder::class,
            IncomeSeeder::class,
            // SalaryPaymentSeeder::class,
            // StudentFeeSeeder::class,
        ]);
    }
}
