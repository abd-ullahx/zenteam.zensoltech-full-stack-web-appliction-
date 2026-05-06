<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Project;
use App\Models\ProjectTeamMember;
use Illuminate\Console\Command;

class AddManagersToProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-managers-to-projects';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add managers as team members to their existing projects';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Adding managers to their existing projects...');
        
        // Get all managers
        $managers = User::where('role', 'manager')->get();
        
        $totalAdded = 0;
        $totalProjects = 0;
        
        foreach ($managers as $manager) {
            // Get all projects created by this manager
            $projects = Project::where('created_by', $manager->id)->get();
            
            foreach ($projects as $project) {
                $totalProjects++;
                
                // Check if manager is already in team members
                $alreadyInTeam = ProjectTeamMember::where('project_id', $project->id)
                    ->where('user_id', $manager->id)
                    ->exists();
                
                if (!$alreadyInTeam) {
                    // Add manager as team member
                    ProjectTeamMember::create([
                        'project_id' => $project->id,
                        'user_id' => $manager->id,
                        'role' => 'manager',
                        'joined_at' => now(),
                        'added_by' => $manager->id
                    ]);
                    
                    $totalAdded++;
                    $this->info("Added manager {$manager->name} to project '{$project->name}'");
                } else {
                    $this->info("Manager {$manager->name} already in project '{$project->name}'");
                }
            }
        }
        
        $this->info("Summary:");
        $this->info("- Total projects processed: {$totalProjects}");
        $this->info("- Total managers added to teams: {$totalAdded}");
        $this->info("Fix completed! Managers will now receive chat notifications.");
        
        return 0;
    }
}
