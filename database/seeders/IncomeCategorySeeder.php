<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IncomeCategory;

class IncomeCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Student Fees',
                'description' => 'Primary income from tuition and other compulsory student charges.',
            ],
            [
                'name' => 'Donations and Grants',
                'description' => 'Funds received from individuals, corporations, or government grants.',
            ],
            [
                'name' => 'Extracurricular Activities',
                'description' => 'Income generated from sports, clubs, and specialized program fees.',
            ],
            [
                'name' => 'Book and Supplies Sales',
                'description' => 'Revenue from selling textbooks, uniforms, and classroom supplies.',
            ],
            [
                'name' => 'Fundraisers',
                'description' => 'Income generated from specific fundraising events and campaigns.',
            ],
            [
                'name' => 'Rental Income',
                'description' => 'Revenue from renting school facilities (e.g., gymnasium, auditorium) to external parties.',
            ],
        ];

        foreach ($categories as $category) {
            IncomeCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
