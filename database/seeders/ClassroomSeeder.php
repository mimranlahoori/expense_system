<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks temporarily if needed, though usually not necessary for simple inserts
        // Schema::disableForeignKeyConstraints();



        $classrooms = [
            ['name' => 'Kindergarten', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 1', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 2', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 3', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 4', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 5', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Science Lab A', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Computer Lab', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('classrooms')->insert($classrooms);

        // Schema::enableForeignKeyConstraints();
    }
}
