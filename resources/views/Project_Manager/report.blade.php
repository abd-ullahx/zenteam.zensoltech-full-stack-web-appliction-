<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Management Reports</title>
    <style>
        .report-section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .report-section-title i {
            color: #4361ee;
        }
        .metric-card {
            border: none;
            border-radius: 16px;
            padding: 1.5rem;
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .metric-card:hover {
            transform: translateY(-5px);
        }
        .metric-label {
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        .metric-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0.5rem 0;
        }
        .metric-sub {
            font-size: 0.75rem;
            font-weight: 500;
        }
        .progress-thin {
            height: 6px;
            border-radius: 3px;
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    
    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Management Reports</h1>
                    <p class="text-muted mb-0">Overview of team attendance, leaves, and project health</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('manager.report.export') }}" class="btn btn-primary">
                        <i class="fas fa-file-export me-2"></i>Export Excel
                    </a>
                </div>
            </div>

            <!-- Top Row: Real-time Team Metrics -->
            <div class="row g-4 mb-5">
                <!-- Attendance Today -->
                <div class="col-md-4">
                    <div class="metric-card">
                        <div class="metric-label">Team Attendance Today</div>
                        <div class="metric-value">{{ $attendanceStats['present_today'] }}/{{ $totalTeamMembers }}</div>
                        <div class="d-flex align-items-center gap-3 metric-sub">
                            <span class="text-success"><i class="fas fa-check-circle me-1"></i>{{ $attendanceStats['present_today'] }} Present</span>
                            <span class="text-warning"><i class="fas fa-clock me-1"></i>{{ $attendanceStats['late_today'] }} Late</span>
                            <span class="text-danger"><i class="fas fa-times-circle me-1"></i>{{ $attendanceStats['absent_today'] }} Absent</span>
                        </div>
                    </div>
                </div>

                <!-- Leave Status -->
                <div class="col-md-4">
                    <div class="metric-card">
                        <div class="metric-label">Leave Status</div>
                        <div class="metric-value">{{ $leaveStats['on_leave_today'] }} On Leave</div>
                        <div class="d-flex align-items-center justify-content-between metric-sub">
                            <span class="text-muted">Pending Requests: <strong>{{ $leaveStats['pending_requests'] }}</strong></span>
                            <span class="text-primary">Approved this month: <strong>{{ $leaveStats['approved_this_month'] }} days</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Team Productivity Indicator (Based on Check-in) -->
                <div class="col-md-4">
                    <div class="metric-card">
                        <div class="metric-label">Team Engagement</div>
                        <div class="metric-value">{{ $attendanceStats['avg_check_in_formatted'] }}</div>
                        <div class="metric-sub text-muted">Average check-in time this month</div>
                    </div>
                </div>
            </div>

            <!-- Middle Row: Analytics -->
            <div class="row g-4 mb-5">
                <!-- Project Status Distribution -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="report-section-title"><i class="fas fa-chart-pie"></i>Project Status Overview</h5>
                            <div class="d-flex flex-column gap-3 mt-4">
                                @foreach(['active', 'on_hold', 'completed', 'cancelled'] as $status)
                                    @php
                                        $count = $statusStats[$status] ?? 0;
                                        $total = $statusStats->sum();
                                        $percent = $total > 0 ? ($count / $total) * 100 : 0;
                                        $color = match($status) {
                                            'active' => '#10b981',
                                            'on_hold' => '#f59e0b',
                                            'completed' => '#3b82f6',
                                            'cancelled' => '#ef4444',
                                            default => '#64748b'
                                        };
                                        $bgClass = match($status) {
                                            'active' => 'bg-success',
                                            'on_hold' => 'bg-warning',
                                            'completed' => 'bg-primary',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-capitalize small fw-bold text-secondary">{{ str_replace('_', ' ', $status) }}</span>
                                            <span class="badge {{ $bgClass }} rounded-pill">{{ $count }}</span>
                                        </div>
                                        <div class="progress progress-thin">
                                            <div class="progress-bar {{ $bgClass }}" style="width: {{ $percent }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Deadlines -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="report-section-title"><i class="fas fa-hourglass-half"></i>Upcoming Deadlines (Next 14 Days)</h5>
                            <div class="mt-4">
                                        @forelse($projectsEndingSoon as $project)
                                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3 border-start border-4 border-warning">
                                        <div>
                                            <div class="fw-bold text-dark">{{ $project->name }}</div>
                                            <div class="small text-muted">Ends on: {{ $project->end_date->format('M d, Y') }}</div>
                                        </div>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            @php
                                                $daysLeft = ceil(now()->diffInHours($project->end_date, false) / 24);
                                            @endphp
                                            {{ max(0, $daysLeft) }} days left
                                        </span>
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x text-success opacity-25 mb-3"></i>
                                        <p class="text-muted">No immediate deadlines approaching.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Detailed Table -->
            <div class="row g-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-0">
                            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold text-dark mb-0">Managed Projects Portfolio</h5>
                                <div class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">
                                    {{ $managedProjects->count() }} Total Managed Projects
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Project Name & Description</th>
                                            <th>Status</th>
                                            <th>Timeline</th>
                                            <th class="text-center">Team Size</th>
                                            <th class="pe-4 text-end">Time Remaining</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($managedProjects as $project)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold text-dark">{{ $project->name }}</div>
                                                    <div class="text-muted small text-truncate" style="max-width: 300px;">{{ $project->description }}</div>
                                                </td>
                                                <td>{!! $project->status_badge !!}</td>
                                                <td>
                                                    <div class="small fw-medium">{{ $project->start_date->format('d M') }} - {{ $project->end_date->format('d M, Y') }}</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="avatar-group d-flex justify-content-center">
                                                        <span class="badge rounded-pill bg-light text-dark border fw-bold">
                                                            {{ $project->getTeamSize() }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    @php
                                                        $daysRemaining = ceil(now()->diffInHours($project->end_date, false) / 24);
                                                    @endphp
                                                    @if($project->is_overdue || $daysRemaining < 0)
                                                        <span class="text-danger small fw-bold"><i class="fas fa-exclamation-triangle me-1"></i>Overdue</span>
                                                    @elseif($daysRemaining == 0)
                                                        <span class="text-warning small fw-bold"><i class="fas fa-clock me-1"></i>Due Today</span>
                                                    @elseif($daysRemaining < 7)
                                                        <span class="text-warning small fw-bold"><i class="fas fa-clock me-1"></i>{{ $daysRemaining }} Days Left</span>
                                                    @else
                                                        <span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i>{{ $daysRemaining }} Days Left</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>