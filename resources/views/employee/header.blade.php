<!-- Bootstrap Navbar Header -->
@php
    $hasOfferLetter = false;
    if (Auth::check() && Auth::user()->role === 'candidate') {
        $hasOfferLetter = \App\Models\JobApplication::where('candidate_id', Auth::user()->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->exists();
    }
@endphp
<nav class="navbar navbar-dark" style="background: linear-gradient(135deg, #317764 0%, #23428E 100%); position: sticky; top: 0; z-index: 1030; min-height: 84px;">
    <div class="container-fluid px-3">
        <!-- Mobile Menu Toggle -->
        <button class="btn btn-outline-light d-lg-none me-2 p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas" style="border: none;">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        
        <div class="navbar-brand me-auto overflow-hidden d-flex align-items-center gap-2" style="white-space: nowrap;">
            <img src="{{ asset('images/zenteams.png') }}" alt="Zenteam" height="60" class="d-none d-lg-block">
            <div class="d-none d-lg-block">
                <span class="h3 mb-0 text-white d-block" style="line-height: 1.2;">ZenTeams</span>
                <span class="text-white-50 small d-block" style="font-size: 0.75rem; letter-spacing: 0.5px; margin-left: 35px; line-height: 1;">Powered by ZENSOL</span>
            </div>
        </div>
        
        <!-- User Profile Dropdown -->
        <div class="d-flex align-items-center gap-3">
            <!-- Notification Bell -->
            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none p-0 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationDropdown">
                    <div class="d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(255,255,255,0.2); border-radius: 50%; border: 2px solid rgba(255,255,255,0.3);">
                        <i class="fas fa-bell"></i>
                        <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none; font-size: 0.65rem;">
                            0
                        </span>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2" style="border: none; min-width: 320px; max-height: 400px; overflow-y: auto;" id="notificationList">
                    <li class="dropdown-header d-flex justify-content-between align-items-center py-2">
                        <span class="fw-semibold">Notifications</span>
                        <button class="btn btn-link btn-sm text-decoration-none" id="markAllRead" style="font-size: 0.75rem;">Mark all as read</button>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li id="notificationItems">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-bell-slash fa-2x mb-2"></i>
                            <p class="small mb-0">No notifications yet</p>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-white text-end d-none d-sm-block">
                        <div class="fw-semibold small" style="font-size: 0.8rem;">{{ Auth::user()?->name ?? 'Guest' }}</div>
                        <small class="text-white-50" style="font-size: 0.65rem;">{{ now()->format('M d, h:i A') }}</small>
                    </div>
                    <div class="profile-icon d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(255,255,255,0.2); border-radius: 50%; border: 2px solid rgba(255,255,255,0.3);">
                        <i class="fas fa-user"></i>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2" style="border: none; min-width: 180px;">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('employee.view-details') }}">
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
<div class="d-none d-lg-block" style="width: 280px; background: #0A1C2F; position: fixed; top: 74px; left: 0; bottom: 0; overflow-y: auto; z-index: 1;">
    <div class="p-3 pt-4">
        <ul class="nav flex-column">
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.dashboard') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>
                    <span>Dashboard</span>
                </a>
            </li>
            @if(Auth::user()?->role === 'candidate')
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.available-jobs', 'employee.apply-jobs') ? 'active' : '' }}" href="{{ route('employee.available-jobs') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.available-jobs', 'employee.apply-jobs') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect></svg>
                    <span>Apply for Job</span>
                </a>
            </li>
            <!-- View Details - Hidden (accessible via profile dropdown) -->
            {{--
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.view-details') ? 'active' : '' }}" href="{{ route('employee.view-details') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.view-details') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span>View Details</span>
                </a>
            </li>
            --}}
            @if(Auth::user()?->role === 'candidate')
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.view-tracking') ? 'active' : '' }}" href="{{ route('employee.view-tracking') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.view-tracking') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>
                    <span>View Tracking</span>
                </a>
            </li>
            @endif
            @if(Auth::user()?->role === 'candidate' && $hasOfferLetter)
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.offer-letter') ? 'active' : '' }}" href="{{ route('employee.offer-letter') }}" style="color: {{ $hasOfferLetter ? '#10B981' : '#C0D0E6' }}; {{ request()->routeIs('employee.offer-letter') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22h6a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v3"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M5 17a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"></path><path d="M7 16.5 8 22l-3-1-3 1 1-5.5"></path></svg>
                    <span>Offer Letter</span>
                    @if($hasOfferLetter)
                        <i class="fas fa-circle text-success ms-auto" style="font-size: 8px;"></i>
                    @endif
                </a>
            </li>
            @endif
            @endif
            @if(Auth::user()?->role !== 'candidate')
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.attendance-summary') ? 'active' : '' }}" href="{{ route('employee.attendance-summary') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.attendance-summary') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
                    <span>Attendance Summary</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.my-leaves') ? 'active' : '' }}" href="{{ route('employee.my-leaves') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.my-leaves') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>
                    <span>My Leaves</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.apply-leave') ? 'active' : '' }}" href="{{ route('employee.apply-leave') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.apply-leave') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg>
                    <span>Apply Leave</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.projects') ? 'active' : '' }}" href="{{ route('employee.projects') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.projects') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>
                    <span>Projects</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.my-tasks') ? 'active' : '' }}" href="{{ route('employee.my-tasks') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.my-tasks') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="6" height="6" rx="1"></rect><path d="m3 17 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                    <span>My Tasks</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.daily-updates') ? 'active' : '' }}" href="{{ route('employee.daily-updates') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.daily-updates') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>
                    <span>Daily Updates</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.manual-attendance') ? 'active' : '' }}" href="{{ route('employee.manual-attendance') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.manual-attendance') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <span>My Manual Attendance</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.progress-report') ? 'active' : '' }}" href="{{ route('employee.progress-report') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.progress-report') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>
                    <span>Monthly Progress Report</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center gap-2 rounded py-2 px-3 {{ request()->routeIs('employee.apply-manual-attendance') ? 'active' : '' }}" href="{{ route('employee.apply-manual-attendance') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.apply-manual-attendance') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>
                    <span>Apply Manual Attendance</span>
                </a>
            </li>
            @endif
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
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.dashboard') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>
                    <span>Dashboard</span>
                </a>
            </li>
            @if(Auth::user()?->role === 'candidate')
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.available-jobs') ? 'active' : '' }}" href="{{ route('employee.available-jobs') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.available-jobs') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect></svg>
                    <span>Available Jobs</span>
                </a>
            </li>
            <!-- View Details - Hidden (accessible via profile dropdown) -->
            {{--
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.view-details') ? 'active' : '' }}" href="{{ route('employee.view-details') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.view-details') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span>View Details</span>
                </a>
            </li>
            --}}
            @if(Auth::user()?->role === 'candidate')
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.view-tracking') ? 'active' : '' }}" href="{{ route('employee.view-tracking') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.view-tracking') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>
                    <span>View Tracking</span>
                </a>
            </li>
            @endif
            @if(Auth::user()?->role === 'candidate' && $hasOfferLetter)
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.offer-letter') ? 'active' : '' }}" href="{{ route('employee.offer-letter') }}" style="color: {{ $hasOfferLetter ? '#10B981' : '#C0D0E6' }}; {{ request()->routeIs('employee.offer-letter') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22h6a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v3"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M5 17a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"></path><path d="M7 16.5 8 22l-3-1-3 1 1-5.5"></path></svg>
                    <span>Offer Letter</span>
                    @if($hasOfferLetter)
                        <i class="fas fa-circle text-success ms-auto" style="font-size: 8px;"></i>
                    @endif
                </a>
            </li>
            @endif
            @endif
            @if(Auth::user()?->role !== 'candidate')
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.attendance-summary') ? 'active' : '' }}" href="{{ route('employee.attendance-summary') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.attendance-summary') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
                    <span>Attendance Summary</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.my-leaves') ? 'active' : '' }}" href="{{ route('employee.my-leaves') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.my-leaves') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>
                    <span>My Leaves</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.apply-leave') ? 'active' : '' }}" href="{{ route('employee.apply-leave') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.apply-leave') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg>
                    <span>Apply Leave</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.projects') ? 'active' : '' }}" href="{{ route('employee.projects') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.projects') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>
                    <span>Projects</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.my-tasks') ? 'active' : '' }}" href="{{ route('employee.my-tasks') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.my-tasks') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="6" height="6" rx="1"></rect><path d="m3 17 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                    <span>My Tasks</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.daily-updates') ? 'active' : '' }}" href="{{ route('employee.daily-updates') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.daily-updates') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="6" height="6" rx="1"></rect><path d="m3 17 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path></svg>
                    <span>Daily Updates</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.manual-attendance') ? 'active' : '' }}" href="{{ route('employee.manual-attendance') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.manual-attendance') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <span>My Manual Attendance</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.progress-report') ? 'active' : '' }}" href="{{ route('employee.progress-report') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.progress-report') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>
                    <span>Monthly Progress Report</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 py-3 px-3 {{ request()->routeIs('employee.apply-manual-attendance') ? 'active' : '' }}" href="{{ route('employee.apply-manual-attendance') }}" style="color: #C0D0E6; {{ request()->routeIs('employee.apply-manual-attendance') ? 'background: #2C4C7C; color: white;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>
                    <span>Apply Manual Attendance</span>
                </a>
            </li>
            @endif
        </ul>
    </div>
