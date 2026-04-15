@php
    // Navigation configuration for HR Portal
    $navItems = [
        'dashboard' => [
            'route' => 'hr.dashboard',
            'activeRoutes' => ['hr.dashboard'],
            'label' => 'Dashboard',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>',
            'role' => null,
        ],
        'candidates' => [
            'route' => 'hr.candidates',
            'activeRoutes' => ['hr.candidates'],
            'label' => 'Candidates',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'role' => null,
        ],
        'applications' => [
            'route' => 'hr.applications',
            'activeRoutes' => ['hr.applications'],
            'label' => 'Applications',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>',
            'role' => null,
        ],
        'job_postings' => [
            'route' => 'hr.job-postings',
            'activeRoutes' => ['hr.job-postings'],
            'label' => 'Job Postings',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>',
            'role' => null,
        ],
        'interviews' => [
            'route' => 'hr.interviews',
            'activeRoutes' => ['hr.interviews'],
            'label' => 'Interviews',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line></svg>',
            'role' => null,
        ],
        'offers' => [
            'route' => 'hr.offers',
            'activeRoutes' => ['hr.offers'],
            'label' => 'Offers',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>',
            'role' => null,
        ],
        'verification' => [
            'route' => 'hr.verification',
            'activeRoutes' => ['hr.verification'],
            'label' => 'Verification',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>',
            'role' => null,
        ],
        'employees' => [
            'route' => 'hr.employees',
            'activeRoutes' => ['hr.employees', 'hr.employees.create'],
            'label' => 'Employees',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'role' => null,
        ],
        'attendance' => [
            'route' => 'hr.attendance',
            'activeRoutes' => ['hr.attendance'],
            'label' => 'Attendance',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
            'role' => null,
        ],
        'leaves' => [
            'route' => 'hr.leaves',
            'activeRoutes' => ['hr.leaves'],
            'label' => 'Leaves',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>',
            'role' => null,
        ],
        'manual_requests' => [
            'route' => 'hr.manual-requests',
            'activeRoutes' => ['hr.manual-requests'],
            'label' => 'Manual Requests',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M9 15h6"></path><path d="M12 12v6"></path></svg>',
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
                        <a class="dropdown-item text-center py-2 text-primary fw-medium d-inline-flex align-items-center justify-content-center gap-2" href="{{ route('hr.notifications') }}">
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
                        <a class="dropdown-item py-2" href="{{ route('hr.profile') }}">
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

<!-- Desktop Sidebar (lg and up) -->
<div class="d-none d-lg-block" style="width: 280px; background: #0A1C2F; position: fixed; top: 84px; left: 0; bottom: 0; overflow-y: auto; z-index: 1; contain: paint;">
    <div class="p-3 pt-4">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @include('hr.partials.sidebar-nav-item', [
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

<!-- Shared Notification JS -->
<script src="{{ asset('js/shared/notifications.js') }}"></script>
<!-- HR Panel JS -->
<script src="{{ asset('js/hr.js') }}"></script>

<!-- Mobile Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="background: #0A1C2F; width: 280px;">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">Powered by ZENSOL</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column">
            @foreach($navItems as $key => $item)
                @include('hr.partials.sidebar-nav-item', [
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
