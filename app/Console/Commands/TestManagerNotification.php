<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Console\Command;

class TestManagerNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-manager-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test notification for project manager';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::where('role', 'manager')->first();
        
        if (!$user) {
            $this->error('No project manager user found');
            return 1;
        }

        Notification::createNotification(
            $user->id,
            'Test Notification',
            'This is a test notification to verify the manager notification system is working properly.',
            'info',
            ['test' => true, 'timestamp' => now()]
        );

        $this->info("Test notification created for manager: {$user->name} (ID: {$user->id})");
        return 0;
    }
}
