<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | HR Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-charts.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Welcome Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">HR Dashboard</h2>
                    <p class="text-secondary mb-0">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <small class="text-muted d-block">{{ now()->format('l, F d, Y') }}</small>
                    </div>
                    <button class="quick-action-btn">
                        <i class="fas fa-plus me-2"></i>Quick Actions
                    </button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-3 mb-4">
                <!-- Total Applicants -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
                        <div class="stat-icon-hr stat-icon-blue">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value-hr">342</div>
                        <div class="stat-label-hr">Total Applicants</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12.5%</span>
                        </div>
                    </div>
                </div>

                <!-- Pending Applications -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
                        <div class="stat-icon-hr stat-icon-orange">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value-hr">48</div>
                        <div class="stat-label-hr">Pending Applications</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+5.2%</span>
                        </div>
                    </div>
                </div>

                <!-- Interviews Today -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
                        <div class="stat-icon-hr stat-icon-teal">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-value-hr">8</div>
                        <div class="stat-label-hr">Interviews Today</div>
                        <div class="stat-change-hr stat-change-down">
                            <i class="fas fa-arrow-down"></i>
                            <span>-2 scheduled</span>
                        </div>
                    </div>
                </div>

                <!-- Active Employees -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
                        <div class="stat-icon-hr stat-icon-green">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-value-hr">{{ $stats['active_employees'] ?? 0 }}</div>
                        <div class="stat-label-hr">Active Employees</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+3 this month</span>
                        </div>
                    </div>
                </div>

                <!-- Total Employees -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
                        <div class="stat-icon-hr stat-icon-purple">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div class="stat-value-hr">{{ $stats['total_employees'] ?? 0 }}</div>
                        <div class="stat-label-hr">Total Employees</div>
                        <div class="stat-change-hr stat-change-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12 hired</span>
                        </div>
                    </div>
                </div>

                <!-- Pending HR Requests -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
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
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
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
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card-hr">
                        <div class="stat-icon-hr stat-icon-red">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="stat-value-hr">6</div>
                        <div class="stat-label-hr">Actions Needed</div>
                        <div class="stat-change-hr text-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Requires attention</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <!-- Recruitment Pipeline -->
                <div class="col-lg-8">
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
                <div class="col-lg-4">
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
                <div class="col-lg-4">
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
                <div class="col-lg-4">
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
                <div class="col-lg-4">
                    <div class="chart-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="chart-title mb-0">
                                <i class="fas fa-check-double me-2 text-success"></i>Pending Approvals
                            </h5>
                            <a href="#" class="text-primary small text-decoration-none">View All</a>
                        </div>
                        <p class="text-muted small mb-3">Leave requests awaiting your approval</p>
                        
                        <div class="approvals-list">
                            <div class="approval-item">
                                <div class="approval-user">
                                    <div class="approval-avatar">JD</div>
                                    <div class="approval-info">
                                        <h6>John Doe</h6>
                                        <p>Leave Request • 3 days</p>
                                    </div>
                                </div>
                                <div class="approval-actions">
                                    <button class="btn-approve">Approve</button>
                                    <button class="btn-reject">Reject</button>
                                </div>
                            </div>
                            <div class="approval-item">
                                <div class="approval-user">
                                    <div class="approval-avatar" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">SM</div>
                                    <div class="approval-info">
                                        <h6>Sarah Miller</h6>
                                        <p>Manual Attendance • Missing punch</p>
                                    </div>
                                </div>
                                <div class="approval-actions">
                                    <button class="btn-approve">Approve</button>
                                    <button class="btn-reject">Reject</button>
                                </div>
                            </div>
                            <div class="approval-item">
                                <div class="approval-user">
                                    <div class="approval-avatar" style="background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%);">RJ</div>
                                    <div class="approval-info">
                                        <h6>Robert Johnson</h6>
                                        <p>Leave Request • 5 days</p>
                                    </div>
                                </div>
                                <div class="approval-actions">
                                    <button class="btn-approve">Approve</button>
                                    <button class="btn-reject">Reject</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Recruitment Pipeline Chart
        const recruitmentCtx = document.getElementById('recruitmentChart').getContext('2d');
        new Chart(recruitmentCtx, {
            type: 'bar',
            data: {
                labels: ['Applied', 'Screened', 'Interview', 'Offer', 'Hired'],
                datasets: [{
                    label: 'Candidates',
                    data: [342, 186, 94, 32, 18],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(118, 75, 162, 0.8)',
                        'rgba(17, 153, 142, 0.8)',
                        'rgba(252, 74, 26, 0.8)',
                        'rgba(56, 239, 125, 0.8)'
                    ],
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: true, color: '#f3f4f6' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Attendance Trend Chart
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                datasets: [{
                    label: 'Present',
                    data: [45, 48, 46, 49, 44],
                    borderColor: 'rgba(16, 185, 129, 1)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Absent',
                    data: [3, 2, 4, 1, 5],
                    borderColor: 'rgba(239, 68, 68, 1)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: true, color: '#f3f4f6' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Leave Distribution Chart
        const leaveCtx = document.getElementById('leaveChart').getContext('2d');
        new Chart(leaveCtx, {
            type: 'doughnut',
            data: {
                labels: ['Casual Leave', 'Sick Leave', 'Annual Leave', 'Other'],
                datasets: [{
                    data: [25, 18, 44, 12],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(251, 191, 36, 0.8)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>
