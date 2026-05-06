<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Console\Command;

class TestCompleteFlow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-complete-flow';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test complete notification flow with persistence';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing complete notification flow with persistence...');
        
        // Get manager user
        $manager = User::where('role', 'manager')->first();
        
        if (!$manager) {
            $this->error('No manager user found');
            return 1;
        }
        
        // Create a test chat notification with unique message_id
        $messageId = 'test-flow-' . time();
        
        $notification = Notification::createNotification(
            $manager->id,
            'Test Complete Flow',
            'This is a test to verify notification persistence across page refreshes. Message ID: ' . $messageId,
            'chat',
            [
                'project_id' => 9,
                'project_name' => 'Test Project',
                'sender_name' => 'Test Employee',
                'sender_id' => 999,
                'message_id' => $messageId
            ]
        );
        
        $this->info("Created test notification:");
        $this->info("- Notification ID: {$notification->id}");
        $this->info("- Message ID: {$messageId}");
        $this->info("- Manager: {$manager->name}");
        $this->info("");
        $this->info("TEST INSTRUCTIONS:");
        $this->info("1. Open manager dashboard in browser");
        $this->info("2. Check if notification appears");
        $this->info("3. Open project chat modal");
        $this->info("4. Close modal");
        $this->info("5. Refresh page");
        $this->info("6. Notification should NOT appear (message already viewed)");
        $this->info("");
        $this->info("Expected behavior: No duplicate notification after page refresh");
        
        return 0;
    }
}
