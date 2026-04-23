<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectTeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectTeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        // Get a default admin user for adding team members
        $adminId = User::first()?->id ?? 1;

        // Get existing users for team members
        $users = User::whereIn('id', [1, 2])->get();
        
        if ($users->count() < 2) {
            $this->command->warn('Need at least 2 users with IDs 1 and 2. Found: ' . $users->count());
            return;
        }

        $projects = Project::all();
        
        if ($projects->isEmpty()) {
            $this->command->warn('No projects found. Please run ProjectSeeder first.');
            return;
        }

        $teamMemberships = [];

        // Assign both users (ID 1 and 2) to multiple projects with different roles
        
        // E-Commerce Platform Redesign (Project ID: 1)
        $teamMemberships[] = [
            'project_id' => 1,
            'user_id' => 1,
            'role' => 'Project Manager',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 1,
            'user_id' => 2,
            'role' => 'Frontend Developer',
            'added_by' => $adminId,
        ];

        // Mobile Banking App (Project ID: 2)
        $teamMemberships[] = [
            'project_id' => 2,
            'user_id' => 1,
            'role' => 'Backend Developer',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 2,
            'user_id' => 2,
            'role' => 'Mobile Developer',
            'added_by' => $adminId,
        ];

        // HR Management System (Project ID: 3)
        $teamMemberships[] = [
            'project_id' => 3,
            'user_id' => 1,
            'role' => 'Full Stack Developer',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 3,
            'user_id' => 2,
            'role' => 'Database Administrator',
            'added_by' => $adminId,
        ];

        // Cloud Migration Project (Project ID: 4)
        $teamMemberships[] = [
            'project_id' => 4,
            'user_id' => 1,
            'role' => 'DevOps Lead',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 4,
            'user_id' => 2,
            'role' => 'Cloud Architect',
            'added_by' => $adminId,
        ];

        // AI-Powered Customer Support (Project ID: 5)
        $teamMemberships[] = [
            'project_id' => 5,
            'user_id' => 1,
            'role' => 'AI/ML Engineer',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 5,
            'user_id' => 2,
            'role' => 'Backend Developer',
            'added_by' => $adminId,
        ];

        // Data Analytics Dashboard (Project ID: 6)
        $teamMemberships[] = [
            'project_id' => 6,
            'user_id' => 1,
            'role' => 'Data Analyst',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 6,
            'user_id' => 2,
            'role' => 'Frontend Developer',
            'added_by' => $adminId,
        ];

        // Security Audit & Enhancement (Project ID: 7)
        $teamMemberships[] = [
            'project_id' => 7,
            'user_id' => 1,
            'role' => 'Security Analyst',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 7,
            'user_id' => 2,
            'role' => 'Penetration Tester',
            'added_by' => $adminId,
        ];

        // API Gateway Development (Project ID: 8)
        $teamMemberships[] = [
            'project_id' => 8,
            'user_id' => 1,
            'role' => 'Backend Developer',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 8,
            'user_id' => 2,
            'role' => 'System Architect',
            'added_by' => $adminId,
        ];

        // Inventory Management System (Project ID: 9)
        $teamMemberships[] = [
            'project_id' => 9,
            'user_id' => 1,
            'role' => 'Full Stack Developer',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 9,
            'user_id' => 2,
            'role' => 'Database Developer',
            'added_by' => $adminId,
        ];

        // Learning Management System (Project ID: 10)
        $teamMemberships[] = [
            'project_id' => 10,
            'user_id' => 1,
            'role' => 'Project Manager',
            'added_by' => $adminId,
        ];
        $teamMemberships[] = [
            'project_id' => 10,
            'user_id' => 2,
            'role' => 'Frontend Developer',
            'added_by' => $adminId,
        ];

        // Insert all team memberships
        foreach ($teamMemberships as $membership) {
            ProjectTeamMember::create($membership);
        }
    }
}
