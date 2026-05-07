<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Models\Notification;
use Carbon\Carbon;

class CheckOverdueProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'projects:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for projects that have exceeded their due date and notify the project manager';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        
        // Find projects that are active/on_hold/planning and past their due date
        $overdueProjects = Project::whereIn('status', ['active', 'on_hold', 'planning'])
            ->where('end_date', '<', $today)
            ->with(['teamMembers' => function($q) {
                $q->where('project_team_members.role', 'manager');
            }])
            ->get();

        if ($overdueProjects->isEmpty()) {
            $this->info('No overdue projects found today.');
            return;
        }

        $this->info('Found ' . $overdueProjects->count() . ' overdue projects. Sending notifications to managers...');

        foreach ($overdueProjects as $project) {
            $notifiedUserIds = [];

            // 1. Notify anyone explicitly assigned as 'manager' in the project team
            foreach ($project->teamMembers as $manager) {
                Notification::notifyProjectOverdue($manager->id, $project);
                $notifiedUserIds[] = $manager->id;
                $this->line("Notified assigned Manager: {$manager->name} about project: {$project->name}");
            }

            // 2. Notify the creator of the project (if they haven't been notified yet)
            if (!in_array($project->created_by, $notifiedUserIds)) {
                Notification::notifyProjectOverdue($project->created_by, $project);
                $this->line("Notified Project Creator (ID: {$project->created_by}) about project: {$project->name}");
            }
        }

        $this->info('Overdue project notifications sent to managers successfully.');
    }
}
