<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\ProjectAttachment;
use App\Models\ProjectTeamMember;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ChatApiController extends Controller
{
    /**
     * Get list of projects (chats) the user has access to.
     */
    public function getProjects(Request $request)
    {
        $user = $request->user();

        // Admin & HR can access all active projects, Managers and Employees have specific access
        if (in_array($user->role, ['admin', 'hr'])) {
            $projectsQuery = Project::query();
        } elseif ($user->role === 'manager') {
            $projectsQuery = Project::where('created_by', $user->id)
                ->orWhereHas('teamMembers', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                });
        } else {
            // employee
            $projectsQuery = Project::whereHas('teamMembers', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }

        $projects = $projectsQuery->with(['createdBy:id,name,role'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($project) {
                // Get the latest message for the chat preview
                $latestMessage = ProjectUpdate::where('project_id', $project->id)
                    ->with('user:id,name')
                    ->latest()
                    ->first();

                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'status' => $project->status,
                    'created_by' => $project->created_by,
                    'created_by_name' => $project->createdBy->name ?? 'System',
                    'last_message' => $latestMessage ? $latestMessage->message : 'No messages yet.',
                    'last_message_sender' => $latestMessage ? $latestMessage->user->name : null,
                    'last_message_time' => $latestMessage ? $latestMessage->created_at->toISOString() : null,
                    'last_message_time_formatted' => $latestMessage ? $latestMessage->created_at->timezone('Asia/Karachi')->format('g:i A') : null,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Projects retrieved successfully',
            'data' => $projects
        ], 200);
    }

    /**
     * Get all messages for a specific project.
     */
    public function getMessages(Request $request, $projectId)
    {
        $user = $request->user();

        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have access to this project\'s chat.'
            ], 403);
        }

        $messages = ProjectUpdate::where('project_id', $projectId)
            ->with(['user:id,name,role,profile_photo', 'attachments'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'user_id' => $message->user_id,
                    'sender_name' => $message->user->name ?? 'Deleted User',
                    'sender_role' => $message->user->role ?? 'employee',
                    'sender_photo_url' => $message->user ? $message->user->profile_photo_url : asset('images/default-avatar.png'),
                    'message' => $message->message,
                    'created_at' => $message->created_at->toISOString(),
                    'formatted_time' => $message->created_at->timezone('Asia/Karachi')->format('M d, g:i A'),
                    'attachments' => $message->attachments->map(function ($attachment) {
                        return [
                            'id' => $attachment->id,
                            'filename' => $attachment->original_filename,
                            'file_size' => $attachment->file_size,
                            'mime_type' => $attachment->mime_type,
                            'download_url' => route('project.attachment.download', $attachment->id),
                            'is_image' => str_starts_with($attachment->mime_type, 'image/'),
                        ];
                    }),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Messages retrieved successfully',
            'data' => $messages
        ], 200);
    }

    /**
     * Send a new message.
     */
    public function sendMessage(Request $request, $projectId)
    {
        $user = $request->user();

        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have access to this project\'s chat.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create the message
        $projectUpdate = ProjectUpdate::create([
            'project_id' => $projectId,
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        $project = Project::find($projectId);

        // Notify other team members
        $teamMembers = ProjectTeamMember::where('project_id', $projectId)
            ->where('user_id', '!=', $user->id)
            ->pluck('user_id');

        foreach ($teamMembers as $memberId) {
            Notification::create([
                'user_id' => $memberId,
                'title' => 'New message from ' . $user->name,
                'message' => $request->message,
                'type' => 'chat',
                'data' => [
                    'project_id' => $projectId,
                    'project_name' => $project->name,
                    'sender_name' => $user->name,
                    'sender_id' => $user->id,
                    'message_id' => $projectUpdate->id
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => [
                'id' => $projectUpdate->id,
                'user_id' => $projectUpdate->user_id,
                'sender_name' => $user->name,
                'sender_role' => $user->role,
                'sender_photo_url' => $user->profile_photo_url,
                'message' => $projectUpdate->message,
                'created_at' => $projectUpdate->created_at->toISOString(),
                'formatted_time' => $projectUpdate->created_at->timezone('Asia/Karachi')->format('M d, g:i A'),
                'attachments' => []
            ]
        ], 201);
    }

    /**
     * Upload file attachment.
     */
    public function uploadAttachment(Request $request, $projectId)
    {
        $user = $request->user();

        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have access to this project\'s chat.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:10240', // Max 10MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('project-attachments/' . $projectId, $filename, 'public');

            $attachment = ProjectAttachment::create([
                'project_id' => $projectId,
                'user_id' => $user->id,
                'uploaded_by' => $user->id,
                'filename' => $filename,
                'original_filename' => $originalName,
                'file_path' => $path,
                'file_size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            // Create system message for attachment
            $attachmentMessage = ProjectUpdate::create([
                'project_id' => $projectId,
                'user_id' => $user->id,
                'message' => "Shared a file: {$originalName}",
            ]);

            $attachment->message_id = $attachmentMessage->id;
            $attachment->save();

            return response()->json([
                'success' => true,
                'message' => 'Attachment uploaded successfully',
                'data' => [
                    'id' => $attachmentMessage->id,
                    'user_id' => $user->id,
                    'sender_name' => $user->name,
                    'sender_role' => $user->role,
                    'sender_photo_url' => $user->profile_photo_url,
                    'message' => $attachmentMessage->message,
                    'created_at' => $attachmentMessage->created_at->toISOString(),
                    'formatted_time' => $attachmentMessage->created_at->timezone('Asia/Karachi')->format('M d, g:i A'),
                    'attachments' => [
                        [
                            'id' => $attachment->id,
                            'filename' => $attachment->original_filename,
                            'file_size' => $attachment->file_size,
                            'mime_type' => $attachment->mime_type,
                            'download_url' => route('project.attachment.download', $attachment->id),
                            'is_image' => str_starts_with($attachment->mime_type, 'image/'),
                        ]
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload attachment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if user has access to a project.
     */
    private function canAccessProject($user, $projectId)
    {
        if (in_array($user->role, ['admin', 'hr'])) {
            return true;
        }

        if ($user->role === 'manager') {
            $isCreator = Project::where('id', $projectId)
                ->where('created_by', $user->id)
                ->exists();

            if ($isCreator) {
                return true;
            }
        }

        return ProjectTeamMember::where('project_id', $projectId)
            ->where('user_id', $user->id)
            ->exists();
    }
}
