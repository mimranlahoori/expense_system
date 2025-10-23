<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\User;
use Carbon\Carbon;

class IncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure necessary data exists
        $categoryIds = IncomeCategory::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();

        if (empty($categoryIds) || empty($userIds)) {
            echo "Skipping IncomeSeeder: Please ensure Income Categories and Users exist.\n";
            return;
        }

        $baseDate = Carbon::now()->subMonths(3);

        $incomes = [];

        // Generate 20 random income records over the last 3 months
        for ($i = 0; $i < 20; $i++) {
            $category = IncomeCategory::find($categoryIds[array_rand($categoryIds)]);
            $amount = rand(500, 15000) / 100 * 100; // Amounts rounded to nearest 100
            $date = $baseDate->copy()->addDays(rand(0, 90));

            $incomes[] = [
                'income_category_id' => $category->id,
                'collected_by_user_id' => $userIds[array_rand($userIds)],
                'amount' => $amount,
                'date' => $date,
                'reference' => 'BILL-' . $date->format('Y') . rand(1000, 9999),
                'notes' => ($i % 5 === 0) ? 'Partial payment received for Q3.' : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Add a few high-value tuition payments
        $tuitionCategory = IncomeCategory::where('name', 'Student Fees')->first();
        if ($tuitionCategory) {
            $incomes[] = [
                'income_category_id' => $tuitionCategory->id,
                'collected_by_user_id' => $userIds[array_rand($userIds)],
                'amount' => 50000.00,
                'date' => Carbon::parse('2025-09-01'),
                'reference' => 'TUIT-2025Q1-001',
                'notes' => 'Full semester tuition payment.',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Income::insert($incomes);
    }
}
