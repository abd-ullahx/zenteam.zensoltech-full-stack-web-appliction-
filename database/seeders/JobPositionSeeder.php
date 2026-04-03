<?php

namespace Database\Seeders;

use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobPositionSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default poster (admin or first user)
        $posterId = User::first()?->id ?? 1;

        $jobs = [
            [
                'title' => 'Software Developer',
                'job_type' => 'full_time',
                'description' => 'We are looking for a skilled software developer proficient in PHP, Laravel, and MySQL. The ideal candidate should have 2+ years of experience in web development.',
                'requirements' => 'PHP, Laravel, MySQL, JavaScript, Git, 2+ years experience',
                'department' => 'IT',
                'location' => 'Karachi',
                'status' => 'active',
                'posted_by' => $posterId,
            ],
            [
                'title' => 'UI/UX Designer',
                'job_type' => 'full_time',
                'description' => 'Seeking a creative UI/UX designer to design user-friendly interfaces for web and mobile applications.',
                'requirements' => 'Figma, Adobe XD, HTML/CSS, Portfolio required, 1+ years experience',
                'department' => 'Design',
                'location' => 'Karachi',
                'status' => 'active',
                'posted_by' => $posterId,
            ],
            [
                'title' => 'Project Manager',
                'job_type' => 'full_time',
                'description' => 'Experienced project manager needed to oversee software development projects and coordinate with cross-functional teams.',
                'requirements' => 'PMP certification, Agile/Scrum, 5+ years experience, Leadership skills',
                'department' => 'Management',
                'location' => 'Karachi',
                'status' => 'active',
                'posted_by' => $posterId,
            ],
            [
                'title' => 'Quality Assurance Engineer',
                'job_type' => 'full_time',
                'description' => 'QA engineer to perform manual and automated testing of web applications.',
                'requirements' => 'Selenium, Manual Testing, Test case writing, 2+ years experience',
                'department' => 'QA',
                'location' => 'Karachi',
                'status' => 'active',
                'posted_by' => $posterId,
            ],
            [
                'title' => 'DevOps Engineer',
                'job_type' => 'full_time',
                'description' => 'DevOps engineer to manage CI/CD pipelines, cloud infrastructure, and deployment processes.',
                'requirements' => 'Docker, Kubernetes, AWS, Jenkins, Linux, 3+ years experience',
                'department' => 'IT',
                'location' => 'Karachi',
                'status' => 'active',
                'posted_by' => $posterId,
            ],
        ];

        foreach ($jobs as $job) {
            JobPosition::create($job);
        }
    }
}
