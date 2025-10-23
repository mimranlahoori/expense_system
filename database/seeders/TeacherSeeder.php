<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Manually Defined Teachers (for predictable test data)
        Teacher::create([
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '555-1234',
            'address' => '123 Main St, Anytown, CA',
        ]);

        Teacher::create([
            'name' => 'Alice Johnson',
            'email' => 'alice.j@example.com',
            'phone' => '555-5678',
            'address' => '456 Oak Ave, Big City, TX',
        ]);

        Teacher::create([
            'name' => 'Dr. Eleanor Vance',
            'email' => 'e.vance@example.com',
            'phone' => '555-9012',
            'address' => '789 Pine Ln, Smallville, NY',
        ]);

        Teacher::create([
            'name' => 'Michael Chen',
            'email' => 'michael.chen@example.com',
            'phone' => '555-3344',
            'address' => '101 Bay Rd, Coast City, FL',
        ]);

        // 2. Teachers with Nullable fields (to test validation and display)
        Teacher::create([
            'name' => 'Sarah O’Connell',
            'email' => 'sarah.o@example.com',
            'phone' => null,
            'address' => '202 Bridge St, Riverdale, WA',
        ]);

        Teacher::create([
            'name' => 'Robert Davis',
            'email' => 'robert.d@example.com',
            'phone' => '555-7788',
            'address' => null,
        ]);

        // 3. Create 10 more generic teachers using a loop
        for ($i = 1; $i <= 10; $i++) {
            Teacher::create([
                'name' => "Generic Teacher $i",
                'email' => "teacher$i@school.com",
                'phone' => "999-000$i",
                'address' => "Unit $i, Campus Housing",
            ]);
        }
    }
}
