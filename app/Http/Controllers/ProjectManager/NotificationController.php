<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    /**
     * Show full notifications page
     */
    public function show()
    {
        return view('Project_Manager.notifications');
    }
    
    /**
     * Get all notifications for the authenticated user
     */
    public function index()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $hasIsRead = Schema::hasColumn('notifications', 'is_read');
            
            $notifications = Notification::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(50)
                ->get()
                ->map(function ($notification) use ($hasIsRead) {
                    return [
                        'id' => $notification->id,
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'type' => $notification->type,
                        'is_read' => $hasIsRead ? $notification->is_read : ($notification->read_at !== null),
                        'read_at' => $notification->read_at,
                        'created_at' => $notification->created_at->diffForHumans(),
                        'data' => $notification->data,
                    ];
                });
            
            $unreadCount = $hasIsRead 
                ? Notification::where('user_id', $user->id)->where('is_read', false)->count()
                : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
            
            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount,
            ]);
        } catch (\Exception $e) {
            \Log::error('Notification fetch error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch notifications',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get paginated notifications for the full page
     */
    public function getAll(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $perPage = $request->get('per_page', 15);
            $hasIsRead = Schema::hasColumn('notifications', 'is_read');
            
            $notifications = Notification::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
            
            $formattedNotifications = $notifications->map(function ($notification) use ($hasIsRead) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'is_read' => $hasIsRead ? $notification->is_read : ($notification->read_at !== null),
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'data' => $notification->data,
                ];
            });
            
            $unreadCount = $hasIsRead 
                ? Notification::where('user_id', $user->id)->where('is_read', false)->count()
                : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
            
            return response()->json([
                'notifications' => $formattedNotifications,
                'unread_count' => $unreadCount,
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'total' => $notifications->total(),
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('Notification getAll error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch notifications',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead(Notification $notification)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            // Verify the notification belongs to the authenticated user
            if ($notification->user_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            
            $hasIsRead = Schema::hasColumn('notifications', 'is_read');
            
            if ($hasIsRead) {
                $notification->update(['is_read' => true, 'read_at' => now()]);
            } else {
                $notification->update(['read_at' => now()]);
            }
            
            $unreadCount = $hasIsRead 
                ? Notification::where('user_id', $user->id)->where('is_read', false)->count()
                : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
            
            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            \Log::error('Mark as read error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to mark notification as read',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $hasIsRead = Schema::hasColumn('notifications', 'is_read');
            
            $updateData = ['read_at' => now()];
            if ($hasIsRead) {
                $updateData['is_read'] = true;
            }

            if ($hasIsRead) {
                Notification::where('user_id', $user->id)
                    ->where('is_read', false)
                    ->update($updateData);
            } else {
                Notification::where('user_id', $user->id)
                    ->whereNull('read_at')
                    ->update($updateData);
            }
            
            return response()->json([
                'success' => true,
                'unread_count' => 0
            ]);
        } catch (\Exception $e) {
            \Log::error('Mark all as read error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to mark all notifications as read',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
