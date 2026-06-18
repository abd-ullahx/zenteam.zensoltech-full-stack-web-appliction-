<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Complaint;

class ComplaintTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "\n🔄 Creating test users...\n";

        // Create Employee
        $employee = User::firstOrCreate(
            ['email' => 'testemployee@zenteams.com'],
            [
                'name' => 'Test Employee',
                'phone' => '1111111111',
                'password' => bcrypt('password'),
                'role' => 'employee',
            ]
        );
        echo "✅ Employee: {$employee->name} ({$employee->email})\n";

        // Create Manager
        $manager = User::firstOrCreate(
            ['email' => 'testmanager@zenteams.com'],
            [
                'name' => 'Test Manager',
                'phone' => '2222222222',
                'password' => bcrypt('password'),
                'role' => 'manager',
            ]
        );
        echo "✅ Manager: {$manager->name} ({$manager->email})\n";

        // Create HR
        $hr = User::firstOrCreate(
            ['email' => 'testhr@zenteams.com'],
            [
                'name' => 'Test HR',
                'phone' => '3333333333',
                'password' => bcrypt('password'),
                'role' => 'hr',
            ]
        );
        echo "✅ HR: {$hr->name} ({$hr->email})\n";

        echo "\n📝 Creating sample complaints...\n";

        // Employee complaint about Manager
        $complaint1 = Complaint::firstOrCreate(
            [
                'complainant_id' => $employee->id,
                'complaint_type' => 'harassment',
            ],
            [
                'complainant_role' => 'employee',
                'respondent_id' => $manager->id,
                'description' => 'My manager has been assigning me excessive workload and making inappropriate comments. This is affecting my mental health and work-life balance.',
                'priority' => 3,
                'status' => 'pending',
            ]
        );
        echo "✅ Complaint 1 (Employee → Manager): Harassment [PENDING]\n";

        // Manager complaint about Employee
        $complaint2 = Complaint::firstOrCreate(
            [
                'complainant_id' => $manager->id,
                'complaint_type' => 'workload',
            ],
            [
                'complainant_role' => 'manager',
                'respondent_id' => $employee->id,
                'description' => 'Employee has been missing project deadlines and not completing assigned tasks. Team productivity is affected.',
                'priority' => 2,
                'status' => 'pending',
            ]
        );
        echo "✅ Complaint 2 (Manager → Employee): Workload [PENDING]\n";

        // Example of a resolved complaint
        $complaint3 = Complaint::firstOrCreate(
            [
                'complainant_id' => $employee->id,
                'complaint_type' => 'salary',
            ],
            [
                'complainant_role' => 'employee',
                'respondent_id' => null,
                'description' => 'My salary payment was delayed by 2 weeks. This has caused financial stress.',
                'priority' => 3,
                'status' => 'resolved',
                'hr_assigned_to' => $hr->id,
                'hr_response' => 'We have reviewed your complaint and identified a system error in payroll processing. Your payment has been processed and will be received within 24 hours. We apologize for the inconvenience.',
                'resolved_at' => now()->subDays(2),
            ]
        );
        echo "✅ Complaint 3 (Example - Salary): [RESOLVED]\n";

        echo "\n✅ Test data created successfully!\n";
        echo "\n📋 Credentials for testing:\n";
        echo "   Employee: testemployee@zenteams.com / password\n";
        echo "   Manager:  testmanager@zenteams.com / password\n";
        echo "   HR:       testhr@zenteams.com / password\n";
        echo "\n🔗 Start testing:\n";
        echo "   Employee complaints: http://localhost:8000/employee/complaints\n";
        echo "   Manager complaints:  http://localhost:8000/project_manager/complaints\n";
        echo "   HR dashboard:        http://localhost:8000/hr/complaints\n";
        echo "\n";
    }
}
