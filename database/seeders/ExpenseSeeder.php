<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\ExpenseCategory;
use Carbon\Carbon;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure Users and Categories exist before proceeding
        $userIds = User::pluck('id')->toArray();
        $categoryIds = ExpenseCategory::pluck('id')->toArray();

        if (empty($userIds) || empty($categoryIds)) {
            echo "Skipping ExpenseSeeder: Users or Expense Categories not found. Please run their seeders first.\n";
            return;
        }

        $faker = \Faker\Factory::create();
        $expenses = [];

        // Define a few specific, common expenses
        $commonExpenses = [
            [
                'category_name' => 'Salary',
                'amount' => 55000.00,
                'date' => Carbon::now()->subMonths(1)->day(28)->format('Y-m-d'),
                'paid_to_user_id' => $faker->randomElement($userIds),
                'vendor_name' => null,
                'notes' => 'Monthly salary payment.',
                'recorded_by_user_id' => $faker->randomElement($userIds),
            ],
            [
                'category_name' => 'Utility Bills',
                'amount' => 8500.50,
                'date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'paid_to_user_id' => null,
                'vendor_name' => 'Electricity Board',
                'notes' => 'Power bill for the school building.',
                'recorded_by_user_id' => $faker->randomElement($userIds),
            ],
            [
                'category_name' => 'Supplies',
                'amount' => 1200.00,
                'date' => Carbon::now()->subDays(10)->format('Y-m-d'),
                'paid_to_user_id' => null,
                'vendor_name' => 'Local Stationery',
                'notes' => 'Purchase of printer paper and ink.',
                'recorded_by_user_id' => $faker->randomElement($userIds),
            ],
        ];

        // Map category names to IDs
        $categoryMap = ExpenseCategory::pluck('id', 'name')->toArray();

        foreach ($commonExpenses as $expense) {
            $category_id = $categoryMap[$expense['category_name']] ?? $faker->randomElement($categoryIds);

            $expenses[] = [
                'expense_category_id' => $category_id,
                'paid_to_user_id' => $expense['paid_to_user_id'],
                'amount' => $expense['amount'],
                'date' => $expense['date'],
                'vendor_name' => $expense['vendor_name'],
                'notes' => $expense['notes'],
                'recorded_by_user_id' => $expense['recorded_by_user_id'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        // Add 17 random expenses to make the count 20
        for ($i = 0; $i < 17; $i++) {
            $isSalary = $faker->boolean(30); // 30% chance of being a salary/staff payment
            $paidToId = $isSalary ? $faker->randomElement($userIds) : null;
            $vendor = $isSalary ? null : $faker->company;

            $expenses[] = [
                'expense_category_id' => $faker->randomElement($categoryIds),
                'paid_to_user_id' => $paidToId,
                'amount' => $faker->randomFloat(2, 500, 15000),
                'date' => $faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
                'vendor_name' => $vendor,
                'notes' => $faker->optional(0.5)->sentence(),
                'recorded_by_user_id' => $faker->randomElement($userIds),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('expenses')->insert($expenses);
    }
}
