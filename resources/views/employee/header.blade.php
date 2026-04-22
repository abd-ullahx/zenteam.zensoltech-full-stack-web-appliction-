@php
    $hasOfferLetter = false;
    $hasScheduledInterview = false;
    $unreadNotificationCount = 0;
    
    if (Auth::check()) {
        if (Auth::user()->role === 'candidate') {
            $hasOfferLetter = \App\Models\JobApplication::where('candidate_id', Auth::user()->id)
                ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
                ->exists();
            
            // Check if candidate has any scheduled interviews
            $hasScheduledInterview = \App\Models\Interview::whereHas('application', function($q) {
                    $q->where('candidate_id', Auth::user()->id);
                })
                ->where('status', 'scheduled')
                ->exists();
        }
        
        // Get unread notification count
        $hasIsRead = \Illuminate\Support\Facades\Schema::hasColumn('notifications', 'is_read');
        $unreadNotificationCount = $hasIsRead 
            ? \App\Models\Notification::where('user_id', Auth::id())->unread()->count()
            : \App\Models\Notification::where('user_id', Auth::id())->whereNull('read_at')->count();
    }

    // Navigation configuration - single source of truth
    $navItems = [
        'dashboard' => [
            'route' => 'employee.dashboard',
            'activeRoutes' => ['employee.dashboard'],
            'label' => 'Dashboard',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>',
            'role' => null,
        ],
        'available_jobs' => [
            'route' => 'employee.available-jobs',
            'activeRoutes' => ['employee.available-jobs', 'employee.apply-jobs'],
            'label' => Auth::user()?->role === 'candidate' ? 'Apply for Job' : 'Available Jobs',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect></svg>',
            'role' => 'candidate',
        ],
        'view_tracking' => [
            'route' => 'employee.view-tracking',
            'activeRoutes' => ['employee.view-tracking'],
            'label' => 'View Tracking',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>',
            'role' => 'candidate',
        ],
        'offer_letter' => [
            'route' => 'employee.offer-letter',
            'activeRoutes' => ['employee.offer-letter'],
            'label' => 'Offer Letter',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22h6a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v3"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M5 17a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"></path><path d="M7 16.5 8 22l-3-1-3 1 1-5.5"></path></svg>',
            'role' => 'candidate',
            'condition' => $hasOfferLetter || $hasScheduledInterview,
            'indicator' => true,
        ],
        'attendance_summary' => [
            'route' => 'employee.attendance-summary',
            'activeRoutes' => ['employee.attendance-summary'],
            'label' => 'Attendance Summary',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>',
            'role' => 'employee',
        ],
        'my_leaves' => [
            'route' => 'employee.my-leaves',
            'activeRoutes' => ['employee.my-leaves'],
            'label' => 'My Leaves',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>',
            'role' => 'employee',
        ],
        'apply_leave' => [
            'route' => 'employee.apply-leave',
            'activeRoutes' => ['employee.apply-leave'],
            'label' => 'Apply Leave',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg>',
            'role' => 'employee',
        ],
        'projects' => [
            'route' => 'employee.projects',
            'activeRoutes' => ['employee.projects'],
            'label' => 'Projects',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>',
            'role' => 'employee',
        ],
        /*
        'my_tasks' => [
            'route' => 'employee.my-tasks',
            'activeRoutes' => ['employee.my-tasks'],
            'label' => 'My Tasks',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="6" height="6" rx="1"></rect><path d="m3 17 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>',
            'role' => 'employee',
        ],
        */
        'daily_updates' => [
            'route' => 'employee.daily-updates',
            'activeRoutes' => ['employee.daily-updates'],
            'label' => 'Daily Updates',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>',
            'role' => 'employee',
        ],
        'manual_attendance' => [
            'route' => 'employee.manual-attendance',
            'activeRoutes' => ['employee.manual-attendance'],
            'label' => 'My Manual Attendance',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
            'role' => 'employee',
        ],
        'apply_manual_attendance' => [
            'route' => 'employee.apply-manual-attendance',
            'activeRoutes' => ['employee.apply-manual-attendance'],
            'label' => 'Apply Manual Attendance',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>',
            'role' => 'employee',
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
                    <div class="d-flex align-items-center justify-content-center notification-icon">
                        <i class="fas fa-bell"></i>
                        <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">0</span>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2 notification-dropdown" id="notificationList">
                    <li class="dropdown-header d-flex justify-content-between align-items-center py-2">
                        <span class="fw-semibold">Notifications</span>
                        <button class="btn btn-link btn-sm text-decoration-none mark-all-read-btn" id="markAllRead">Mark all as read</button>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li id="notificationItems" style="min-height: 240px;">
                        <div class="text-center py-4 px-3">
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                                <i class="fas fa-bell-slash" style="font-size: 24px; color: #9ca3af;"></i>
                            </div>
                            <h6 style="font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 6px;">No notifications yet</h6>
                            <p style="font-size: 12px; color: #9ca3af; margin-bottom: 0; line-height: 1.5;">You're all caught up!<br>New notifications will appear here.</p>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item text-center py-2 text-primary fw-medium d-inline-flex align-items-center justify-content-center gap-2" href="{{ route('employee.notifications.view') }}">
                            <i class="fas fa-external-link-alt"></i>View All Notifications
                        </a>
                    </li>
                </ul>
            </div>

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
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('employee.view-details') }}">
                            <i class="fas fa-user-circle text-primary"></i> My Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="d-block">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 w-100 text-start">
                                <i class="fas fa-sign-out-alt text-danger"></i> Logout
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
                @php
                    $shouldShow = is_null($item['role']) ||
                        ($item['role'] === 'candidate' && Auth::user()?->role === 'candidate') ||
                        ($item['role'] === 'employee' && Auth::user()?->role !== 'candidate');
                    $conditionMet = !isset($item['condition']) || $item['condition'];
                @endphp
                @if($shouldShow && $conditionMet)
                    @include('employee.partials.sidebar-nav-item', [
                        'route' => $item['route'],
                        'activeRoutes' => $item['activeRoutes'],
                        'label' => $item['label'],
                        'icon' => $item['icon'],
                        'mobile' => false,
                        'indicator' => $item['indicator'] ?? false,
                        'hasOfferLetter' => $hasOfferLetter,
                    ])
                @endif
            @endforeach
        </ul>
    </div>
