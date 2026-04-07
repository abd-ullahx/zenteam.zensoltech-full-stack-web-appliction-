<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first user (admin/employee) or create one
        $user = User::first();
        
        if (!$user) {
            $this->command->error('No users found. Please register a user first.');
            return;
        }

        $userId = $user->id;

        // Sample projects
        $projects = [
            [
                'title' => 'Government Portal Redesign',
                'description' => 'Complete redesign of the government employee portal with modern UI/UX, improved navigation, and better accessibility features.',
                'status' => 'active',
                'priority' => 'high',
                'progress' => 65,
                'start_date' => now()->subMonths(2),
                'end_date' => now()->addMonth(),
                'created_by' => $userId,
            ],
            [
                'title' => 'Employee Attendance System',
                'description' => 'Implementing a digital attendance tracking system with biometric integration and automated payroll calculations.',
                'status' => 'in_progress',
                'priority' => 'high',
                'progress' => 40,
                'start_date' => now()->subMonth(),
                'end_date' => now()->addMonths(2),
                'created_by' => $userId,
            ],
            [
                'title' => 'Leave Management Module',
                'description' => 'Developing a comprehensive leave management system with approval workflows and balance tracking.',
                'status' => 'completed',
                'priority' => 'medium',
                'progress' => 100,
                'start_date' => now()->subMonths(3),
                'end_date' => now()->subWeek(),
                'created_by' => $userId,
            ],
            [
                'title' => 'API Integration for Mobile App',
                'description' => 'Creating RESTful APIs to support the upcoming mobile application for employees.',
                'status' => 'active',
                'priority' => 'medium',
                'progress' => 25,
                'start_date' => now()->subWeeks(2),
                'end_date' => now()->addMonths(3),
                'created_by' => $userId,
            ],
        ];

        foreach ($projects as $projectData) {
            $project = Project::create($projectData);
            
            // Assign users 1 and 3 (employee role) to the project
            $teamMembers = [1, 3];
            foreach ($teamMembers as $userId) {
                DB::table('project_team_members')->insert([
                    'project_id' => $project->id,
                    'user_id' => $userId,
                    'role' => 'team_member',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            $this->command->info("Created project: {$project->title} with team members: " . implode(', ', $teamMembers));
        }

        $this->command->info('Project seeding completed successfully!');
    }
}
