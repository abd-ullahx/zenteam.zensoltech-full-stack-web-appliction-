<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-dashboard">
    @include('employee.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            @if(Auth::user()->role === 'candidate')
                @include('employee.partials.candidate-dashboard')
            @else

            <!-- Welcome Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h2 class="h4 fw-semibold mb-1">Welcome Back, {{ Auth::user()->name }}!</h2>
                        <p class="text-secondary mb-0">Here's what's happening with your account today.</p>
                    </div>
                    <div class="badge bg-light text-dark rounded-pill px-3 py-2 mt-2 mt-sm-0" style="font-size: 0.9rem;">
                        <i class="far fa-calendar-alt me-2"></i> {{ now()->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <!-- Modern Stats Grid -->
            <div class="row g-3 mb-4">
                <!-- Total Projects/Applications Card -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('employee.projects') }}" class="text-decoration-none">
                        <div class="card stat-card-modern h-100">
                            <div class="card-body text-center">
                                <div class="stat-icon-modern bg-gradient-blue mb-3">
                                    @if(Auth::user()->role === 'employee')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>
                                    @else
                                        <i class="fas fa-file-alt"></i>
                                    @endif
                                </div>
                                <h6 class="stat-label">@if(Auth::user()->role === 'employee') Total Projects @else Total Applications @endif</h6>
                                <div class="stat-value">{{ $dashboardStats['total_projects'] ?? 0 }}</div>
                                <small class="stat-change text-success"><i class="fas fa-arrow-up me-1"></i>+12% this month</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Active Projects/Pending Leaves Card -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('employee.projects') }}" class="text-decoration-none">
                        <div class="card stat-card-modern h-100">
                            <div class="card-body text-center">
                                <div class="stat-icon-modern bg-gradient-orange mb-3">
                                    @if(Auth::user()->role === 'employee')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg>
                                    @else
                                        <i class="fas fa-clock"></i>
                                    @endif
                                </div>
                                <h6 class="stat-label">@if(Auth::user()->role === 'employee') Active Projects @else Pending Leaves @endif</h6>
                                <div class="stat-value">{{ $dashboardStats['active_projects'] ?? 0 }}</div>
                                <small class="stat-change text-info"><i class="fas fa-minus me-1"></i>No change</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Tasks Card -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('employee.my-tasks') }}" class="text-decoration-none">
                        <div class="card stat-card-modern h-100">
                            <div class="card-body text-center">
                                <div class="stat-icon-modern bg-gradient-blue mb-3">
                                    <i class="fas fa-tasks"></i>
                                </div>
                                <h6 class="stat-label">Total Tasks</h6>
                                <div class="stat-value">{{ $dashboardStats['total_tasks'] ?? 0 }}</div>
                                <small class="stat-change text-success"><i class="fas fa-arrow-up me-1"></i>+5 this week</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Active Tasks Card -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('employee.my-tasks') }}" class="text-decoration-none">
                        <div class="card stat-card-modern h-100">
                            <div class="card-body text-center">
                                <div class="stat-icon-modern bg-gradient-orange mb-3">
                                    <i class="fas fa-list-check"></i>
                                </div>
                                <h6 class="stat-label">Active Tasks</h6>
                                <div class="stat-value">{{ $dashboardStats['active_tasks'] ?? 0 }}</div>
                                <small class="stat-change text-warning"><i class="fas fa-exclamation-circle me-1"></i>Due soon</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Approved Leaves Card -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('employee.my-leaves') }}" class="text-decoration-none">
                        <div class="card stat-card-modern h-100">
                            <div class="card-body text-center">
                                <div class="stat-icon-modern bg-gradient-green mb-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h6 class="stat-label">Approved Leaves</h6>
                                <div class="stat-value">{{ $dashboardStats['approved_leaves'] ?? 0 }}</div>
                                <small class="stat-change text-muted">This year</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Pending Leaves Card -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('employee.apply-leave') }}" class="text-decoration-none">
                        <div class="card stat-card-modern h-100">
                            <div class="card-body text-center">
                                <div class="stat-icon-modern bg-gradient-warning mb-3">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <h6 class="stat-label">Pending Leaves</h6>
                                <div class="stat-value">{{ $dashboardStats['pending_leaves'] ?? 0 }}</div>
                                <small class="stat-change text-warning"><i class="fas fa-clock me-1"></i>Under review</small>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="card chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold mb-0">Monthly Attendance Overview</h5>
                            <small class="text-muted">Your attendance pattern for the last 6 months</small>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="attendanceChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold mb-0">Task Distribution</h5>
                            <small class="text-muted">By project status</small>
                        </div>
                        <div class="card-body px-4 pb-4 d-flex align-items-center justify-content-center">
                            <canvas id="taskChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Analytics -->
            <div class="row g-3 mb-4">
                <div class="col-lg-6">
                    <div class="card chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold mb-0">Leave Balance</h5>
                            <small class="text-muted">Available vs Used leaves</small>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="leaveChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold mb-0">Weekly Hours</h5>
                            <small class="text-muted">Worked hours this week</small>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="hoursChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-3"><i class="fas fa-bolt text-warning me-2"></i> Quick Actions</h5>
            </div>
            <div class="row g-3 mb-4">
                @foreach($quickActions as $action)
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route($action['route']) }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas {{ $action['icon'] }}"></i></div>
                            <h6 class="fw-semibold text-dark">{{ $action['title'] }}</h6>
                            <p class="text-secondary small mb-0">{{ $action['description'] }}</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
    
            <!-- Recent Activities -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0"><i class="fas fa-history text-info me-2"></i> Recent Activities</h5>
                <a href="{{ route('employee.recent-activities') }}" class="text-decoration-none small">View All <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="list-group list-group-flush">
                    @forelse($recentActivities as $activity)
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="{{ $activity['badge_class'] }} rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas {{ $activity['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">{{ $activity['title'] }}</h6>
                            <p class="text-secondary small mb-1">{{ $activity['description'] }}</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $activity['time']->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p class="mb-0">No recent activities found</p>
                    </div>
                    @endforelse
                </div>
            </div>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Pass PHP chart data to JavaScript
        @if(Auth::user()->role !== 'candidate')
        window.employeeAttendanceLabels = @json($chartData['attendance']['labels']);
        window.employeeAttendancePresent = @json($chartData['attendance']['present']);
        window.employeeAttendanceAbsent = @json($chartData['attendance']['absent']);
        window.employeeTasksData = @json(array_values($chartData['tasks']));
        window.employeeLeaveLabels = @json($chartData['leave']['labels']);
        window.employeeLeaveAvailable = @json($chartData['leave']['available']);
        window.employeeLeaveUsed = @json($chartData['leave']['used']);
        window.employeeWeeklyHoursLabels = @json($chartData['weeklyHours']['labels']);
        window.employeeWeeklyHoursData = @json($chartData['weeklyHours']['data']);
        @endif
    </script>
    @stack('scripts')
</body>
</html>
