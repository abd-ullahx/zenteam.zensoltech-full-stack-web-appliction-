@extends('layouts.hr')

@section('title', 'ZenTeams | HR Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr-charts.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Welcome Header -->
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center mb-4 gap-3">
        <div class="page-header mb-0 animate__animated animate__fadeInLeft">
            <h2 class="page-title">HR Dashboard</h2>
            <p class="page-subtitle">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
        </div>
        <div class="d-flex align-items-center gap-3 animate__animated animate__fadeInRight">
            <div class="text-end d-none d-md-block">
                <small class="text-muted d-block">{{ now('Asia/Karachi')->format('l, F d, Y') }}</small>
            </div>
        </div>
    </div>

    <!-- Stats Grid Toggle (Mobile/iPad) -->
    <div class="d-lg-none mb-3 d-flex align-items-center gap-2">
        <hr class="flex-grow-1 my-0">
        <button class="stats-toggle-btn-icon" type="button" data-bs-toggle="collapse" data-bs-target="#statsCollapse" aria-expanded="false" aria-controls="statsCollapse">
            <i class="fas fa-chevron-down stats-toggle-icon"></i>
        </button>
    </div>

    <!-- Mobile/iPad Stats Grid (Collapsible) -->
    <div class="d-lg-none">
        <div class="collapse" id="statsCollapse">
            <div class="row g-3 mb-3">
                <!-- Total Applicants -->
                <div class="col-6 col-md-4">
                    <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.applications') }}'" style="cursor: pointer;">
                        <div class="stat-icon-hr stat-icon-blue">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value-hr">{{ $stats['total_applicants'] ?? 0 }}</div>
                        <div class="stat-label-hr">Total Applicants</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>All time</span>
                        </div>
                    </div>
                </div>

                <!-- Pending Applications -->
                <div class="col-6 col-md-4">
                    <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.applications') }}'" style="cursor: pointer;">
                        <div class="stat-icon-hr stat-icon-orange">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value-hr">{{ $stats['pending_applications'] ?? 0 }}</div>
                        <div class="stat-label-hr">Pending Applications</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>Awaiting review</span>
                        </div>
                    </div>
                </div>

                <!-- Interviews Today -->
                <div class="col-6 col-md-4">
                    <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.interviews') }}'" style="cursor: pointer;">
                        <div class="stat-icon-hr stat-icon-teal">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-value-hr">{{ $stats['interviews_today'] ?? 0 }}</div>
                        <div class="stat-label-hr">Interviews Today</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-calendar-check"></i>
                            <span>Scheduled</span>
                        </div>
                    </div>
                </div>

                <!-- Active Employees -->
                <div class="col-6 col-md-4">
                    <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.employees') }}'" style="cursor: pointer;">
                        <div class="stat-icon-hr stat-icon-green">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-value-hr">{{ $stats['active_employees'] ?? 0 }}</div>
                        <div class="stat-label-hr">Active Employees</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+{{ $stats['new_hires_this_month'] ?? 0 }} this month</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Horizontal line with toggle icon (Mobile/iPad) -->
        <div class="d-lg-none mb-3 d-flex align-items-center gap-2">
            <hr class="flex-grow-1 my-0">
            <button class="stats-toggle-btn-icon" type="button" data-bs-toggle="collapse" data-bs-target="#statsCollapseBottom" aria-expanded="true" aria-controls="statsCollapseBottom">
                <i class="fas fa-chevron-up stats-toggle-icon"></i>
            </button>
        </div>

        <!-- Last 4 Cards (Mobile/iPad) -->
        <div class="d-lg-none">
            <div class="collapse show" id="statsCollapseBottom">
                <div class="row g-3 mb-4">
                    <!-- Total Employees -->
                    <div class="col-6 col-md-4">
                        <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.employees') }}'" style="cursor: pointer;">
                            <div class="stat-icon-hr stat-icon-purple">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <div class="stat-value-hr">{{ $stats['total_employees'] ?? 0 }}</div>
                            <div class="stat-label-hr">Total Employees</div>
                            <div class="stat-change-hr stat-change-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>+{{ $stats['new_hires_this_month'] ?? 0 }} hired</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pending HR Requests -->
                    <div class="col-6 col-md-4">
                        <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.leaves') }}'" style="cursor: pointer;">
                            <div class="stat-icon-hr stat-icon-pink">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="stat-value-hr">{{ $stats['pending_leaves'] ?? 0 }}</div>
                            <div class="stat-label-hr">HR Requests</div>
                            <div class="stat-change-hr text-warning">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $stats['pending_leaves'] ?? 0 }} pending</span>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Today -->
                    <div class="col-6 col-md-4">
                        <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.attendance.summary') }}'" style="cursor: pointer;">
                            <div class="stat-icon-hr stat-icon-cyan">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="stat-value-hr">{{ $stats['today_attendance'] ?? 0 }}</div>
                            <div class="stat-label-hr">Attendance Today</div>
                            <div class="stat-change-hr stat-change-up">
                                <i class="fas fa-check-circle"></i>
                                <span>Present</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Needed -->
                    <div class="col-6 col-md-4">
                        <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.manual-requests') }}'" style="cursor: pointer;">
                            <div class="stat-icon-hr stat-icon-red">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="stat-value-hr">{{ $stats['actions_needed'] ?? 0 }}</div>
                            <div class="stat-label-hr">Actions Needed</div>
                            <div class="stat-change-hr text-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Requires attention</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Stats Grid (4x4) -->
    <div class="d-none d-lg-block">
        <div class="row g-3 mb-4">
            <!-- Total Applicants -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.applications') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['total_applicants'] ?? 0 }}</div>
                    <div class="stat-label-hr">Total Applicants</div>
                    <div class="stat-change-hr stat-change-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>All time</span>
                    </div>
                </div>
            </div>

            <!-- Pending Applications -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.applications') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['pending_applications'] ?? 0 }}</div>
                    <div class="stat-label-hr">Pending Applications</div>
                    <div class="stat-change-hr stat-change-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>Awaiting review</span>
                    </div>
                </div>
            </div>

            <!-- Interviews Today -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.interviews') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-teal">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['interviews_today'] ?? 0 }}</div>
                    <div class="stat-label-hr">Interviews Today</div>
                    <div class="stat-change-hr stat-change-up">
                        <i class="fas fa-calendar-check"></i>
                        <span>Scheduled</span>
                    </div>
                </div>
            </div>

            <!-- Active Employees -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.employees') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-green">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['active_employees'] ?? 0 }}</div>
                    <div class="stat-label-hr">Active Employees</div>
                    <div class="stat-change-hr stat-change-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+{{ $stats['new_hires_this_month'] ?? 0 }} this month</span>
                    </div>
                </div>
            </div>

            <!-- Total Employees -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.5s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.employees') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-purple">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['total_employees'] ?? 0 }}</div>
                    <div class="stat-label-hr">Total Employees</div>
                    <div class="stat-change-hr stat-change-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+{{ $stats['new_hires_this_month'] ?? 0 }} hired</span>
                    </div>
                </div>
            </div>

            <!-- Pending HR Requests -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.6s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.leaves') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-pink">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['pending_leaves'] ?? 0 }}</div>
                    <div class="stat-label-hr">HR Requests</div>
                    <div class="stat-change-hr text-warning">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $stats['pending_leaves'] ?? 0 }} pending</span>
                    </div>
                </div>
            </div>

            <!-- Attendance Today -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.7s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.attendance.summary') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-cyan">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['today_attendance'] ?? 0 }}</div>
                    <div class="stat-label-hr">Attendance Today</div>
                    <div class="stat-change-hr stat-change-up">
                        <i class="fas fa-check-circle"></i>
                        <span>Present</span>
                    </div>
                </div>
            </div>

            <!-- Actions Needed -->
            <div class="col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.8s">
                <div class="stat-card-hr" onclick="window.location.href='{{ route('hr.manual-requests') }}'" style="cursor: pointer;">
                    <div class="stat-icon-hr stat-icon-red">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-value-hr">{{ $stats['actions_needed'] ?? 0 }}</div>
                    <div class="stat-label-hr">Actions Needed</div>
                    <div class="stat-change-hr text-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Requires attention</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Recruitment Pipeline -->
        <div class="col-lg-8 animate__animated animate__fadeInUp" style="animation-delay: 0.9s">
            <div class="chart-card">
                <h5 class="chart-title">
                    <i class="fas fa-briefcase me-2 text-primary"></i>Recruitment Pipeline
                </h5>
                <p class="text-muted small mb-3">Current candidate distribution across stages</p>
                <div class="chart-wrapper">
                    <canvas id="recruitmentChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Attendance Trend -->
        <div class="col-lg-4 animate__animated animate__fadeInUp" style="animation-delay: 1.0s">
            <div class="chart-card">
                <h5 class="chart-title">
                    <i class="fas fa-chart-line me-2 text-success"></i>Attendance Trend
                </h5>
                <p class="text-muted small mb-3">Weekly attendance overview</p>
                <div class="chart-wrapper">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="row g-4">
        <!-- Leave Distribution -->
        <div class="col-lg-4 animate__animated animate__fadeInUp" style="animation-delay: 1.1s">
            <div class="chart-card">
                <h5 class="chart-title">
                    <i class="fas fa-chart-pie me-2 text-warning"></i>Leave Distribution
                </h5>
                <p class="text-muted small mb-3">Current month breakdown</p>
                <div class="chart-wrapper doughnut-chart-container">
                    <canvas id="leaveChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-lg-4 animate__animated animate__fadeInUp" style="animation-delay: 1.2s">
            <div class="chart-card">
                <h5 class="chart-title">
                    <i class="fas fa-history me-2 text-info"></i>Recent Activities
                </h5>
                <p class="text-muted small mb-3">Latest system activities and updates</p>
                <div class="timeline-hr">
                    @if(count($recentActivities) > 0)
                        @foreach($recentActivities as $activity)
                            <div class="activity-item d-flex gap-3 mb-3">
                                <div class="activity-icon bg-{{ $activity['status'] === 'pending' ? 'warning' : ($activity['status'] === 'approved' ? 'success' : 'danger') }} rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; flex-shrink: 0;">
                                    <i class="fas fa-{{ $activity['type'] === 'leave' ? 'calendar-alt' : 'bell' }} text-white small"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 small fw-semibold">{{ $activity['title'] }}</h6>
                                    <p class="mb-0 text-muted small">{{ $activity['description'] }}</p>
                                    <small class="text-muted">{{ $activity['time']->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0 small">No recent activities</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="col-lg-4 animate__animated animate__fadeInUp" style="animation-delay: 1.3s">
            <div class="chart-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="chart-title mb-0">
                        <i class="fas fa-check-double me-2 text-success"></i>Pending Approvals
                    </h5>
                </div>
                <p class="text-muted small mb-3">Leave requests and manual attendance awaiting your approval</p>
                
                <div class="approvals-list">
                    @forelse($pendingApprovals as $approval)
                    <div class="approval-item">
                        <div class="approval-user">
                            <div class="approval-avatar" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">{{ $approval['user_initials'] }}</div>
                            <div class="approval-info">
                                <h6>{{ $approval['user_name'] }} <small class="text-muted ms-1">({{ $approval['employee_id'] }})</small></h6>
                                <p>{{ $approval['details'] }}</p>
                            </div>
                        </div>
                        <div class="approval-actions">
                            <form action="{{ $approval['approve_route'] }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-approve">Approve</button>
                            </form>
                            <form action="{{ $approval['reject_route'] }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-reject">Reject</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                        <p class="mb-0 small">No pending approvals</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize UI Manager for Toast Notifications (only if not already initialized)
    if (typeof UIManager !== 'undefined' && !window.uiManager) {
        window.uiManager = new UIManager();
    }
    
    // Pass PHP chart data to JavaScript
    window.recruitmentLabels = ['Total Applications', 'Interviews Conducted', 'Offer Sent', 'Hired'];
    window.recruitmentData = [
        {{ $chartData['recruitment_pipeline']['Applied'] ?? 0 }},
        {{ $chartData['recruitment_pipeline']['Interviewed'] ?? 0 }},
        {{ $chartData['recruitment_pipeline']['Offer Sent'] ?? 0 }},
        {{ $chartData['recruitment_pipeline']['Hired'] ?? 0 }}
    ];
    window.attendanceLabels = {!! json_encode($chartData['weekly_attendance']['labels'] ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri']) !!};
    window.attendancePresent = {!! json_encode($chartData['weekly_attendance']['present'] ?? []) !!};
    window.attendanceAbsent = {!! json_encode($chartData['weekly_attendance']['absent'] ?? []) !!};
    window.leaveLabels = {!! json_encode(collect($leaveDistribution)->pluck('name')->toArray()) !!};
    window.leaveData = {!! json_encode(collect($leaveDistribution)->pluck('count')->toArray()) !!};
    window.leaveColors = {!! json_encode(collect($leaveDistribution)->pluck('color')->toArray()) !!};

    // Re-initialize charts after data is set
    if (typeof initHRCharts === 'function') {
        window.hrChartsInitialized = false; // Force re-init
        initHRCharts();
    }
</script>
@endpush
