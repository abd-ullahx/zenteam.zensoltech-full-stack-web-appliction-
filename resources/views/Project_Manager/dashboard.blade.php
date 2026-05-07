<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Zen Teams | Manager Dashboard</title>
    <style>
        /* Project Slider Styles */
        .project-slider-container {
            position: relative;
            margin: 0 -10px;
        }
        
        .project-slider {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 20px;
            padding: 10px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .project-slider::-webkit-scrollbar {
            display: none;
        }
        
        .project-slide {
            flex: 0 0 calc(50% - 10px);
            min-width: 300px;
        }
        
        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
        }
        
        .slider-arrow:hover {
            background: #f8fafc;
            color: #3B82F6;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .slider-arrow.left { left: -20px; }
        .slider-arrow.right { right: -20px; }
        
        .transition-all { transition: all 0.3s ease; }
        .hover-translate-y:hover { transform: translateY(-5px); }
        
        @media (max-width: 992px) {
            .project-slide {
                flex: 0 0 100%;
            }
            .slider-arrow {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Dashboard</h1>
                    <p class="text-muted mb-0">Real-time performance and task analytics</p>
                </div>
            </div>

            <!-- Stats Cards Row -->
            <div class="row g-4 mb-4">
                <!-- Active Projects -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-blue">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <span class="badge badge-soft-success">Active</span>
                        </div>
                        <div class="stat-label">Active Projects</div>
                        <div class="stat-value">{{ $stats['active_projects'] ?? 0 }}</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-primary" style="width: {{ $stats['total_projects'] > 0 ? ($stats['active_projects'] / $stats['total_projects']) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Projects -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-orange">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <span class="badge bg-warning-subtle text-warning rounded-pill">Total</span>
                        </div>
                        <div class="stat-label">Total Projects</div>
                        <div class="stat-value">{{ $stats['total_projects'] ?? 0 }}</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-warning" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Attendance Status -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-green">
                                <i class="fas fa-user-clock"></i>
                            </div>
                            <span class="badge badge-soft-success">Today</span>
                        </div>
                        <div class="stat-label">My Attendance</div>
                        <div class="stat-value text-capitalize">{{ $stats['attendance_status'] }}</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: {{ $stats['attendance_status'] !== 'Absent' ? 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Pending Requests -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-red">
                                <i class="fas fa-file-signature"></i>
                            </div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill">Action</span>
                        </div>
                        <div class="stat-label">My Pending Requests</div>
                        <div class="stat-value">{{ $stats['pending_requests'] ?? 0 }}</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-danger" style="width: {{ $stats['pending_requests'] > 0 ? 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <!-- Attendance Trend Chart -->
                <div class="col-lg-8">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-semibold mb-0">My Attendance History</h5>
                                <small class="text-muted">Last 7 Days</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <canvas id="attendanceTrendChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Leave Distribution Pie Chart -->
                <div class="col-lg-4">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">My Leave Overview</h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <canvas id="leaveDistributionChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Progress Section -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="glass-card p-4 border-0 shadow-sm rounded-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                            <div>
                                <h5 class="fw-800 text-dark mb-1">Project Progress</h5>
                                <p class="text-muted small mb-0">Tracking milestones and task completion</p>
                            </div>
                            <a href="{{ route('manager.project') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                <i class="fas fa-plus me-1"></i> New Project
                            </a>
                        </div>
                        
                        <div class="project-slider-container">
                            @if(count($projects) > 2)
                            <div class="slider-arrow left" id="prevProject">
                                <i class="fas fa-chevron-left"></i>
                            </div>
                            <div class="slider-arrow right" id="nextProject">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                            @endif
                            
                            <div class="project-slider" id="projectSlider">
                                @forelse($projects as $project)
                                <div class="project-slide">
                                    <div class="p-4 rounded-4 bg-white border shadow-sm hover-translate-y transition-all h-100">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1">{{ $project->name }}</h6>
                                                <div class="d-flex align-items-center gap-2">
                                                    {!! $project->status_badge !!}
                                                    <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i>Due {{ $project->end_date ? $project->end_date->format('M d, Y') : 'N/A' }}</span>
                                                </div>
                                            </div>
                                            @php
                                                $remainingDays = $project->end_date ? today()->diffInDays($project->end_date, false) : null;
                                            @endphp
                                            <div class="text-end">
                                                {!! $project->priority_badge !!}
                                            </div>
                                        </div>

                                        <div class="mb-3 text-muted small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 40px;">
                                            {{ $project->description ?: 'No description provided for this project.' }}
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center pt-2">
                                            <div class="d-flex gap-4">
                                                <div class="text-center">
                                                    <span class="d-block fw-bold text-dark small">{{ $project->teamMembers()->count() }}</span>
                                                    <small class="text-muted smaller">Team</small>
                                                </div>
                                                @if($remainingDays !== null)
                                                <div class="text-center">
                                                    <span class="d-block fw-bold text-{{ $remainingDays < 5 ? 'danger' : 'warning' }} small">{{ max(0, $remainingDays) }}</span>
                                                    <small class="text-muted smaller">Days left</small>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-folder-open text-light fs-1"></i>
                                    </div>
                                    <h6 class="text-muted">No active projects to display</h6>
                                    <p class="text-muted small">Start by creating your first project milestone</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Operational Summary -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="glass-card p-4 border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-0 mb-4 px-2">
                            <h5 class="fw-800 text-dark mb-1">Operational Summary</h5>
                            <p class="text-muted small mb-0">Aggregate team and project performance metrics</p>
                        </div>
                        <div class="row g-4">
                            <div class="col-6 col-md-3">
                                <div class="text-center p-3 rounded-4 bg-light bg-opacity-50">
                                    <div class="stat-icon-modern bg-gradient-blue mx-auto mb-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-layer-group"></i>
                                    </div>
                                    <p class="text-muted small mb-1">Active Projects</p>
                                    <h4 class="fw-800 text-dark mb-0">{{ $stats['active_projects'] ?? 0 }}</h4>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-center p-3 rounded-4 bg-light bg-opacity-50">
                                    <div class="stat-icon-modern bg-gradient-green mx-auto mb-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <p class="text-muted small mb-1">Managed Team</p>
                                    <h4 class="fw-800 text-dark mb-0">{{ $stats['team_members_count'] ?? 0 }}</h4>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-center p-3 rounded-4 bg-light bg-opacity-50">
                                    <div class="stat-icon-modern bg-gradient-orange mx-auto mb-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <p class="text-muted small mb-1">Avg. Progress</p>
                                    <h4 class="fw-800 text-dark mb-0">{{ $stats['avg_progress'] ?? 0 }}%</h4>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-center p-3 rounded-4 bg-light bg-opacity-50">
                                    <div class="stat-icon-modern bg-gradient-red mx-auto mb-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <p class="text-muted small mb-1">Overdue Tasks</p>
                                    <h4 class="fw-800 text-danger mb-0">{{ $stats['overdue_tasks'] ?? 0 }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Manager Dashboard Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Attendance Trend Chart
            const attendanceCtx = document.getElementById('attendanceTrendChart');
            if (attendanceCtx) {
                const trendData = @json($attendanceTrend);
                new Chart(attendanceCtx, {
                    type: 'line',
                    data: {
                        labels: trendData.map(item => item.day),
                        datasets: [{
                            label: 'My Presence',
                            data: trendData.map(item => item.count),
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#3B82F6',
                            pointBorderColor: '#fff',
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            }
            
            // Leave Distribution Chart
            const leaveCtx = document.getElementById('leaveDistributionChart');
            if (leaveCtx) {
                const leaveData = @json($leaveStatusStats);
                new Chart(leaveCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Approved', 'Pending', 'Rejected'],
                        datasets: [{
                            data: [
                                leaveData.approved || 0,
                                leaveData.pending || 0,
                                leaveData.rejected || 0
                            ],
                            backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                            borderWidth: 0,
                            hoverOffset: 10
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
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }
            
            // Project Slider Navigation
            const slider = document.getElementById('projectSlider');
            const prevBtn = document.getElementById('prevProject');
            const nextBtn = document.getElementById('nextProject');
            
            if (slider && prevBtn && nextBtn) {
                const scrollAmount = slider.offsetWidth / 2;
                
                prevBtn.addEventListener('click', () => {
                    slider.scrollBy({
                        left: -scrollAmount,
                        behavior: 'smooth'
                    });
                });
                
                nextBtn.addEventListener('click', () => {
                    slider.scrollBy({
                        left: scrollAmount,
                        behavior: 'smooth'
                    });
                });
                
                // Hide/show arrows based on scroll position
                slider.addEventListener('scroll', () => {
                    const maxScroll = slider.scrollWidth - slider.clientWidth;
                    prevBtn.style.opacity = slider.scrollLeft > 0 ? '1' : '0.3';
                    nextBtn.style.opacity = slider.scrollLeft >= maxScroll ? '0.3' : '1';
                });
            }
        });
    </script>
</body>
</html>
