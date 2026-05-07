<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\ProjectAttachment;
use App\Models\ProjectTeamMember;
use App\Models\Notification;
use App\Events\ProjectMessageSent;
use App\Events\ProjectTyping;
use App\Events\NotificationSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProjectChatController extends Controller
{
    /**
     * Get all messages for a project
     */
    public function getMessages($projectId)
    {
        $user = Auth::user();
        
        // Check if user has access to this project
        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $messages = ProjectUpdate::where('project_id', $projectId)
            ->with('user:id,name,role')
            ->with('attachments')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'user_id' => $message->user_id,
                    'message' => $message->message,
                    'created_at' => $message->created_at->toISOString(),
                    'formatted_time' => $message->created_at->format('M d, Y h:i A'),
                    'sender_name' => $message->user->name,
                    'sender_role' => $message->user->role,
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

        return response()->json($messages);
    }

    /**
     * Send a new message
     */
    public function sendMessage(Request $request, $projectId)
    {
        $user = Auth::user();
        
        // Check if user has access to this project
        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        // Create the message
        $projectUpdate = ProjectUpdate::create([
            'project_id' => $projectId,
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        // Get project name for broadcasting
        $project = Project::find($projectId);
        
        // Broadcast the message to all users (including sender)
        broadcast(new ProjectMessageSent(
            $projectUpdate,
            $project->name,
            $user->name,
            $user->role
        ));
        
        // Also create notifications for team members and broadcast
        // This ensures users get toast notifications even if chat modal is closed
        $teamMembers = ProjectTeamMember::where('project_id', $projectId)
            ->where('user_id', '!=', $user->id) // Don't notify sender
            ->pluck('user_id');
        
        \Log::info('Creating notifications for team members', ['count' => $teamMembers->count(), 'members' => $teamMembers->toArray()]);
            
        foreach ($teamMembers as $memberId) {
            // Create notification record
            $notification = Notification::create([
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
            
            \Log::info('Created notification for user', ['user_id' => $memberId, 'notification_id' => $notification->id]);
            
            // Broadcast to user's private channel
            broadcast(new NotificationSent($memberId, $notification));
            
            \Log::info('Broadcasted NotificationSent event', ['user_id' => $memberId, 'channel' => 'App.Models.User.' . $memberId]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => [
                'id' => $projectUpdate->id,
                'user_id' => $projectUpdate->user_id,
                'message' => $projectUpdate->message,
                'created_at' => $projectUpdate->created_at->toISOString(),
                'formatted_time' => $projectUpdate->created_at->format('M d, Y h:i A'),
                'sender_name' => $user->name,
                'sender_role' => $user->role,
            ]
        ]);
    }

    /**
     * Upload file attachment
     */
    public function uploadAttachment(Request $request, $projectId)
    {
        $user = Auth::user();
        
        // Check if user has access to this project
        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:10240', // Max 10MB
            'message_id' => 'nullable|exists:project_updates,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            // Generate unique filename
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Store file
            $path = $file->storeAs('project-attachments/' . $projectId, $filename, 'public');

            // Create attachment record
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

            // Create a message for the attachment
            $attachmentMessage = ProjectUpdate::create([
                'project_id' => $projectId,
                'user_id' => $user->id,
                'message' => "Shared a file: {$originalName}",
            ]);
            
            // Link attachment to the message
            $attachment->message_id = $attachmentMessage->id;
            $attachment->save();
            
            // Explicitly load attachments relationship for broadcasting
            $attachmentMessage->load('attachments');
            
            // Get project name for broadcasting
            $project = Project::find($projectId);
            
            // Broadcast the message with attachment info
            broadcast(new ProjectMessageSent(
                $attachmentMessage,
                $project->name,
                $user->name,
                $user->role
            ));

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'id' => $attachmentMessage->id,
                    'user_id' => $user->id,
                    'message' => $attachmentMessage->message,
                    'created_at' => $attachmentMessage->created_at->toISOString(),
                    'formatted_time' => $attachmentMessage->created_at->format('M d, Y h:i A'),
                    'sender_name' => $user->name,
                    'sender_role' => $user->role,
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
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to upload file: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($attachmentId)
    {
        $user = Auth::user();
        $attachment = ProjectAttachment::findOrFail($attachmentId);

        // Check if user has access to this project
        if (!$this->canAccessProject($user, $attachment->project_id)) {
            abort(403, 'Unauthorized');
        }

        $filePath = storage_path('app/public/' . $attachment->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath, $attachment->original_filename);
    }

    /**
     * Send typing indicator
     */
    public function sendTyping(Request $request, $projectId)
    {
        $user = Auth::user();
        
        // Check if user has access to this project
        if (!$this->canAccessProject($user, $projectId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $isTyping = $request->boolean('typing', true);

        // Broadcast typing event
        broadcast(new ProjectTyping(
            $projectId,
            $user->id,
            $user->name,
            $isTyping
        ))->toOthers();

        return response()->json(['success' => true]);
    }

/**
     * Check if user can access project
     */
    private function canAccessProject($user, $projectId)
    {
        // Debug: Log access check attempt
        \Log::info('Project access check', [
            'user_id' => $user ? $user->id : 'null',
            'user_role' => $user ? $user->role : 'null',
            'project_id' => $projectId,
            'method' => 'canAccessProject'
        ]);

        // Managers can access projects they created OR are team members of
        if ($user && $user->role === 'manager') {
            $hasAccess = Project::where('id', $projectId)
                ->where('created_by', $user->id)
                ->exists();
            
            // Also check if manager is a team member
            if (!$hasAccess) {
                $hasAccess = ProjectTeamMember::where('project_id', $projectId)
                    ->where('user_id', $user->id)
                    ->first();
            }
            
            \Log::info('Manager access check', [
                'user_id' => $user->id,
                'project_id' => $projectId,
                'has_access' => $hasAccess,
                'method' => 'manager check (creator or team member)'
            ]);
            
            return $hasAccess;
        }
        
        // Employees can access projects they are team members of
        if ($user && $user->role === 'employee') {
            $hasAccess = ProjectTeamMember::where('project_id', $projectId)
                ->where('user_id', $user->id)
                ->first();
            
            \Log::info('Employee access check', [
                'user_id' => $user->id,
                'project_id' => $projectId,
                'has_access' => $hasAccess,
                'method' => 'employee check'
            ]);
            
            return $hasAccess;
        }
        
        \Log::warning('Access denied', [
            'user_id' => $user ? $user->id : 'null',
            'user_role' => $user ? $user->role : 'null',
            'project_id' => $projectId,
            'reason' => 'User not authenticated or invalid role'
        ]);
        
        return false;
    }
}
