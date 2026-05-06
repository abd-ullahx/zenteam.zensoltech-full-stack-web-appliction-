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
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content">
        <div class="container-fluid py-4">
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
                            <span class="badge badge-soft-success">+{{ rand(5, 20) }}%</span>
                        </div>
                        <div class="stat-label">Active Projects</div>
                        <div class="stat-value">{{ $stats['active_projects'] ?? 0 }}</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-primary" style="width: {{ min(100, ($stats['active_projects'] / max(1, $stats['active_projects'] + 5)) * 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tasks Pending -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-orange">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <span class="badge bg-warning-subtle text-warning rounded-pill">Pending</span>
                        </div>
                        <div class="stat-label">Total Projects</div>
                        <div class="stat-value">{{ $stats['total_projects'] ?? 0 }}</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($stats['total_projects'] ?? 0) > 0 ? (($stats['active_projects'] ?? 0) / $stats['total_projects']) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Members -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-green">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="badge badge-soft-success">Active</span>
                        </div>
                        <div class="stat-label">Team Members</div>
                        <div class="stat-value">-</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Requests -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill">Action</span>
                        </div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value">-</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-danger" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <!-- Completion Rate Chart -->
                <div class="col-lg-8">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-semibold mb-0">Completion Rate</h5>
                                <select class="form-select form-select-sm" style="width: auto;">
                                    <option>Last 7 Days</option>
                                    <option>Last 30 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <canvas id="completionChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Task Status Pie Chart -->
                <div class="col-lg-4">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Task Status</h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <canvas id="taskStatusChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Progress Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="chart-card">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Project Progress</h5>
                        </div>
                        <div class="card-body p-4">
                            @forelse($projects as $project)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-medium">{{ $project->name }}</span>
                                    <span class="badge bg-{{ $project->status === 'active' ? 'success' : ($project->status === 'completed' ? 'primary' : 'warning') }}">{{ ucfirst($project->status) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mt-1">
                                    <small class="text-muted">Created: {{ $project->created_at->format('M d, Y') }}</small>
                                    <small class="text-muted">Deadline: {{ $project->deadline?->format('M d, Y') ?? 'N/A' }}</small>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <p class="text-muted mb-0">No active projects found</p>
                                <a href="{{ route('manager.project') }}" class="btn btn-primary btn-sm mt-2">Create Project</a>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Performance Summary -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-card">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Team Performance Summary</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <p class="text-muted small mb-1">Active Projects</p>
                                    <p class="fs-3 fw-bold text-dark mb-0">{{ $stats['active_projects'] ?? 0 }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-muted small mb-1">Total Projects</p>
                                    <p class="fs-3 fw-bold text-dark mb-0">{{ $stats['total_projects'] ?? 0 }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-muted small mb-1">Team Members</p>
                                    <p class="fs-3 fw-bold text-dark mb-0">-</p>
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
            // Completion Rate Chart
            const completionCtx = document.getElementById('completionChart');
            if (completionCtx) {
                new Chart(completionCtx, {
                    type: 'line',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Tasks Completed',
                            data: [12, 19, 15, 25, 22, 30, 28],
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4
                        }, {
                            label: 'Tasks Created',
                            data: [8, 15, 12, 20, 18, 25, 22],
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            
            // Task Status Chart
            const taskStatusCtx = document.getElementById('taskStatusChart');
            if (taskStatusCtx) {
                new Chart(taskStatusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Completed', 'Pending', 'On Hold'],
                        datasets: [{
                            data: [{{ $stats['active_projects'] ?? 0 }}, {{ $stats['completed_projects'] ?? 0 }}, {{ $stats['pending_projects'] ?? 0 }}, {{ $stats['on_hold_projects'] ?? 0 }}],
                            backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#6B7280'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
