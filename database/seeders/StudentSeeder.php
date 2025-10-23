<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Manually Defined Students (Example Data)
        Student::create([
            'name' => 'Emma Watson',
            'email' => 'emma.watson@student.com',
            'phone' => '555-8001',
            'address' => '10 Downing St, London, UK',
        ]);

        Student::create([
            'name' => 'Daniel Radcliffe',
            'email' => 'daniel.r@student.com',
            'phone' => '555-8002',
            'address' => '221B Baker St, London, UK',
        ]);

        // 2. Students with Nullable fields
        Student::create([
            'name' => 'Rupert Grint',
            'email' => 'rupert.g@student.com',
            'phone' => null, // Testing nullable phone
            'address' => '300 High St, Anytown',
        ]);

        Student::create([
            'name' => 'Bonnie Wright',
            'email' => 'bonnie.w@student.com',
            'phone' => '555-8004',
            'address' => null, // Testing nullable address
        ]);

        // 3. Create 15 more generic students using a loop
        for ($i = 1; $i <= 15; $i++) {
            $firstName = ['Alex', 'Brian', 'Casey', 'Diana', 'Ethan', 'Fiona', 'George', 'Hannah'][$i % 8];
            $lastName = ['Jones', 'Lee', 'Patel', 'Smith', 'Wong'][$i % 5];

            Student::create([
                'name' => "$firstName $lastName $i",
                'email' => strtolower("$firstName.$lastName.$i@student.com"),
                'phone' => "888-900$i",
                'address' => "Dormitory C, Room $i",
            ]);
        }
    }
}
