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
                'name' => 'Annual Leave',
                'code' => 'AL',
                'days_allowed_per_year' => 20,
                'requires_approval' => true,
            ],
            [
                'name' => 'Casual Leave',
                'code' => 'CL',
                'days_allowed_per_year' => 24,
                'requires_approval' => true,
            ],
            [
                'name' => 'Sick Leave',
                'code' => 'SL',
                'days_allowed_per_year' => 10,
                'requires_approval' => true,
            ],
            [
                'name' => 'Unpaid Leave',
                'code' => 'UL',
                'days_allowed_per_year' => null,
                'requires_approval' => true,
            ],
        ];

        foreach ($leaveTypes as $type) {
            LeaveType::create($type);
        }

        $this->command->info('Leave types seeded successfully!');
    }
}
