<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\ProjectUpdate;

class ProjectMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $projectUpdate;
    public $projectName;
    public $senderName;
    public $senderRole;

    /**
     * Create a new event instance.
     */
    public function __construct(ProjectUpdate $projectUpdate, string $projectName, string $senderName, string $senderRole)
    {
        $this->projectUpdate = $projectUpdate;
        $this->projectName = $projectName;
        $this->senderName = $senderName;
        $this->senderRole = $senderRole;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('project.' . $this->projectUpdate->project_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->projectUpdate->id,
            'project_id' => $this->projectUpdate->project_id,
            'user_id' => $this->projectUpdate->user_id,
            'message' => $this->projectUpdate->message,
            'created_at' => $this->projectUpdate->created_at->toISOString(),
            'project_name' => $this->projectName,
            'sender_name' => $this->senderName,
            'sender_role' => $this->senderRole,
            'formatted_time' => $this->projectUpdate->created_at->format('M d, Y h:i A'),
            'attachments' => $this->projectUpdate->attachments->map(function ($attachment) {
                return [
                    'id' => $attachment->id,
                    'filename' => $attachment->original_filename,
                    'file_size' => $attachment->file_size,
                    'mime_type' => $attachment->mime_type,
                    'download_url' => route('project.attachment.download', $attachment->id),
                    'is_image' => str_starts_with($attachment->mime_type, 'image/'),
                ];
            })->toArray(),
        ];
    }
}
