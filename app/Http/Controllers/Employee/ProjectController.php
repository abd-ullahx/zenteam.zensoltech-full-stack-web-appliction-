<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\ProjectAttachment;
use App\Events\ProjectUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Show user's assigned projects with stats
     */
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        try {
            // Get user's assigned projects through the relationship
            $projects = $user->projects()
                ->with(['createdBy'])
                ->orderBy('projects.created_at', 'desc')
                ->get();
            
            // Get project stats
            $total = $projects->count();
            $active = $projects->where('status', 'active')->count() + $projects->where('status', 'in_progress')->count();
            $completed = $projects->where('status', 'completed')->count();
            
            // Calculate average progress based on tasks
            $avgProgress = 0;
            if ($projects->count() > 0) {
                $totalProgress = 0;
                foreach ($projects as $project) {
                    $totalTasks = $project->tasks()->count();
                    if ($totalTasks > 0) {
                        $completedTasks = $project->tasks()->where('status', 'completed')->count();
                        $totalProgress += ($completedTasks / $totalTasks) * 100;
                    }
                }
                $avgProgress = round($totalProgress / $projects->count());
            }
            
            $projectStats = [
                'total' => $total,
                'active' => $active,
                'completed' => $completed,
                'avg_progress' => $avgProgress,
            ];
        } catch (\Exception $e) {
            // If query fails, use static data and log the error
            \Log::error('Project query failed: ' . $e->getMessage());
            $projectStats = [
                'total' => 0,
                'active' => 0,
                'completed' => 0,
                'avg_progress' => 0,
            ];
            $projects = collect([]);
        }
        
        return view('employee.projects', compact('projectStats', 'projects'));
    }

    /**
     * Get project updates/messages
     */
    public function getUpdates($projectId)
    {
        $user = Auth::user();
        
        // Check if user is part of this project
        $project = Project::whereHas('teamMembers', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($projectId);

        // Load both text messages and attachments
        $messages = ProjectUpdate::where('project_id', $projectId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($update) {
                // Check if message was edited (updated_at differs from created_at by more than 1 second)
                $isEdited = $update->updated_at->diffInSeconds($update->created_at) > 1;
                
                $user = $update->user;
                $userName = $user ? $user->name : 'Unknown User';
                $userId = $user ? $user->id : $update->user_id;
                
                return [
                    'id' => $update->id,
                    'type' => 'message',
                    'user_id' => $update->user_id,
                    'message' => $update->message,
                    'user_name' => $userName,
                    'user_initials' => $this->getInitials($userName),
                    'user_color' => $this->getUserColor($userId),
                    'time' => $update->created_at->format('M d, Y \a\t g:i A'),
                    'timestamp' => $update->created_at->timestamp * 1000,
                    'is_me' => $update->user_id === Auth::id(),
                    'edited' => $isEdited
                ];
            });

        // Load attachments - only include ones that actually exist on disk
        $attachments = ProjectAttachment::where('project_id', $projectId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->filter(function($attachment) {
                // Check if file exists on disk before including
                $fullPath = storage_path('app/private/' . $attachment->file_path);
                $fullPath = str_replace('/', DIRECTORY_SEPARATOR, $fullPath);
                return file_exists($fullPath) || Storage::disk('private')->exists($attachment->file_path);
            })
            ->map(function($attachment) use ($projectId) {
                $user = $attachment->user;
                $userName = $user ? $user->name : 'Unknown User';
                $userId = $user ? $user->id : $attachment->user_id;
                
                return [
                    'id' => 'att-' . $attachment->id,  // Prefix to avoid collision with message IDs
                    'type' => 'attachment',
                    'user_id' => $attachment->user_id,
                    'message' => "Shared a file: {$attachment->original_filename}",
                    'attachment' => [
                        'id' => $attachment->id,
                        'original_filename' => $attachment->original_filename,
                        'file_size' => $attachment->file_size,
                        'mime_type' => $attachment->mime_type,
                        'project_id' => $projectId
                    ],
                    'user_name' => $userName,
                    'user_initials' => $this->getInitials($userName),
                    'user_color' => $this->getUserColor($userId),
                    'time' => $attachment->created_at->format('M d, Y \a\t g:i A'),
                    'timestamp' => $attachment->created_at->timestamp * 1000,
                    'is_me' => $attachment->user_id === Auth::id()
                ];
            });

        // Merge and sort by timestamp
        $updates = $messages->concat($attachments)
            ->sortBy('timestamp')
            ->values();

        return response()->json($updates);
    }

    /**
     * Store new project update/message
     */
    public function storeUpdate(Request $request, $projectId)
    {
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $validated = $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            $update = ProjectUpdate::create([
                'project_id' => $projectId,
                'user_id' => $user->id,
                'message' => $request->message
            ]);

            // Prepare message data for broadcast
            $messageData = [
                'id' => $update->id,
                'user_id' => $user->id,
                'message' => $update->message,
                'user_name' => $user->name,
                'user_initials' => $this->getInitials($user->name),
                'user_color' => $this->getUserColor($user->id),
                'time' => $update->created_at->format('M j, Y \a\t g:i A'),
                'timestamp' => $update->created_at->timestamp * 1000, // Convert to milliseconds for JavaScript
            ];
            
            // Broadcast the event to all connected clients with message data
            broadcast(new ProjectUpdated($project, $user, $messageData))->toOthers();

            // Load team members and create notifications
            $project->load('teamMembers');
            $project->teamMembers->where('id', '!=', $user->id)->each(function($member) use ($project, $user, $request) {
                \App\Models\Notification::notifyProjectMessage($member->id, $project, $user, $request->message);
            });

            return response()->json([
                'success' => true,
                'update' => [
                    'id' => $update->id,
                    'message' => $update->message,
                    'user_name' => $user->name,
                    'user_initials' => $this->getInitials($user->name),
                    'user_color' => $this->getUserColor($user->id),
                    'time' => $update->created_at->format('M d, Y \a\t g:i A'),
                    'timestamp' => $update->created_at->timestamp * 1000, // Convert to milliseconds for JavaScript
                    'is_me' => true
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('storeUpdate failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get user initials from name
     */
    private function getInitials($name)
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }
        return substr($initials, 0, 2);
    }

    /**
     * Upload attachments for project
     */
    public function uploadAttachments(Request $request, $projectId)
    {
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $request->validate([
                'files' => 'required|array|max:5',
                'files.*' => 'file|max:10240|mimes:jpeg,jpg,png,gif,pdf,doc,docx,xls,xlsx,txt,zip,rar'
            ]);

            $attachments = [];
            
            // Ensure directory exists
            $directory = 'project-attachments/' . $projectId;
            $fullDir = storage_path('app/private/' . $directory);
            if (!file_exists($fullDir)) {
                mkdir($fullDir, 0755, true);
                \Log::info('Created directory', ['path' => $fullDir]);
            }
            
            foreach ($request->file('files') as $file) {
                if ($file->isValid()) {
                    // Generate unique filename
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $originalFilename = $file->getClientOriginalName();
                    
                    \Log::info('Attempting to store file', [
                        'project_id' => $projectId,
                        'filename' => $filename,
                        'original' => $originalFilename,
                        'size' => $file->getSize(),
                        'disk' => 'private',
                        'storage_path' => storage_path('app/private'),
                        'directory' => $directory
                    ]);
                    
                    // Store file in private storage
                    $path = $file->storeAs($directory, $filename, 'private');
                    
                    \Log::info('Store result', [
                        'path' => $path,
                        'path_bool' => $path ? 'truthy' : 'falsy'
                    ]);
                    
                    // Fallback: if storeAs fails, try manual move
                    if (!$path) {
                        \Log::warning('storeAs failed, attempting manual file move');
                        $targetPath = $fullDir . '/' . $filename;
                        $tempPath = $file->getRealPath();
                        
                        \Log::info('Manual move attempt', [
                            'from' => $tempPath,
                            'to' => $targetPath,
                            'temp_exists' => file_exists($tempPath)
                        ]);
                        
                        if (@copy($tempPath, $targetPath)) {
                            $path = $directory . '/' . $filename;
                            \Log::info('Manual copy succeeded', ['path' => $path]);
                        } else {
                            \Log::error('Manual copy failed', ['error' => error_get_last()]);
                            throw new \Exception('Failed to store file: both storeAs and manual copy failed');
                        }
                    }
                    
                    // Verify file was actually stored
                    $fullPath = storage_path('app/private/' . $path);
                    // Normalize path for Windows
                    $fullPath = str_replace('/', DIRECTORY_SEPARATOR, $fullPath);
                    $exists = file_exists($fullPath);
                    
                    \Log::info('File storage verification', [
                        'full_path' => $fullPath,
                        'exists' => $exists,
                        'size_on_disk' => $exists ? filesize($fullPath) : 0,
                        'is_readable' => $exists ? is_readable($fullPath) : false
                    ]);
                    
                    if (!$exists) {
                        \Log::error('File was not saved to disk', ['path' => $fullPath]);
                        throw new \Exception('File storage failed: file not found on disk after store');
                    }
                    
                    // Create attachment record
                    $attachment = ProjectAttachment::create([
                        'project_id' => $projectId,
                        'user_id' => $user->id,
                        'uploaded_by' => $user->id,
                        'filename' => $filename,
                        'original_filename' => $originalFilename,
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'description' => null
                    ]);
                    
                    \Log::info('Attachment record created', ['attachment_id' => $attachment->id, 'path' => $path]);
                    
                    $attachments[] = [
                        'id' => $attachment->id,
                        'original_filename' => $attachment->original_filename,
                        'file_size' => $attachment->file_size,
                        'mime_type' => $attachment->mime_type
                    ];
                    
                    // Create notification for attachment upload
                    $project->load('teamMembers');
                    $project->teamMembers->where('id', '!=', $user->id)->each(function($member) use ($project, $user, $originalFilename) {
                        \App\Models\Notification::notifyProjectAttachment($member->id, $project, $user, $originalFilename);
                    });
                    
                    // Only broadcast attachment if file actually exists on disk
                    $attachmentFullPath = storage_path('app/private/' . $attachment->file_path);
                    $attachmentFullPath = str_replace('/', DIRECTORY_SEPARATOR, $attachmentFullPath);
                    if (file_exists($attachmentFullPath) || Storage::disk('private')->exists($attachment->file_path)) {
                        // Broadcast attachment via WebSocket for real-time display
                        $attachmentData = [
                            'id' => 'att-' . $attachment->id,  // Prefix to avoid collision with message IDs
                            'type' => 'attachment',
                            'user_id' => $user->id,
                            'message' => "Shared a file: {$attachment->original_filename}",
                            'attachment' => [
                                'id' => $attachment->id,
                                'original_filename' => $attachment->original_filename,
                                'file_size' => $attachment->file_size,
                                'mime_type' => $attachment->mime_type,
                                'project_id' => $projectId
                            ],
                            'user_name' => $user->name,
                            'user_initials' => $this->getInitials($user->name),
                            'user_color' => $this->getUserColor($user->id),
                            'time' => $attachment->created_at->format('M j, Y \a\t g:i A'),
                            'timestamp' => $attachment->created_at->timestamp * 1000,
                            'is_me' => true
                        ];
                        
                        broadcast(new ProjectUpdated($project, $user, $attachmentData))->toOthers();
                    }
                }
            }

            return response()->json([
                'success' => true,
                'attachments' => $attachments
            ]);
        } catch (\Exception $e) {
            \Log::error('uploadAttachments failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Failed to upload attachments'], 500);
        }
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($projectId, $attachmentId)
    {
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $attachment = ProjectAttachment::where('project_id', $projectId)
                ->where('id', $attachmentId)
                ->firstOrFail();

            $fullPath = storage_path('app/private/' . $attachment->file_path);
            // Normalize path for Windows
            $fullPath = str_replace('/', DIRECTORY_SEPARATOR, $fullPath);
            $storageExists = Storage::disk('private')->exists($attachment->file_path);
            $nativeExists = file_exists($fullPath);

            // Check if file exists (try both methods for Windows compatibility)
            if (!$storageExists && !$nativeExists) {
                // Return professional HTML error response
                return response()->view('errors.file-not-found', [
                    'filename' => $attachment->original_filename,
                    'project_name' => $project->name,
                    'error_message' => 'The attachment file is no longer available'
                ], 404);
            }

            // Use Laravel's response method for proper download handling
            $mimeType = $attachment->mime_type ?: 'application/octet-stream';
            
            if ($nativeExists) {
                return response()->download($fullPath, $attachment->original_filename, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'attachment; filename="' . $attachment->original_filename . '"'
                ]);
            }

            // Fallback to Laravel Storage
            return Storage::disk('private')->download($attachment->file_path, $attachment->original_filename);
        } catch (\Exception $e) {
            // Return professional HTML error response
            return response()->view('errors.file-not-found', [
                'filename' => 'Unknown File',
                'project_name' => 'Unknown Project',
                'error_message' => 'The attachment file is no longer available'
            ], 404);
        }
    }

    /**
     * Update message
     */
    public function updateMessage(Request $request, $projectId, $updateId)
    {
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $update = ProjectUpdate::where('project_id', $projectId)
                ->where('id', $updateId)
                ->where('user_id', $user->id) // Only allow editing own messages
                ->firstOrFail();

            $validated = $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            $update->update([
                'message' => $request->message
            ]);

            // Broadcast the update
            $messageData = [
                'id' => $update->id,
                'user_id' => $user->id,
                'message' => $update->message,
                'user_name' => $user->name,
                'user_initials' => $this->getInitials($user->name),
                'user_color' => $this->getUserColor($user->id),
                'time' => $update->created_at->format('M j, Y \a\t g:i A'),
                'timestamp' => $update->created_at->timestamp * 1000,
                'is_me' => true,
                'edited' => true
            ];
            
            broadcast(new ProjectUpdated($project, $user, $messageData))->toOthers();

            return response()->json([
                'success' => true,
                'message' => 'Message updated successfully',
                'updated_message' => [
                    'id' => $update->id,
                    'message' => $update->message,
                    'edited' => true
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('updateMessage failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Failed to update message'], 500);
        }
    }

    /**
     * Delete message
     */
    public function deleteMessage($projectId, $updateId)
    {
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $update = ProjectUpdate::where('project_id', $projectId)
                ->where('id', $updateId)
                ->where('user_id', $user->id) // Only allow deleting own messages
                ->firstOrFail();

            $update->delete();

            // Broadcast the deletion
            $messageData = [
                'id' => $updateId,
                'user_id' => $user->id,
                'deleted' => true
            ];
            
            \Log::info('Broadcasting deletion event', [
                'project_id' => $projectId,
                'message_id' => $updateId,
                'user_id' => $user->id,
                'message_data' => $messageData
            ]);
            
            broadcast(new ProjectUpdated($project, $user, $messageData))->toOthers();

            return response()->json([
                'success' => true,
                'message' => 'Message deleted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('deleteMessage failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Failed to delete message'], 500);
        }
    }

    /**
     * Delete attachment
     */
    public function deleteAttachment($projectId, $attachmentId)
    {
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $attachment = ProjectAttachment::where('project_id', $projectId)
                ->where('id', $attachmentId)
                ->where('user_id', $user->id) // Only allow deleting own attachments
                ->first();

            // If attachment doesn't exist, it might have been already deleted
            if (!$attachment) {
                return response()->json([
                    'success' => true,
                    'message' => 'Attachment already deleted'
                ]);
            }

            // Delete file from storage
            if (Storage::disk('private')->exists($attachment->file_path)) {
                Storage::disk('private')->delete($attachment->file_path);
            }

            $attachment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Attachment deleted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('deleteAttachment failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Failed to delete attachment'], 500);
        }
    }

    /**
     * Get consistent color for user
     */
    private function getUserColor($userId)
    {
        $colors = ['#1E40AF', '#9333EA', '#059669', '#DC2626', '#D97706', '#2563EB'];
        return $colors[$userId % count($colors)];
    }
}
