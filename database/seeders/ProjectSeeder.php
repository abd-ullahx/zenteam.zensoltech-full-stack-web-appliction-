<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Get a default creator (admin or first user)
        $creatorId = User::first()?->id ?? 1;

        $projects = [
            [
                'name' => 'E-Commerce Platform Redesign',
                'description' => 'Complete redesign and modernization of our existing e-commerce platform with new UI/UX, improved performance, and mobile-first approach.',
                'start_date' => '2024-01-15',
                'end_date' => '2024-06-30',
                'team_size' => 8,
                'status' => 'active',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'Mobile Banking App',
                'description' => 'Development of a comprehensive mobile banking application for iOS and Android platforms with secure transactions and real-time updates.',
                'start_date' => '2024-02-01',
                'end_date' => '2024-08-15',
                'team_size' => 12,
                'status' => 'active',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'HR Management System',
                'description' => 'Implementation of a complete HR management system including employee records, attendance tracking, payroll, and performance management.',
                'start_date' => '2023-09-01',
                'end_date' => '2024-01-31',
                'team_size' => 6,
                'status' => 'completed',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'Cloud Migration Project',
                'description' => 'Migration of legacy on-premise infrastructure to cloud-based solutions including AWS services and containerization.',
                'start_date' => '2024-03-01',
                'end_date' => '2024-09-30',
                'team_size' => 10,
                'status' => 'active',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'AI-Powered Customer Support',
                'description' => 'Development and implementation of an AI-powered customer support system with chatbots and automated response mechanisms.',
                'start_date' => '2024-04-15',
                'end_date' => '2024-12-15',
                'team_size' => 7,
                'status' => 'active',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'Data Analytics Dashboard',
                'description' => 'Creation of comprehensive data analytics dashboard for business intelligence and real-time reporting across all departments.',
                'start_date' => '2023-11-01',
                'end_date' => '2024-02-28',
                'team_size' => 5,
                'status' => 'completed',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'Security Audit & Enhancement',
                'description' => 'Comprehensive security audit of all systems and implementation of enhanced security measures including penetration testing.',
                'start_date' => '2024-01-01',
                'end_date' => '2024-03-31',
                'team_size' => 4,
                'status' => 'completed',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'API Gateway Development',
                'description' => 'Development of a centralized API gateway to manage microservices, implement rate limiting, and ensure API security.',
                'start_date' => '2024-05-01',
                'end_date' => '2024-10-31',
                'team_size' => 6,
                'status' => 'on_hold',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'Inventory Management System',
                'description' => 'Development of an automated inventory management system with real-time tracking, barcode scanning, and predictive analytics.',
                'start_date' => '2024-02-15',
                'end_date' => '2024-07-31',
                'team_size' => 8,
                'status' => 'active',
                'created_by' => $creatorId,
            ],
            [
                'name' => 'Learning Management System',
                'description' => 'Build a comprehensive learning management system for employee training, skill development, and knowledge sharing.',
                'start_date' => '2023-10-15',
                'end_date' => '2024-04-30',
                'team_size' => 5,
                'status' => 'archived',
                'created_by' => $creatorId,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
