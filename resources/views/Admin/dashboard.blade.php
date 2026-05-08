<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>ZenTeams | Admin Dashboard</title>
    <style>
        :root {
            --admin-primary: #317764;
            --admin-secondary: #23428E;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }
        
        .bg-dashboard {
            background: #f8fafc;
            background-image: radial-gradient(at 0% 0%, rgba(49, 119, 100, 0.05) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(35, 66, 142, 0.05) 0, transparent 50%);
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-secondary) 100%);
            border: none;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(50px);
        }

        .stat-card-premium {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .stat-card-premium:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .stat-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .activity-feed-item {
            border-left: 2px solid #e2e8f0;
            padding-left: 24px;
            position: relative;
            padding-bottom: 24px;
        }

        .activity-feed-item::before {
            content: '';
            position: absolute;
            left: -7px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: white;
            border: 2px solid var(--admin-primary);
        }

        .activity-feed-item:last-child {
            border-left-color: transparent;
            padding-bottom: 0;
        }

        .btn-action {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 16px;
            border-radius: 16px;
            transition: all 0.2s;
            text-align: center;
            width: 100%;
            display: block;
            text-decoration: none;
            color: #475569;
        }

        .btn-action:hover {
            background: #f8fafc;
            border-color: var(--admin-primary);
            color: var(--admin-primary);
            transform: translateY(-2px);
        }

        .chart-container-premium {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Welcome Header -->
            <div class="welcome-card p-4 p-lg-5 mb-4 animate__animated animate__fadeIn">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-5 fw-bold text-white mb-2">Welcome Back, Admin</h1>
                        <p class="lead text-white-50 mb-0">System Overview: All modules are running optimally. {{ $stats['pending_approvals'] }} items require your attention.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end d-none d-lg-block">
                        <div class="glass-clock text-white p-3 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(5px);">
                            <h2 class="mb-0 fw-bold" id="dashboard-clock">00:00:00</h2>
                            <p class="mb-0 text-white-50 small">{{ now()->format('l, F d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="stat-card-premium h-100 d-flex flex-column">
                        <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Total Users</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ number_format($stats['total_users']) }}</h2>
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="text-success fw-medium"><i class="fas fa-caret-up"></i> +4.5%</span>
                            <span class="text-muted">than last month</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="stat-card-premium h-100 d-flex flex-column">
                        <div class="stat-icon-wrapper bg-success-subtle text-success">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Active Employees</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ number_format($stats['active_employees']) }}</h2>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: {{ ($stats['active_employees'] / max(1, $stats['total_users'])) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <div class="stat-card-premium h-100 d-flex flex-column">
                        <div class="stat-icon-wrapper bg-warning-subtle text-warning">
                            <i class="fas fa-clock-rotate-left"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Pending Approvals</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ $stats['pending_approvals'] }}</h2>
                        <div>
                            <span class="badge bg-warning-subtle text-warning rounded-pill">Needs Action</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                    <div class="stat-card-premium h-100 d-flex flex-column">
                        <div class="stat-icon-wrapper bg-info-subtle text-info">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Total Projects</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ $stats['total_projects'] }}</h2>
                        <div class="d-flex align-items-center gap-2 small mt-2">
                            <span class="text-info fw-medium">{{ $stats['total_projects'] }} Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Main Insights -->
                <div class="col-lg-8">
                    <!-- Attendance Trend Chart -->
                    <div class="chart-container-premium mb-4 animate__animated animate__fadeInLeft">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="fw-bold mb-1">Attendance Trends</h4>
                                <p class="text-muted small mb-0">Daily attendance metrics for the last 5 days</p>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-pill" type="button" data-bs-toggle="dropdown">
                                    Last 5 Days <i class="fas fa-chevron-down ms-1"></i>
                                </button>
                            </div>
                        </div>
                        <div style="height: 350px;">
                            <canvas id="attendanceTrendsChart"></canvas>
                        </div>
                    </div>

                    <!-- Recent Users List -->
                    <div class="chart-container-premium animate__animated animate__fadeInLeft" style="animation-delay: 0.2s">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0">Newly Registered Users</h4>
                            <a href="{{ route('admin.user') }}" class="btn btn-link btn-sm text-decoration-none">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentUsers as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                                </div>
                                                <span class="fw-medium">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">{{ $user->email }}</td>
                                        <td><span class="badge bg-light text-dark fw-normal">{{ ucfirst($user->role) }}</span></td>
                                        <td class="small">{{ $user->created_at->diffForHumans() }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $user->status === 'active' ? 'bg-success' : 'bg-warning' }} px-3" style="font-size: 0.7rem;">
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Side Panel -->
                <div class="col-lg-4">
                    <!-- Quick Actions -->
                    <div class="chart-container-premium mb-4 animate__animated animate__fadeInRight">
                        <h5 class="fw-bold mb-4">System Operations</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="{{ route('admin.user') }}" class="btn-action">
                                    <i class="fas fa-plus-circle mb-2 fa-lg text-primary"></i>
                                    <div class="small fw-bold">New User</div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.setting') }}" class="btn-action">
                                    <i class="fas fa-cog mb-2 fa-lg text-secondary"></i>
                                    <div class="small fw-bold">Settings</div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.approval') }}" class="btn-action">
                                    <i class="fas fa-check-double mb-2 fa-lg text-success"></i>
                                    <div class="small fw-bold">Approvals</div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.reports') }}" class="btn-action">
                                    <i class="fas fa-file-invoice mb-2 fa-lg text-info"></i>
                                    <div class="small fw-bold">Reports</div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Audit Log Feed -->
                    <div class="chart-container-premium animate__animated animate__fadeInRight" style="animation-delay: 0.2s">
                        <h5 class="fw-bold mb-4">Live Security Audit</h5>
                        <div class="activity-feed px-2">
                            @forelse($recentActivities as $log)
                            <div class="activity-feed-item">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold small text-dark">{{ $log->action }}</span>
                                    <span class="text-muted" style="font-size: 0.7rem;">{{ $log->created_at->format('H:i') }}</span>
                                </div>
                                <p class="text-secondary small mb-0">{{ $log->description }}</p>
                                <small class="text-muted opacity-75">by {{ $log->user?->name ?? 'System' }}</small>
                            </div>
                            @empty
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-shield-halved fa-2x mb-2 opacity-25"></i>
                                <p class="small mb-0">No recent security events</p>
                            </div>
                            @endforelse
                        </div>
                        <a href="{{ route('admin.auditlog') }}" class="btn btn-outline-light text-dark w-100 mt-3 btn-sm">Full Security Log</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Chart Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Real-time Clock for Dashboard
            function updateDashboardClock() {
                const options = { 
                    timeZone: 'Asia/Karachi',
                    hour: '2-digit', 
                    minute: '2-digit', 
                    second: '2-digit',
                    hour12: true 
                };
                const formatter = new Intl.DateTimeFormat('en-US', options);
                const clockElement = document.getElementById('dashboard-clock');
                if (clockElement) {
                    clockElement.textContent = formatter.format(new Date());
                }
            }
            setInterval(updateDashboardClock, 1000);
            updateDashboardClock();

            const ctx = document.getElementById('attendanceTrendsChart').getContext('2d');
            
            const labels = @json(collect($attendanceTrends)->pluck('day'));
            const presentData = @json(collect($attendanceTrends)->pluck('present'));
            const absentData = @json(collect($attendanceTrends)->pluck('absent'));

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Present',
                            data: presentData,
                            backgroundColor: '#317764',
                            borderRadius: 8,
                            stack: 'Stack 0',
                        },
                        {
                            label: 'Absent',
                            data: absentData,
                            backgroundColor: '#e2e8f0',
                            borderRadius: 8,
                            stack: 'Stack 0',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        },
                        y: {
                            grid: { color: '#f1f5f9' },
                            ticks: { stepSize: 5 }
                        }
                    }
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>