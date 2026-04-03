<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\JobPosition;
use App\Models\JobApplication;
use App\Services\ConversionService;
use Carbon\Carbon;

class TestEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Usage: php artisan db:seed --class=TestEmployeeSeeder --user-id=5
     */
    public function run(): void
    {
        // Get user ID interactively
        $userId = $this->command->ask('Enter the candidate User ID to convert');
        
        if (!$userId) {
            $this->command->error('User ID is required');
            return;
        }
        
        // Find the candidate
        $candidate = User::where('id', $userId)->where('role', 'candidate')->first();
        
        if (!$candidate) {
            $this->command->error("No candidate found with ID: {$userId}");
            return;
        }
        
        $this->command->info("Converting candidate: {$candidate->name} (ID: {$candidate->id})");
        
        // Check if already has an application
        $application = JobApplication::where('candidate_id', $candidate->id)->first();
        
        if (!$application) {
            // Create a test job position
            $jobPosition = JobPosition::firstOrCreate(
                ['title' => 'Software Developer'],
                [
                    'department' => 'IT',
                    'location' => 'Islamabad',
                    'job_type' => 'full_time',
                    'description' => 'Test position for employee conversion',
                    'requirements' => 'PHP, Laravel, MySQL',
                    'status' => 'open',
                    'posted_by' => 1,
                ]
            );
            
            // Create job application
            $application = JobApplication::create([
                'candidate_id' => $candidate->id,
                'job_position_id' => $jobPosition->id,
                'status' => 'selected',
                'applied_at' => Carbon::now()->subDays(7),
            ]);
            
            $this->command->info("Created job application for position: {$jobPosition->title}");
        } else {
            // Update status to allow conversion
            $application->update(['status' => 'selected']);
            $this->command->info("Updated existing application status to: selected");
        }
        
        // Check if candidate has profile with gender
        if (!$candidate->candidateProfile || !$candidate->candidateProfile->gender) {
            $this->command->warn("Candidate profile or gender not found. Creating default profile...");
            
            \App\Models\CandidateProfile::firstOrCreate(
                ['user_id' => $candidate->id],
                [
                    'gender' => 'male', // Default gender for ID generation
                    'cnic' => '12345-1234567-8',
                    'date_of_birth' => '1990-01-01',
                    'nationality' => 'Pakistani',
                    'permanent_address' => 'Test Address',
                    'education' => 'Bachelors',
                    'skills' => 'PHP, Laravel',
                ]
            );
        }
        
        // Convert candidate to employee
        try {
            $conversionService = app(ConversionService::class);
            $employee = $conversionService->convertCandidateToEmployee($candidate, $application);
            
            $this->command->info("✓ Successfully converted to employee!");
            $this->command->info("  Employee ID: {$employee->employeeProfile->employee_id}");
            $this->command->info("  Department: {$employee->employeeProfile->department}");
            $this->command->info("  Position: {$employee->employeeProfile->position}");
            $this->command->info("  Hire Date: {$employee->employeeProfile->hire_date}");
            
        } catch (\Exception $e) {
            $this->command->error("Conversion failed: " . $e->getMessage());
        }
    }
}
