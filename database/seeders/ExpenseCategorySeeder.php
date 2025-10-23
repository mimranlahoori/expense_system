<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Staff Salaries',
                'description' => 'Monthly payment for all teaching, administrative, and support staff.',
            ],
            [
                'name' => 'Utility Bills',
                'description' => 'Costs for electricity, water, gas, and internet services.',
            ],
            [
                'name' => 'Maintenance and Repairs',
                'description' => 'Expenditures for facility upkeep, equipment repair, and grounds maintenance.',
            ],
            [
                'name' => 'Educational Supplies',
                'description' => 'Purchases of classroom materials, textbooks, art supplies, and lab equipment.',
            ],
            [
                'name' => 'Administrative Costs',
                'description' => 'Expenses related to office supplies, printing, postage, and software subscriptions.',
            ],
            [
                'name' => 'Transportation',
                'description' => 'Costs associated with school buses, fuel, and vehicle maintenance.',
            ],
        ];

        foreach ($categories as $category) {
            // Use firstOrCreate to prevent duplicates if running the seeder multiple times
            ExpenseCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
