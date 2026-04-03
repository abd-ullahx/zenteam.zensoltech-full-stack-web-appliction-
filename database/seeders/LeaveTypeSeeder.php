<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'Sick Leave',
                'code' => 'sick',
                'description' => 'Leave for medical reasons',
                'days_per_year' => 15,
                'is_paid' => true,
                'requires_approval' => true,
            ],
            [
                'name' => 'Casual Leave',
                'code' => 'casual',
                'description' => 'Leave for personal matters',
                'days_per_year' => 10,
                'is_paid' => true,
                'requires_approval' => true,
            ],
            [
                'name' => 'Annual Leave',
                'code' => 'annual',
                'description' => 'Yearly vacation leave',
                'days_per_year' => 20,
                'is_paid' => true,
                'requires_approval' => true,
            ],
            [
                'name' => 'Unpaid Leave',
                'code' => 'unpaid',
                'description' => 'Leave without pay',
                'days_per_year' => 30,
                'is_paid' => false,
                'requires_approval' => true,
            ],
        ];

        foreach ($leaveTypes as $type) {
            LeaveType::create($type);
        }

        $this->command->info('Leave types seeded successfully!');
    }
}
