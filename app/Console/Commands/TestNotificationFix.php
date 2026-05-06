<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Console\Command;

class TestNotificationFix extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-notification-fix';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the notification fix for duplicate prevention';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing notification duplicate prevention fix...');
        
        // Get manager user
        $manager = User::where('role', 'manager')->first();
        $employee = User::where('role', 'employee')->first();
        
        if (!$manager || !$employee) {
            $this->error('Required users not found');
            return 1;
        }
        
        // Create multiple chat notifications for same message
        $messageId = 12345;
        $projectName = 'Test Project';
        
        // First notification
        $notification1 = Notification::createNotification(
            $manager->id,
            'New message from ' . $employee->name,
            'Test message 1 - should show notification',
            'chat',
            [
                'project_id' => 9,
                'project_name' => $projectName,
                'sender_name' => $employee->name,
                'sender_id' => $employee->id,
                'message_id' => $messageId
            ]
        );
        
        // Second notification for same message (should be suppressed)
        $notification2 = Notification::createNotification(
            $manager->id,
            'New message from ' . $employee->name,
            'Test message 2 - should be suppressed as duplicate',
            'chat',
            [
                'project_id' => 9,
                'project_name' => $projectName,
                'sender_name' => $employee->name,
                'sender_id' => $employee->id,
                'message_id' => $messageId
            ]
        );
        
        $this->info("Created test notifications:");
        $this->info("- Notification 1 ID: {$notification1->id}");
        $this->info("- Notification 2 ID: {$notification2->id}");
        $this->info("- Both use same message_id: {$messageId}");
        $this->info("Test in browser to verify duplicate prevention works");
        
        return 0;
    }
}
