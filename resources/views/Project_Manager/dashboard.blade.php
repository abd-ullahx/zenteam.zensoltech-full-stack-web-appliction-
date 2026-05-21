<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>ZenTeams | Manager Analytics</title>
    <style>
        :root {
            --manager-primary: #23428E;
            --manager-secondary: #3B82F6;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        .bg-manager {
            background: #f8fafc;
            background-image: radial-gradient(at 0% 0%, rgba(35, 66, 142, 0.03) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.03) 0, transparent 50%);
        }

        .glass-card-premium {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card-premium:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .stat-icon-wrapper {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .project-slider {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 24px;
            padding: 10px 0;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .project-slider::-webkit-scrollbar { display: none; }

        .project-card-mini {
            min-width: 320px;
            max-width: 320px;
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .chart-container-premium {
            padding: 1.5rem;
            height: 320px;
        }

        @media (max-width: 768px) {
            .project-card-mini {
                min-width: 280px;
            }
        }
    </style>
</head>
<body class="bg-manager">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Welcome Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate__animated animate__fadeInDown">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-1">Manager Overview</h1>
                    <p class="text-secondary mb-0">Strategic insights for your projects and team performance</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-3">
                    <div class="text-end">
                        <h5 class="mb-0 fw-bold" id="manager-clock">00:00:00</h5>
                        <p class="mb-0 small text-muted">{{ now()->format('l, F d') }}</p>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="glass-card-premium p-4 h-100 d-flex flex-column" onclick="window.location.href='{{ route('manager.project') }}'" style="cursor: pointer;">
                        <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Total Projects</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ $stats['active_projects'] ?? 0 }} <span class="text-muted fs-6 fw-normal">/ {{ $stats['total_projects'] ?? 0 }}</span></h2>
                        <div class="progress mt-2" style="height: 6px; border-radius: 10px;">
                            <div class="progress-bar bg-primary" style="width: {{ $stats['total_projects'] > 0 ? ($stats['active_projects'] / $stats['total_projects']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="glass-card-premium p-4 h-100 d-flex flex-column" onclick="window.location.href='{{ route('manager.team') }}'" style="cursor: pointer;">
                        <div class="stat-icon-wrapper bg-success-subtle text-success">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Team Presence</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ $stats['team_present_today'] ?? 0 }} <span class="text-muted fs-6 fw-normal">/ {{ $stats['team_members_count'] ?? 0 }}</span></h2>
                        <p class="text-muted small mb-0">Active today in office</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <div class="glass-card-premium p-4 h-100 d-flex flex-column" onclick="window.location.href='{{ route('manager.project') }}'" style="cursor: pointer;">
                        <div class="stat-icon-wrapper bg-warning-subtle text-warning">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Avg. Progress</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ $stats['avg_progress'] ?? 0 }}%</h2>
                        <div class="progress mt-2" style="height: 6px; border-radius: 10px;">
                            <div class="progress-bar bg-warning" style="width: {{ $stats['avg_progress'] ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                    <div class="glass-card-premium p-4 h-100 d-flex flex-column" onclick="window.location.href='{{ route('manager.leave.index') }}'" style="cursor: pointer;">
                        <div class="stat-icon-wrapper bg-danger-subtle text-danger">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <h6 class="text-secondary fw-semibold mb-1">Pending Actions</h6>
                        <h2 class="fw-bold mb-2 mt-auto">{{ $stats['pending_requests'] ?? 0 }}</h2>
                        <p class="text-danger small mb-0 fw-medium">Requires immediate review</p>
                    </div>
                </div>
            </div>

            <!-- Main Analytics Section -->
            <div class="row g-4 mb-5">
                <div class="col-lg-8 animate__animated animate__fadeInLeft">
                    <div class="glass-card-premium p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Team Attendance Analytics</h5>
                            <div class="badge bg-light text-dark px-3 py-2 rounded-pill">Last 7 Days</div>
                        </div>
                        <div class="chart-container-premium">
                            <canvas id="attendanceTrendChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 animate__animated animate__fadeInRight">
                    <div class="glass-card-premium p-4 h-100">
                        <h5 class="fw-bold mb-4">Command Center</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <a href="{{ route('manager.project') }}" class="text-decoration-none">
                                    <div class="p-3 rounded-4 bg-primary bg-opacity-10 text-center hover-lift transition-all h-100">
                                        <i class="fas fa-plus-square mb-2 fa-lg text-primary"></i>
                                        <div class="small fw-bold text-dark">Projects</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('manager.team') }}" class="text-decoration-none">
                                    <div class="p-3 rounded-4 bg-success bg-opacity-10 text-center hover-lift transition-all h-100">
                                        <i class="fas fa-users mb-2 fa-lg text-success"></i>
                                        <div class="small fw-bold text-dark">My Team</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('manager.leave.index') }}" class="text-decoration-none">
                                    <div class="p-3 rounded-4 bg-warning bg-opacity-10 text-center hover-lift transition-all h-100">
                                        <i class="fas fa-calendar-minus mb-2 fa-lg text-warning"></i>
                                        <div class="small fw-bold text-dark">Leaves</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('manager.attendance.history') }}" class="text-decoration-none">
                                    <div class="p-3 rounded-4 bg-info bg-opacity-10 text-center hover-lift transition-all h-100">
                                        <i class="fas fa-clipboard-check mb-2 fa-lg text-info"></i>
                                        <div class="small fw-bold text-dark">Attendance</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 small text-uppercase tracking-wider">Leave Distribution</h6>
                        <div style="height: 160px;">
                            <canvas id="leaveDistributionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <!-- Recent Activities -->
                <div class="col-lg-5 animate__animated animate__fadeInLeft">
                    <div class="glass-card-premium p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Activity Stream</h5>
                            <span class="badge bg-primary rounded-pill">{{ count($recentActivities) }} New</span>
                        </div>
                        <div class="activity-feed">
                            @forelse($recentActivities as $activity)
                            <div class="d-flex gap-3 mb-4 last-child-mb-0">
                                <div class="activity-icon-wrapper p-2 rounded-3 bg-light text-primary" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas {{ $activity['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-0 fw-bold small text-dark">{{ $activity['title'] }}</h6>
                                        <small class="text-muted">{{ $activity['time']->diffForHumans() }}</small>
                                    </div>
                                    <p class="text-secondary small mb-1">{{ $activity['description'] }}</p>
                                    <span class="badge bg-{{ $activity['status'] === 'approved' ? 'success' : ($activity['status'] === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $activity['status'] === 'approved' ? 'success' : ($activity['status'] === 'rejected' ? 'danger' : 'warning') }} smaller">
                                        {{ ucfirst($activity['status']) }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <p class="text-muted small mb-0">No recent personal activity</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Projects Section -->
                <div class="col-lg-7 animate__animated animate__fadeInRight">
                    <div class="glass-card-premium p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">Portfolio Tracking</h5>
                                <p class="text-muted small mb-0">Real-time status of initiatives</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-light btn-sm rounded-circle" onclick="scrollSlider(-1)">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle" onclick="scrollSlider(1)">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="project-slider" id="projectSlider">
                            @forelse($projects as $project)
                            <div class="project-card-mini">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 small">{{ $project->status }}</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-2"><a href="{{ route('manager.project.show', $project->id) }}" class="text-decoration-none text-dark">{{ $project->name }}</a></h6>
                                <p class="text-muted small mb-4" style="height: 40px; overflow: hidden;">{{ Str::limit($project->description, 70) }}</p>
                                
                                <div class="d-flex justify-content-between align-items-end mt-auto">
                                    <div>
                                        <small class="text-muted d-block mb-1">Team</small>
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="fas fa-users text-primary"></i>
                                            <span class="fw-bold">{{ $project->teamMembers()->count() }}</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block mb-1">Deadline</small>
                                        <span class="fw-bold small">{{ $project->end_date ? $project->end_date->format('M d, Y') : 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="w-100 text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="opacity-25 mb-3" alt="No data">
                                <h6 class="text-muted">No active projects found</h6>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Clock
            function updateClock() {
                const options = { timeZone: 'Asia/Karachi', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
                const formatter = new Intl.DateTimeFormat('en-US', options);
                document.getElementById('manager-clock').textContent = formatter.format(new Date());
            }
            setInterval(updateClock, 1000);
            updateClock();

            // Attendance Chart
            const attendanceCtx = document.getElementById('attendanceTrendChart');
            if (attendanceCtx) {
                const trendData = @json($attendanceTrend);
                new Chart(attendanceCtx, {
                    type: 'line',
                    data: {
                        labels: trendData.map(item => item.day),
                        datasets: [{
                            label: 'Presence',
                            data: trendData.map(item => item.count),
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointBackgroundColor: '#3B82F6'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { borderDash: [5, 5] }, ticks: { stepSize: 1 } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            // Leave Chart
            const leaveCtx = document.getElementById('leaveDistributionChart');
            if (leaveCtx) {
                const leaveData = @json($leaveStatusStats);
                new Chart(leaveCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Approved', 'Pending', 'Rejected'],
                        datasets: [{
                            data: [leaveData.approved || 0, leaveData.pending || 0, leaveData.rejected || 0],
                            backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        plugins: {
                            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 15 } }
                        }
                    }
                });
            }
        });

        function scrollSlider(direction) {
            const slider = document.getElementById('projectSlider');
            const scrollAmount = 340;
            slider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
        }
    </script>
</body>
</html>
