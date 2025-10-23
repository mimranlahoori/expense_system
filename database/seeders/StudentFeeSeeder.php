<?php

namespace Database\Seeders;

use App\Models\StudentFee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentFeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StudentFee::insert([
            [
                'student_id' => 1,
                'classroom_id' => 1,
                'amount' => 5000,
                'month' => '2025-10',
                'paid_date' => now(),
            ],
            [
                'student_id' => 2,
                'classroom_id' => 2,
                'amount' => 5500,
                'month' => '2025-09',
                'paid_date' => now()->subMonth(),
            ],
        ]);
    }
}
