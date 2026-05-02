<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Zen Teams | Admin Notifications</title>
</head>
<body>
    @include('Admin.sidebar')
    
    <main class="pt-[90px] lg:ml-[280px] p-6 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto">
            <header class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-gray-800">Notifications</h1>
                        <p class="text-sm text-gray-500">Manage your admin notifications</p>
                    </div>
                    @if($unreadCount > 0)
                        <button onclick="markAllAsRead()" class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                            <i class="fas fa-check-double"></i>
                            Mark All as Read
                        </button>
                    @endif
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-800">{{ $notifications->total() }}</div>
                    <div class="text-sm text-gray-500">Total Notifications</div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-50 text-yellow-600">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-800">{{ $unreadCount }}</div>
                    <div class="text-sm text-gray-500">Unread</div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-800">{{ $notifications->total() - $unreadCount }}</div>
                    <div class="text-sm text-gray-500">Read</div>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="p-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-gray-800">All Notifications</h2>
                        <div class="flex items-center gap-2">
                            <select class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm focus:border-blue-500 focus:outline-none">
                                <option value="all">All Types</option>
                                <option value="alert">Alerts</option>
                                <option value="success">Success</option>
                                <option value="warning">Warnings</option>
                                <option value="info">Info</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($notifications as $notification)
                        <div class="p-4 hover:bg-gray-50 transition-colors {{ !$notification->is_read ? 'bg-blue-50' : '' }}">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0">
                                    @switch($notification->type)
                                        @case('alert')
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 text-red-600">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </div>
                                            @break
                                        @case('success')
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                            @break
                                        @case('warning')
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-100 text-yellow-600">
                                                <i class="fas fa-exclamation-circle"></i>
                                            </div>
                                            @break
                                        @default
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                                                <i class="fas fa-info-circle"></i>
                                            </div>
                                            @break
                                    @endswitch
                                </div>
                                
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $notification->title }}</h3>
                                            <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                                            <div class="flex items-center gap-4 mt-2">
                                                <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                                @if(!$notification->is_read)
                                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-600">
                                                        New
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 ml-4">
                                            @if(!$notification->is_read)
                                                <button onclick="markAsRead({{ $notification->id }})" class="text-blue-600 hover:text-blue-800 transition-colors" title="Mark as read">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            @endif
                                            <button class="text-gray-400 hover:text-gray-600 transition-colors" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-bell-slash text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500 font-medium">No notifications yet</p>
                                <p class="text-sm text-gray-400 mt-1">You'll see notifications here when there are updates</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($notifications->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script>
        function markAsRead(notificationId) {
            fetch(`/admin/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error marking notification as read', 'error');
            });
        }

        function markAllAsRead() {
            if (confirm('Are you sure you want to mark all notifications as read?')) {
                fetch('/admin/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error marking all notifications as read', 'error');
                });
            }
        }

        function showNotification(message, type) {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white font-medium z-50 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
    </script>
</body>
</html>