</div>

@push('scripts')
<script>
    // Notification functionality with real-time WebSocket
    document.addEventListener('DOMContentLoaded', function() {
        const notificationBadge = document.getElementById('notificationBadge');
        const notificationItems = document.getElementById('notificationItems');
        const markAllReadBtn = document.getElementById('markAllRead');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const currentUserId = {{ Auth::id() }};
        
        // Update badge count
        function updateBadge(count) {
            if (count > 0) {
                notificationBadge.textContent = count > 99 ? '99+' : count;
                notificationBadge.style.display = 'block';
            } else {
                notificationBadge.style.display = 'none';
            }
        }
        
        // Add single notification to top of list
        function addNotificationToList(notif) {
            const existingEmpty = notificationItems.querySelector('.text-center');
            if (existingEmpty) {
                existingEmpty.remove();
            }
            
            const notifHtml = `
                <div class="dropdown-item py-2 bg-light" 
                     data-notification-id="${notif.id}" 
                     data-notification-data='${JSON.stringify(notif.data || {})}'
                     data-notification-type="${notif.type}"
                     style="cursor: pointer; white-space: normal; animation: slideIn 0.3s ease;">
                    <div class="d-flex gap-2">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: #317764;">
                                <i class="fas ${getNotificationIcon(notif)} text-white" style="font-size: 0.8rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1" style="min-width: 0;">
                            <p class="mb-0 small fw-semibold" style="font-size: 0.8rem;">${notif.title}</p>
                            <p class="mb-0 text-muted" style="font-size: 0.75rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${notif.message}</p>
                            <small class="text-muted" style="font-size: 0.65rem;">${notif.created_at}</small>
                        </div>
                        <span class="flex-shrink-0"><span class="badge bg-primary rounded-circle" style="width: 8px; height: 8px; padding: 0;"></span></span>
                    </div>
                </div>
            `;
            
            notificationItems.insertAdjacentHTML('afterbegin', notifHtml);
            
            // Add click handler to new item
            const newItem = notificationItems.firstElementChild;
            newItem.addEventListener('click', async function() {
                const notifId = this.dataset.notificationId;
                const notifData = JSON.parse(this.dataset.notificationData || '{}');
                const notifType = this.dataset.notificationType;
                
                // Mark as read
                await markAsRead(notifId);
                this.classList.remove('bg-light');
                const unreadBadge = this.querySelector('.badge');
                if (unreadBadge) unreadBadge.remove();
                
                // Navigate based on notification type
                navigateFromNotification(notifType, notifData);
            });
        }
        
        // Fetch notifications from API
        async function fetchNotifications() {
            try {
                const response = await fetch('/employee/notifications');
                const data = await response.json();
                
                updateBadge(data.unread_count);
                
                // Update list only if dropdown is closed (to avoid UI disruption)
                const dropdown = document.getElementById('notificationDropdown');
                const isOpen = dropdown?.getAttribute('aria-expanded') === 'true';
                
                if (!isOpen) {
                    if (data.notifications.length === 0) {
                        notificationItems.innerHTML = `
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-bell-slash fa-2x mb-2"></i>
                                <p class="small mb-0">No notifications yet</p>
                            </div>
                        `;
                    } else {
                        notificationItems.innerHTML = data.notifications.map(notif => `
                            <div class="dropdown-item py-2 ${notif.is_read ? '' : 'bg-light'}" 
                                 data-notification-id="${notif.id}" 
                                 data-notification-data='${JSON.stringify(notif.data || {})}'
                                 data-notification-type="${notif.type}"
                                 style="cursor: pointer; white-space: normal;">
                                <div class="d-flex gap-2">
                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: ${notif.is_read ? '#e9ecef' : '#317764'};">
                                            <i class="fas ${getNotificationIcon(notif)} ${notif.is_read ? 'text-muted' : 'text-white'}" style="font-size: 0.8rem;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <p class="mb-0 small fw-semibold" style="font-size: 0.8rem;">${notif.title}</p>
                                        <p class="mb-0 text-muted" style="font-size: 0.75rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${notif.message}</p>
                                        <small class="text-muted" style="font-size: 0.65rem;">${notif.created_at}</small>
                                    </div>
                                    ${notif.is_read ? '' : '<span class="flex-shrink-0"><span class="badge bg-primary rounded-circle" style="width: 8px; height: 8px; padding: 0;"></span></span>'}
                                </div>
                            </div>
                        `).join('');
                        
                        // Add click handlers
                        notificationItems.querySelectorAll('.dropdown-item').forEach(item => {
                            item.addEventListener('click', async function() {
                                const notifId = this.dataset.notificationId;
                                const notifData = JSON.parse(this.dataset.notificationData || '{}');
                                const notifType = this.dataset.notificationType;
                                
                                // Mark as read
                                await markAsRead(notifId);
                                this.classList.remove('bg-light');
                                const unreadBadge = this.querySelector('.badge');
                                if (unreadBadge) unreadBadge.remove();
                                
                                // Navigate based on notification type
                                navigateFromNotification(notifType, notifData);
                            });
                        });
                    }
                }
            } catch (error) {
                // Silent fail - WebSocket is primary
            }
        }
        
        // Get icon based on notification type
        function getNotificationIcon(notif) {
            const type = notif.type;
            const data = notif.data || {};
            
            if (data.project_id) return 'fa-comment';
            if (data.task_id) return 'fa-tasks';
            if (data.leave_request_id) return 'fa-calendar-alt';
            if (data.attendance_id || data.correction_id) return 'fa-clock';
            if (data.application_id || data.interview_id) return 'fa-briefcase';
            if (data.daily_update_id) return 'fa-clipboard-list';
            
            return 'fa-bell';
        }
        
        // Navigate to appropriate page based on notification
        function navigateFromNotification(type, data) {
            // Close the dropdown
            const dropdown = bootstrap.Dropdown.getInstance(document.querySelector('.notification-toggle'));
            if (dropdown) dropdown.hide();
            
            // Navigate based on notification data
            if (data.project_id) {
                // Navigate to projects page and open specific project modal
                window.location.href = `/employee/projects#project-${data.project_id}`;
                return;
            }
            
            if (data.task_id) {
                // Navigate to tasks page
                window.location.href = '/employee/my-tasks';
                return;
            }
            
            if (data.leave_request_id) {
                // Navigate to leaves page
                window.location.href = '/employee/my-leaves';
                return;
            }
            
            if (data.attendance_id || data.correction_id) {
                // Navigate to attendance page
                window.location.href = '/employee/attendance-summary';
                return;
            }
            
            if (data.application_id || data.interview_id) {
                // Navigate to available jobs page
                window.location.href = '/employee/available-jobs';
                return;
            }
            
            if (data.daily_update_id) {
                // Navigate to daily updates page
                window.location.href = '/employee/daily-updates';
                return;
            }
            
            // Default: no navigation
            console.log('No navigation for notification:', type, data);
        }
        
        // Mark single notification as read silently (no refetch)
        async function markAsReadSilent(notificationId) {
            try {
                await fetch(`/employee/notifications/${notificationId}/mark-as-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                });
            } catch (error) {
                console.error('Failed to mark as read:', error);
            }
        }
        
        // Mark single notification as read (with refetch for UI updates)
        async function markAsRead(notificationId) {
            try {
                await markAsReadSilent(notificationId);
                fetchNotifications();
            } catch (error) {
                console.error('Failed to mark as read:', error);
            }
        }
        
        // Mark all as read
        markAllReadBtn?.addEventListener('click', async function() {
            const btn = this;
            const originalText = btn.textContent;
            
            try {
                // Visual feedback - disable and show loading
                btn.disabled = true;
                btn.textContent = 'Marking...';
                
                // Optimistically update UI immediately
                updateBadge(0);
                notificationItems.querySelectorAll('.dropdown-item').forEach(item => {
                    item.classList.remove('bg-light');
                    const badge = item.querySelector('.badge');
                    if (badge) badge.remove();
                });
                
                // Call API
                const response = await fetch('/employee/notifications/mark-all-as-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.ok) {
                    btn.textContent = 'Marked!';
                    setTimeout(() => {
                        btn.textContent = originalText;
                        btn.disabled = false;
                    }, 1500);
                } else {
                    throw new Error('Failed to mark as read');
                }
            } catch (error) {
                console.error('Failed to mark all as read:', error);
                btn.textContent = 'Failed';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.disabled = false;
                }, 1500);
                
                // Re-fetch to restore correct state
                fetchNotifications();
            }
        });
        
        // Initial fetch
        fetchNotifications();
        
        // Global context tracking - pages set this to mark notifications as read automatically
        window.notificationContext = {
            type: null,      // 'project', 'task', 'leave', 'attendance', 'daily_update', 'job', etc.
            id: null,        // specific ID being viewed
            active: false    // whether user is currently viewing this context
        };
        
        // Function to check if notification should be auto-marked as read
        function shouldAutoMarkAsRead(notification) {
            const ctx = window.notificationContext;
            if (!ctx.active || !notification.data) return false;
            
            const data = notification.data;
            
            // Check based on notification type and current context
            switch (notification.type) {
                case 'message':
                case 'info':
                    if (data.project_id && ctx.type === 'project' && data.project_id == ctx.id) {
                        return true;
                    }
                    break;
                case 'task':
                    if (data.task_id && ctx.type === 'task' && data.task_id == ctx.id) {
                        return true;
                    }
                    break;
                case 'leave':
                    if (data.leave_request_id && ctx.type === 'leave') {
                        return true;
                    }
                    break;
                case 'attendance':
                    if (ctx.type === 'attendance') {
                        return true;
                    }
                    break;
                case 'application':
                    if (data.application_id && ctx.type === 'job_application') {
                        return true;
                    }
                    break;
                case 'interview':
                    if (data.interview_id && ctx.type === 'interview') {
                        return true;
                    }
                    break;
                case 'daily_update':
                    if (ctx.type === 'daily_update') {
                        return true;
                    }
                    break;
            }
            
            return false;
        }
        
        // Real-time WebSocket subscription with retry
        function subscribeToNotifications() {
            if (typeof Echo !== 'undefined' && Echo.socketId) {
                console.log('Subscribing to notifications for user:', currentUserId);
                
                Echo.channel(`user.${currentUserId}`)
                    .listen('.notification.sent', async (e) => {
                        console.log('Notification received:', e);
                        
                        // Check if user is viewing this context live - if so, mark as read silently
                        if (shouldAutoMarkAsRead(e.notification)) {
                            console.log('Auto-marking notification as read - user is viewing context');
                            await markAsReadSilent(e.notification.id);
                            // Still update badge to reflect the actual unread count from server
                            updateBadge(e.unread_count > 0 ? e.unread_count - 1 : 0);
                            return; // Don't show notification, user is viewing it live
                        }
                        
                        // Update badge immediately
                        updateBadge(e.unread_count);
                        
                        // Add notification to list immediately
                        addNotificationToList(e.notification);
                        
                        // Optional: Show browser notification
                        if (Notification.permission === 'granted') {
                            new Notification(e.notification.title, {
                                body: e.notification.message,
                                icon: '/images/zenteams.png'
                            });
                        }
                    });
                
                console.log('WebSocket notification subscription active');
                return true;
            } else {
                console.log('Echo not ready yet, will retry...');
                return false;
            }
        }
        
        // Try to subscribe immediately
        if (!subscribeToNotifications()) {
            // Retry after 1 second if Echo isn't ready
            setTimeout(subscribeToNotifications, 1000);
            // And again after 3 seconds
            setTimeout(subscribeToNotifications, 3000);
        }
        
        // Request browser notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
        
        // Backup polling - more frequent if WebSocket fails
        let pollingInterval = 60000; // 60 seconds default
        if (typeof Echo === 'undefined' || !Echo.socketId) {
            pollingInterval = 10000; // 10 seconds if no WebSocket
            console.log('WebSocket unavailable, using frequent polling fallback');
        }
        setInterval(fetchNotifications, pollingInterval);
    });
</script>
@endpush
