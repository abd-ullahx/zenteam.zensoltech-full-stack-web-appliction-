@php
    // Navigation configuration for Project Manager Portal
    $navItems = [
        'dashboard' => [
            'route' => 'manager.dashboard',
            'activeRoutes' => ['manager.dashboard'],
            'label' => 'Dashboard',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>',
            'role' => null,
        ],
        'projects' => [
            'route' => 'manager.project',
            'activeRoutes' => ['manager.project', 'manager.project.show', 'manager.project.edit'],
            'label' => 'Projects',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>',
            'role' => null,
        ],
        'team' => [
            'route' => 'manager.team',
            'activeRoutes' => ['manager.team', 'manager.team.show'],
            'label' => 'Team',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'role' => null,
        ],
        'tasks' => [
            'route' => 'manager.tasks.index',
            'activeRoutes' => ['manager.tasks.*'],
            'label' => 'Employee Tasks',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"></path></svg>',
            'role' => null,
        ],
        'complaints' => [
            'route' => 'manager.complaints.index',
            'activeRoutes' => ['manager.complaints.*'],
            'label' => 'Complaints',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M12 4h9"></path><path d="M4 9h16"></path><path d="M4 15h16"></path><path d="M3 4h.01"></path><path d="M3 20h.01"></path></svg>',
            'role' => null,
        ],
        'attendance' => [
            'route' => 'manager.attendance.history',
            'activeRoutes' => ['manager.attendance.*'],
            'label' => 'My Attendance',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line><path d="m9 14 2 2 4-4"></path></svg>',
            'role' => null,
        ],
        'leave' => [
            'route' => 'manager.leave.index',
            'activeRoutes' => ['manager.leave.*'],
            'label' => 'Leave Management',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>',
            'role' => null,
        ],
        'holidays' => [
            'route' => 'manager.holidays',
            'activeRoutes' => ['manager.holidays'],
            'label' => 'Holidays',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line><path d="M8 14h8"></path><path d="M12 11v6"></path></svg>',
            'role' => null,
        ],
        'manual_attendance' => [
            'route' => 'manager.manual-attendance',
            'activeRoutes' => ['manager.manual-attendance'],
            'label' => 'Attendance Correction',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>',
            'role' => null,
        ],
        'report' => [
            'route' => 'manager.report',
            'activeRoutes' => ['manager.report'],
            'label' => 'Reports',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-3 3"></path></svg>',
            'role' => null,
        ],
        'monthly_progress' => [
            'route' => 'manager.reports.progress',
            'activeRoutes' => ['manager.reports.progress'],
            'label' => 'Monthly Evaluation',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>',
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

        <!-- User Profile Dropdown -->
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
                        <a href="{{ route('manager.notifications') }}" class="view-all-link">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-white text-end d-none d-sm-block profile-text">
                        <div class="fw-semibold profile-name">{{ Auth::user()?->name ?? 'Guest' }}</div>
                        <small class="text-white-50 profile-clock" id="realtime-clock-header">00:00:00 AM</small>
                    </div>
                    <div class="profile-icon d-flex align-items-center justify-content-center overflow-hidden rounded-circle">
                        <img src="{{ Auth::user()?->profile_photo_url }}" class="w-100 h-100 object-fit-cover rounded-circle" alt="{{ Auth::user()?->name }}">
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2 user-dropdown-menu">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('manager.profile') }}">
                            <i class="fas fa-user-circle me-2 text-primary"></i> My Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function updateHeaderClock() {
            const clockEl = document.getElementById('realtime-clock-header');
            if (clockEl) {
                const options = { 
                    timeZone: 'Asia/Karachi', 
                    hour: '2-digit', 
                    minute: '2-digit', 
                    second: '2-digit', 
                    hour12: true,
                    month: 'short',
                    day: '2-digit'
                };
                const formatter = new Intl.DateTimeFormat('en-US', options);
                clockEl.textContent = formatter.format(new Date());
            }
        }
        setInterval(updateHeaderClock, 1000);
        updateHeaderClock();
    });
</script>

<!-- Desktop Sidebar (lg and up) -->
<div class="d-none d-lg-block" style="width: 280px; background: #0A1C2F; position: fixed; top: 84px; left: 0; bottom: 0; overflow-y: auto; z-index: 1; contain: paint;">
    <div class="p-3 pt-4">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @include('Project_Manager.partials.sidebar-nav-item', [
                    'route' => $item['route'],
                    'activeRoutes' => $item['activeRoutes'],
                    'label' => $item['label'],
                    'icon' => $item['icon'],
                    'mobile' => false,
                    'badge' => $item['badge'] ?? null,
                ])
            @endforeach
        </ul>
    </div>
</div>

<!-- User ID for WebSocket Authentication -->
<script>
    window.authenticatedUserId = {{ Auth::id() ?? 'null' }};
</script>

<!-- Animations moved to manager.css -->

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

<!-- Shared UI Utilities -->
<script src="{{ asset('js/shared/ui-utils.js') }}?v=1.0.1"></script>
<!-- Shared Notification JS -->
<script src="{{ asset('js/shared/notifications.js') }}?v=1.0.1"></script>
<!-- Manager Panel JS -->
<script src="{{ asset('js/manager.js') }}?v=1.0.1"></script>

<!-- Prevent Back Button After Logout -->
<script>
(function() {
    if (window.history && window.history.pushState) {
        window.history.pushState('forward', null, window.location.href);
        window.onpopstate = function(event) {
            fetch('/api/check-auth', { method: 'GET', credentials: 'same-origin', cache: 'no-store' })
            .then(response => {
                if (!response.ok) { window.location.href = '/login'; }
                else { window.history.pushState('forward', null, window.location.href); }
            })
            .catch(() => { window.location.href = '/login'; });
        };
    }
    window.onpageshow = function(event) { if (event.persisted) { window.location.reload(); } };
})();
</script>

<!-- Mobile Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="background: #0A1C2F; width: 280px;">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">ZenTeams</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @include('Project_Manager.partials.sidebar-nav-item', [
                    'route' => $item['route'],
                    'active' => (isset($currentRoute) && ($currentRoute === $item['route'] || str_starts_with($currentRoute, $item['route'] . '.'))),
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
