<?php

namespace Database\Seeders;

use App\Models\SalaryPayment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalaryPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       SalaryPayment::insert([
            [
                'teacher_id' => 2,
                'month' => '2025-10',
                'amount' => 30000,
                'payment_date' => now(),
            ],
            [
                'teacher_id' => 3,
                'month' => '2025-10',
                'amount' => 25000,
                'payment_date' => now(),
            ],
        ]);
    }
}
