@forelse($notifications as $notification)
    @php
        $iconClass = match($notification->type) {
            'leave' => 'icon-leave',
            'attendance', 'manual_attendance' => 'icon-attendance',
            'interview', 'candidate' => 'icon-interview',
            'system', 'warning' => 'icon-system',
            'announcement', 'action' => 'icon-announcement',
            default => 'icon-system'
        };
        
        $icon = match($notification->type) {
            'leave' => 'fa-calendar-alt',
            'attendance', 'manual_attendance' => 'fa-clock',
            'interview', 'candidate' => 'fa-users',
            'system', 'warning' => 'fa-exclamation-triangle',
            'announcement', 'action' => 'fa-bullhorn',
            default => 'fa-bell'
        };

        $hasIsRead = \Illuminate\Support\Facades\Schema::hasColumn('notifications', 'is_read');
        $isUnread = $hasIsRead ? !$notification->is_read : ($notification->read_at === null);
    @endphp
    <div class="notification-item {{ $isUnread ? 'unread' : '' }}" data-id="{{ $notification->id }}">
        <div class="notification-icon {{ $iconClass }}">
            <i class="fas {{ $icon }}"></i>
        </div>
        <div class="notification-content">
            <div class="notification-header">
                <h5 class="notification-title">{{ $notification->title }}</h5>
                <span class="notification-time text-muted">{{ $notification->created_at->diffForHumans() }}</span>
            </div>
            <p class="notification-desc mb-2">{{ $notification->message }}</p>
            
            <div class="notification-meta">
                <span class="meta-tag">
                    <i class="fas fa-tag"></i> {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                </span>
                @if($isUnread)
                    <span class="meta-tag text-primary">
                        <i class="fas fa-circle" style="font-size: 8px;"></i> New
                    </span>
                @endif
                
                @if($notification->data && isset($notification->data['action_url']))
                    @php
                        // Remap HR URLs to Admin URLs if needed
                        $actionUrl = $notification->data['action_url'];
                        if (str_contains($actionUrl, '/hr/leaves') || str_contains($actionUrl, '/hr/manual-requests')) {
                            $actionUrl = '/admin/approval';
                        } elseif (str_contains($actionUrl, '/hr/job-postings') || str_contains($actionUrl, '/hr/applications')) {
                            $actionUrl = '/admin/condidates';
                        }
                    @endphp
                    <a href="{{ $actionUrl }}" class="action-link ms-auto">
                        View Details <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5">
        <div class="mb-3">
            <i class="fas fa-bell-slash fa-3x text-muted opacity-25"></i>
        </div>
        <h5 class="text-secondary">No notifications found</h5>
        <p class="text-muted small">You're all caught up!</p>
    </div>
@endforelse
