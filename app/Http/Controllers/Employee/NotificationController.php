<?php

namespace App\Http\Controllers\Employee;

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
        return view('employee.notifications');
    }
    
    /**
     * Get all notifications for the authenticated user (dropdown - limited)
     */
    public function index()
    {
        $user = Auth::user();
        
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
            ? Notification::where('user_id', $user->id)->unread()->count()
            : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }
    
    /**
     * Get unread notification count
     */
    public function unreadCount()
    {
        $user = Auth::user();
        
        $hasIsRead = Schema::hasColumn('notifications', 'is_read');
        
        $count = $hasIsRead 
            ? Notification::where('user_id', $user->id)->unread()->count()
            : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
        
        return response()->json([
            'count' => $count,
        ]);
    }
    
    /**
     * Mark a single notification as read
     */
    public function markAsRead(Request $request, $notificationId)
    {
        $user = Auth::user();
        
        try {
            $notification = Notification::where('user_id', $user->id)
                ->where('id', $notificationId)
                ->firstOrFail();
            
            $notification->markAsRead();
            
            $unreadCount = Schema::hasColumn('notifications', 'is_read') 
                ? Notification::where('user_id', $user->id)->unread()->count()
                : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
            
            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount,
            ]);
        } catch (\Exception $e) {
            \Log::error('Mark as read failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'notification_id' => $notificationId,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        try {
            $hasIsRead = Schema::hasColumn('notifications', 'is_read');
            
            // Build the query for unread notifications
            $query = Notification::where('user_id', $user->id);
            
            if ($hasIsRead) {
                $query->where(function($q) {
                    $q->whereNull('read_at')
                      ->orWhere('is_read', false);
                });
            } else {
                $query->whereNull('read_at');
            }
            
            // Build update data
            $updateData = ['read_at' => now()];
            if ($hasIsRead) {
                $updateData['is_read'] = true;
            }
            
            $affected = $query->update($updateData);
            
            return response()->json([
                'success' => true,
                'message' => $affected . ' notifications marked as read',
                'unread_count' => 0,
            ]);
        } catch (\Exception $e) {
            \Log::error('Mark all as read failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Get paginated notifications for the full page
     */
    public function getAll(Request $request)
    {
        $user = Auth::user();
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
                'requires_action' => $this->requiresAction($notification),
            ];
        });
        
        $totalCount = Notification::where('user_id', $user->id)->count();
        
        $unreadCount = $hasIsRead 
            ? Notification::where('user_id', $user->id)->unread()->count()
            : Notification::where('user_id', $user->id)->whereNull('read_at')->count();
        
        $readCount = $totalCount - $unreadCount;
        
        // Count notifications requiring action (unread leave, task, attendance related)
        $actionNeededCount = Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->where(function($query) {
                $query->where('type', 'leave')
                      ->orWhere('type', 'task')
                      ->orWhere('type', 'attendance')
                      ->orWhere('type', 'action');
            })
            ->count();
        
        return response()->json([
            'notifications' => $formattedNotifications,
            'total_count' => $totalCount,
            'unread_count' => $unreadCount,
            'read_count' => $readCount,
            'action_needed_count' => $actionNeededCount,
            'pagination' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ],
        ]);
    }
    
    /**
     * Get notifications list for API endpoint
     */
    public function getNotifications(Request $request)
    {
        $user = Auth::user();
        $limit = $request->get('limit', 50);
        
        $hasIsRead = Schema::hasColumn('notifications', 'is_read');
        
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($notification) use ($hasIsRead) {
                $data = is_array($notification->data) ? $notification->data : (json_decode($notification->data, true) ?: []);

                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'is_read' => $hasIsRead ? $notification->is_read : ($notification->read_at !== null),
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'data' => $data,
                ];
            });

        $unreadCount = $hasIsRead
            ? Notification::where('user_id', $user->id)->unread()->count()
            : Notification::where('user_id', $user->id)->whereNull('read_at')->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }
    
    /**
     * Check if notification requires user action
     */
    private function requiresAction($notification)
    {
        $actionTypes = ['leave', 'task', 'attendance', 'action', 'warning'];
        $isUnread = $notification->read_at === null && 
                    (!Schema::hasColumn('notifications', 'is_read') || !$notification->is_read);
        
        return $isUnread && in_array($notification->type, $actionTypes);
    }
}
