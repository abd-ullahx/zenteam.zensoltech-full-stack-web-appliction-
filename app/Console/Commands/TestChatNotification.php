<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Project;
use App\Models\ProjectTeamMember;
use App\Models\Notification;
use Illuminate\Console\Command;

class TestChatNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-chat-notification {projectId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test chat notification from employee to manager';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $projectId = $this->argument('projectId');
        
        // Get manager and employee
        $manager = User::where('role', 'manager')->first();
        $employee = User::where('role', 'employee')->first();
        
        if (!$manager) {
            $this->error('No manager user found');
            return 1;
        }
        
        if (!$employee) {
            $this->error('No employee user found');
            return 1;
        }
        
        // Check if project exists
        $project = Project::find($projectId);
        if (!$project) {
            $this->error("Project {$projectId} not found");
            return 1;
        }
        
        // Verify manager is in team members (after our fix)
        $managerInTeam = ProjectTeamMember::where('project_id', $projectId)
            ->where('user_id', $manager->id)
            ->exists();
            
        $this->info("Manager in team members: " . ($managerInTeam ? 'YES' : 'NO'));
        
        // Verify employee is in team members
        $employeeInTeam = ProjectTeamMember::where('project_id', $projectId)
            ->where('user_id', $employee->id)
            ->exists();
            
        $this->info("Employee in team members: " . ($employeeInTeam ? 'YES' : 'NO'));
        
        // Simulate employee sending chat message
        $notification = Notification::createNotification(
            $manager->id,
            'New message from ' . $employee->name,
            'This is a test chat message from employee to manager.',
            'chat',
            [
                'project_id' => $projectId,
                'project_name' => $project->name,
                'sender_name' => $employee->name,
                'sender_id' => $employee->id,
                'message_id' => 999 // Simulated message ID
            ]
        );
        
        $this->info("Chat notification created for manager: {$manager->name}");
        $this->info("Notification ID: {$notification->id}");
        $this->info("Project: {$project->name} (ID: {$projectId})");
        
        return 0;
    }
}
