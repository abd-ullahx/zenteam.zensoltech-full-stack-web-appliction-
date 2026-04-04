<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GovPortal | Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Welcome Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h2 class="h4 fw-semibold mb-1">Welcome Back, {{ Auth::user()->name }}!</h2>
                        <p class="text-secondary mb-0">Here's what's happening with your account today.</p>
                    </div>
                    <div class="badge bg-light text-dark rounded-pill px-3 py-2 mt-2 mt-sm-0">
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
                <h5 class="fw-semibold mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-6 h-6 text-gray-700"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                Quick Actions</h5>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.available-jobs') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-briefcase"></i></div>
                            <h6 class="fw-semibold text-dark">Available Jobs</h6>
                            <p class="text-secondary small mb-0">Browse and apply for open positions</p>
                        </div>
                    </a>
                </div>
                @if(Auth::user()->role === 'employee')
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.apply-leave') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-calendar-alt"></i></div>
                            <h6 class="fw-semibold text-dark">Apply Leave</h6>
                            <p class="text-secondary small mb-0">Request time off</p>
                        </div>
                    </a>
                </div>
                @endif
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.view-tracking') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-route"></i></div>
                            <h6 class="fw-semibold text-dark">View Tracking</h6>
                            <p class="text-secondary small mb-0">Track application status</p>
                        </div>
                    </a>
                </div>
                @if(Auth::user()->role === 'employee')
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.attendance-summary') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-user-check"></i></div>
                            <h6 class="fw-semibold text-dark">Attendance Summary</h6>
                            <p class="text-secondary small mb-0">View attendance records</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.progress-report') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-chart-bar"></i></div>
                            <h6 class="fw-semibold text-dark">Monthly Report</h6>
                            <p class="text-secondary small mb-0">View monthly work report</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.daily-updates') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-clipboard-check"></i></div>
                            <h6 class="fw-semibold text-dark">Daily Tasks</h6>
                            <p class="text-secondary small mb-0">Manage today's tasks</p>
                        </div>
                    </a>
                </div>
                @endif
            </div>

            <!-- Recent Activities -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0"><i class="fas fa-history text-info me-2"></i> Recent Activities</h5>
                <a href="#" class="text-decoration-none small">View All <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="badge-soft-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">Leave Application Approved</h6>
                            <p class="text-secondary small mb-1">Your sick leave for Feb 20–21 has been approved</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> 2 days ago</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="badge-soft-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">New Task Assigned</h6>
                            <p class="text-secondary small mb-1">Complete monthly progress report</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> Yesterday</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="badge-soft-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas fa-fingerprint"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">Attendance Marked</h6>
                            <p class="text-secondary small mb-1">Check-in recorded at 9:05 AM</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> Today, 09:05 AM</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Attendance Chart
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['attendance']['labels']),
                datasets: [{
                    label: 'Present Days',
                    data: @json($chartData['attendance']['present']),
                    borderColor: '#2A6FCF',
                    backgroundColor: 'rgba(42, 111, 207, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#2A6FCF',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }, {
                    label: 'Absent Days',
                    data: @json($chartData['attendance']['absent']),
                    borderColor: '#E67E22',
                    backgroundColor: 'rgba(230, 126, 34, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#E67E22',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12 }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Task Distribution Chart
        const taskCtx = document.getElementById('taskChart').getContext('2d');
        new Chart(taskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Pending'],
                datasets: [{
                    data: @json(array_values($chartData['tasks'])),
                    backgroundColor: [
                        '#27AE60',
                        '#2A6FCF',
                        '#F39C12'
                    ],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: { size: 12 }
                        }
                    }
                }
            }
        });

        // Leave Balance Chart
        const leaveCtx = document.getElementById('leaveChart').getContext('2d');
        new Chart(leaveCtx, {
            type: 'bar',
            data: {
                labels: @json($chartData['leave']['labels']),
                datasets: [{
                    label: 'Available',
                    data: @json($chartData['leave']['available']),
                    backgroundColor: '#27AE60',
                    borderRadius: 6
                }, {
                    label: 'Used',
                    data: @json($chartData['leave']['used']),
                    backgroundColor: '#E67E22',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { usePointStyle: true }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Weekly Hours Chart
        const hoursCtx = document.getElementById('hoursChart').getContext('2d');
        new Chart(hoursCtx, {
            type: 'bar',
            data: {
                labels: @json($chartData['weeklyHours']['labels']),
                datasets: [{
                    label: 'Hours Worked',
                    data: @json($chartData['weeklyHours']['data']),
                    backgroundColor: '#2A6FCF',
                    borderRadius: 6,
                    barThickness: 30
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
                        max: 10,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { callback: function(value) { return value + 'h'; } }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>
</html>