</div>

<!-- Mobile Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="background: #0A1C2F; width: 280px;">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @php
                    $shouldShow = is_null($item['role']) ||
                        ($item['role'] === 'candidate' && Auth::user()?->role === 'candidate') ||
                        ($item['role'] === 'employee' && Auth::user()?->role !== 'candidate');
                    $conditionMet = !isset($item['condition']) || $item['condition'];
                @endphp
                @if($shouldShow && $conditionMet)
                    @include('employee.partials.sidebar-nav-item', [
                        'route' => $item['route'],
                        'activeRoutes' => $item['activeRoutes'],
                        'label' => $item['label'],
                        'icon' => $item['icon'],
                        'mobile' => true,
                        'indicator' => $item['indicator'] ?? false,
                        'hasOfferLetter' => $hasOfferLetter,
                    ])
                @endif
            @endforeach
        </ul>
    </div>
</div>

<!-- User ID for WebSocket Authentication -->
<script>
    window.authenticatedUserId = {{ Auth::id() ?? 'null' }};
</script>

<!-- Toast Notification Animations -->
<style>
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
</style>

<!-- Pusher & Laravel Echo for Real-time Notifications -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://unpkg.com/laravel-echo@1.15.3/dist/echo.iife.js"></script>

<!-- Shared UI Utilities -->
<script src="{{ asset('js/shared/ui-utils.js') }}"></script>
<!-- Shared Notification JS -->
<script src="{{ asset('js/shared/notifications.js') }}"></script>
<!-- Employee Panel JS -->
<script src="{{ asset('js/employee.js') }}"></script>
