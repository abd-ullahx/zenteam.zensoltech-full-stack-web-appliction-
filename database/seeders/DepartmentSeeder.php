<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::table('departments')->truncate();

        $departments = [
            [
                'department_name' => 'Software Development',
                'department_code' => 'SD',
                'description' => 'Software Development Department',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'department_name' => 'Artificial Intelligence',
                'department_code' => 'AI',
                'description' => 'Artificial Intelligence Department',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'department_name' => 'Marketing',
                'department_code' => 'MKT',
                'description' => 'Marketing Department',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'department_name' => 'HR',
                'department_code' => 'HR',
                'description' => 'Human Resources Department',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        \Illuminate\Support\Facades\DB::table('departments')->insert($departments);
    }
}
