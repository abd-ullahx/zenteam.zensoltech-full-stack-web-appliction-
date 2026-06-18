@php
    // Navigation configuration for Admin Portal
    $navItems = [
        'dashboard' => [
            'route' => 'admin.dashboard',
            'activeRoutes' => ['admin.dashboard'],
            'label' => 'Dashboard',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>',
            'role' => null,
        ],
        'users' => [
            'route' => 'admin.user',
            'activeRoutes' => ['admin.user', 'admin.users', 'admin.users.*'],
            'label' => 'Users',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'role' => null,
        ],
        'condidates' => [
            'route' => 'admin.condidates',
            'activeRoutes' => ['admin.condidates'],
            'label' => 'Candidates',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>',
            'role' => null,
        ],
        'approval' => [
            'route' => 'admin.approval',
            'activeRoutes' => ['admin.approval'],
            'label' => 'Approvals',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"></path><circle cx="12" cy="12" r="10"></circle></svg>',
            'role' => null,
        ],

        'attendance' => [
            'route' => 'admin.attendance',
            'activeRoutes' => ['admin.attendance'],
            'label' => 'Attendance',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>',
            'role' => null,
        ],

        'reports' => [
            'route' => 'admin.reports',
            'activeRoutes' => ['admin.reports'],
            'label' => 'Reports',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>',
            'role' => null,
        ],

        'settings' => [
            'route' => 'admin.setting',
            'activeRoutes' => ['admin.setting'],
            'label' => 'Settings',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.1a2 2 0 0 1-1-1.72v-.51a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>',
            'role' => null,
        ],
    ];
@endphp

<!-- Bootstrap Navbar Header -->
<nav class="navbar navbar-dark navbar-main">
    <div class="container-fluid px-3">
        <!-- Mobile Menu Toggle -->
        <button class="btn btn-outline-light d-lg-none me-2 p-1 mobile-menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
            <i class="fas fa-bars fa-lg"></i>
        </button>

        <div class="navbar-brand me-auto overflow-hidden d-flex align-items-center gap-2 navbar-brand-content">
            <img src="{{ asset('images/zenteams.png') }}" alt="Zenteam" height="60" class="d-none d-lg-block">
            <div class="d-none d-lg-block">
                <span class="h3 mb-0 text-white d-block brand-title">ZenTeams</span>
                <span class="text-white-50 small d-block brand-subtitle">Powered by ZENSOL</span>
            </div>
        </div>

        <!-- User Profile & Notifications -->
        <div class="d-flex align-items-center gap-3">
            <!-- Notification Bell -->
            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none p-0 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationDropdown">
                    <div class="notification-bell-icon">
                        <i class="fas fa-bell"></i>
                        <span id="notificationBadge" class="notification-badge">0</span>
                    </div>
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-panel" id="notificationList">
                    <div class="notification-panel-header">
                        <h6 class="notification-title">Notifications</h6>
                        <button class="mark-all-read-btn" id="markAllRead" title="Mark all as read">
                            <i class="fas fa-check-double"></i> Mark all as read
                        </button>
                    </div>
                    <div class="notification-list" id="notificationItems">
                        <div class="notification-empty">
                            <div class="empty-icon">
                                <i class="fas fa-bell-slash"></i>
                            </div>
                            <p class="empty-title">No notifications yet</p>
                            <p class="empty-text">You're all caught up! New notifications will appear here.</p>
                        </div>
                    </div>
                    <div class="notification-footer">
                        <a href="{{ route('admin.notifications') }}" class="view-all-link">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-white text-end d-none d-sm-block profile-text">
                        <div class="fw-semibold profile-name">{{ Auth::user()?->name ?? 'Guest' }}</div>
                        <small class="text-white-50 profile-clock" id="realtime-clock">{{ now()->format('M d, h:i A') }}</small>
                    </div>
                    <div class="profile-icon d-flex align-items-center justify-content-center">
                        <i class="fas fa-user"></i>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2 user-dropdown-menu">
                    {{-- Only Logout - No My Profile for Admin --}}
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="d-block">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 w-100 text-start">
                                <i class="fas fa-sign-out-alt me-2 text-danger"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Desktop Sidebar (lg and up) -->
<div class="d-none d-lg-block" style="width: 280px; background: #0A1C2F; position: fixed; top: 84px; left: 0; bottom: 0; overflow-y: auto; z-index: 1; contain: paint;">
    <div class="p-3 pt-4">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @include('Admin.partials.sidebar-nav-item', [
                    'route' => $item['route'],
                    'activeRoutes' => $item['activeRoutes'],
                    'label' => $item['label'],
                    'icon' => $item['icon'],
                    'mobile' => false,
                ])
            @endforeach
        </ul>
    </div>
</div>

<!-- Mobile Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="background: #0A1C2F; width: 280px;">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">ZenTeams</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @include('Admin.partials.sidebar-nav-item', [
                    'route' => $item['route'],
                    'activeRoutes' => $item['activeRoutes'],
                    'label' => $item['label'],
                    'icon' => $item['icon'],
                    'mobile' => true,
                    'badge' => $item['badge'] ?? null,
                ])
            @endforeach
        </ul>
    </div>
</div>


<!-- Real-time Clock Script -->
<script>
function updateHeaderClock() {
    const options = { 
        timeZone: 'Asia/Karachi',
        month: 'short', 
        day: '2-digit', 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: true 
    };
    
    const formatter = new Intl.DateTimeFormat('en-US', options);
    const now = new Date();
    
    const formattedDate = formatter.format(now).replace(',', '');
    
    const clockElement = document.getElementById('realtime-clock');
    if (clockElement) {
        clockElement.textContent = formattedDate;
    }
}

// Initial call
updateHeaderClock();
// Update every minute
setInterval(updateHeaderClock, 60000);
</script>

<!-- Prevent Back Button After Logout -->
<script>
// Prevent back button navigation
(function() {
    // Push state to prevent back
    if (window.history && window.history.pushState) {
        window.history.pushState('forward', null, window.location.href);
        
        window.onpopstate = function(event) {
            // Check if user is still authenticated via a fetch request
            fetch('/api/check-auth', { 
                method: 'GET', 
                credentials: 'same-origin',
                cache: 'no-store'
            })
            .then(response => {
                if (!response.ok) {
                    // User is not authenticated, redirect to login
                    window.location.href = '/login';
                } else {
                    // User is authenticated, push state again to prevent back
                    window.history.pushState('forward', null, window.location.href);
                }
            })
            .catch(() => {
                // Error checking auth, assume logged out
                window.location.href = '/login';
            });
        };
    }
})();

// Also try to disable caching via JavaScript
(function() {
    if (typeof window !== 'undefined') {
        // Disable caching
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        };
    }
})();
</script>

<!-- User ID for WebSocket Authentication -->
<script>
    window.authenticatedUserId = {{ Auth::id() ?? 'null' }};
</script>

<!-- Laravel Echo for Real-time Notifications (Reverb) -->
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
    // Reverb configuration
    window.reverbKey = '{{ env('REVERB_APP_KEY', 'reverb-key') }}';
    window.reverbHost = '{{ env('REVERB_HOST', 'localhost') }}';
    window.reverbPort = {{ env('REVERB_PORT', 8080) }};
    window.reverbScheme = '{{ env('REVERB_SCHEME', 'http') }}';
</script>

<!-- Real Notifications System for Admin Panel -->
<script src="{{ asset('js/shared/ui-utils.js') }}?v=1.0.1"></script>
<script src="{{ asset('js/shared/notifications.js') }}?v=1.0.1"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('notificationDropdown')) {
        const adminNotificationRoutes = {
            'leave': '/admin/approval',
            'attendance': '/admin/attendance',
            'manual_attendance': '/admin/approval',
            'interview': '/admin/condidates',
            'application': '/admin/condidates',
            'candidate': '/admin/condidates',
            'task': '/admin/dashboard',
            'default': '/admin/notifications'
        };
        
        const adminApiEndpoints = {
            list: '/admin/notifications/list',
            markAsRead: '/admin/notifications/:notification/mark-as-read',
            markAllAsRead: '/admin/notifications/mark-all-as-read'
        };
        
        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: adminNotificationRoutes,
            apiEndpoints: adminApiEndpoints
        });
    }
});
</script>
