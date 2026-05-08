<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>ZenTeams | Management Reports</title>
    <style>
        .report-glass-card {
            background: white;
            border-radius: 24px;
            padding: 1.75rem;
            border: 1px solid #f1f5f9;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            height: 100%;
        }

        .report-glass-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .metric-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .table-premium-container {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.04);
        }

        .table-premium thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1.25rem 1.5rem;
            border: none;
        }

        .table-premium tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f8fafc;
            color: #1e293b;
        }

        .progress-premium {
            height: 8px;
            border-radius: 10px;
            background-color: #f1f5f9;
            overflow: hidden;
        }

        .stat-badge-premium {
            padding: 0.35rem 0.85rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        @media (max-width: 992px) {
            .table-premium thead { display: none; }
            .table-premium tbody tr { display: block; padding: 1.5rem; border-bottom: 8px solid #f8fafc; }
            .table-premium tbody td { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border: none; text-align: right; }
            .table-premium tbody td::before { content: attr(data-label); font-weight: 700; color: #64748b; text-align: left; margin-right: 1rem; }
        }
    </style>
</head>

<body class="bg-light">
    @include('Project_Manager.header')
    
    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                <div class="text-center text-md-start">
                    <h1 class="h2 fw-bold text-dark mb-1">Management Reports</h1>
                    <p class="text-secondary mb-0">High-fidelity overview of team operational metrics and project health</p>
                </div>
                <div class="mt-4 mt-md-0">
                    <a href="{{ route('manager.report.export') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                        <i class="fas fa-file-export"></i>
                        <span>Export Analytics</span>
                    </a>
                </div>
            </div>

            <!-- Global KPI Grid -->
            <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
                <div class="col-12 col-md-4">
                    <div class="report-glass-card">
                        <div class="metric-icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-users-viewfinder fa-lg"></i>
                        </div>
                        <div class="small text-muted fw-bold text-uppercase mb-1">Attendance Precision</div>
                        <div class="h3 fw-bold text-dark mb-2">{{ $attendanceStats['present_today'] }} / {{ $totalTeamMembers }}</div>
                        <div class="d-flex gap-3 small fw-semibold">
                            <span class="text-success"><i class="fas fa-circle me-1 small"></i>{{ $attendanceStats['present_today'] }} Present</span>
                            <span class="text-danger"><i class="fas fa-circle me-1 small"></i>{{ $attendanceStats['absent_today'] }} Absent</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="report-glass-card">
                        <div class="metric-icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-calendar-day fa-lg"></i>
                        </div>
                        <div class="small text-muted fw-bold text-uppercase mb-1">Capacity Status</div>
                        <div class="h3 fw-bold text-dark mb-2">{{ $leaveStats['on_leave_today'] }} On Leave</div>
                        <div class="small text-secondary fw-semibold">
                            <i class="fas fa-info-circle me-1"></i>{{ $leaveStats['pending_requests'] }} requests awaiting review
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="report-glass-card">
                        <div class="metric-icon-box bg-success bg-opacity-10 text-success">
                            <i class="fas fa-bolt-lightning fa-lg"></i>
                        </div>
                        <div class="small text-muted fw-bold text-uppercase mb-1">Team Velocity</div>
                        <div class="h3 fw-bold text-dark mb-2">{{ $attendanceStats['avg_check_in_formatted'] }}</div>
                        <div class="small text-secondary fw-semibold">
                            Average check-in time efficiency
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deep Dive Analytics -->
            <div class="row g-4 mb-5 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                <!-- Project Composition -->
                <div class="col-lg-7">
                    <div class="report-glass-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                <i class="fas fa-chart-pie text-primary"></i>Portfolio Distribution
                            </h5>
                        </div>
                        <div class="row g-4">
                            @foreach(['active', 'on_hold', 'completed', 'cancelled'] as $status)
                                @php
                                    $count = $statusStats[$status] ?? 0;
                                    $total = $statusStats->sum();
                                    $percent = $total > 0 ? ($count / $total) * 100 : 0;
                                    $theme = match($status) {
                                        'active' => ['color' => '#10b981', 'bg' => 'bg-success'],
                                        'on_hold' => ['color' => '#f59e0b', 'bg' => 'bg-warning'],
                                        'completed' => ['color' => '#3b82f6', 'bg' => 'bg-primary'],
                                        'cancelled' => ['color' => '#ef4444', 'bg' => 'bg-danger'],
                                        default => ['color' => '#64748b', 'bg' => 'bg-secondary']
                                    };
                                @endphp
                                <div class="col-6">
                                    <div class="p-3 border border-light rounded-4 bg-light bg-opacity-25">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="small fw-bold text-secondary text-uppercase">{{ str_replace('_', ' ', $status) }}</span>
                                            <span class="small fw-bold text-dark">{{ $count }}</span>
                                        </div>
                                        <div class="progress-premium">
                                            <div class="progress-bar {{ $theme['bg'] }}" style="width: {{ $percent }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Critical Timelines -->
                <div class="col-lg-5">
                    <div class="report-glass-card">
                        <h5 class="fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                            <i class="fas fa-hourglass-start text-danger"></i>Imminent Milestones
                        </h5>
                        <div class="timeline-compact">
                            @forelse($projectsEndingSoon as $project)
                                <div class="d-flex align-items-center justify-content-between p-3 rounded-4 bg-danger bg-opacity-10 mb-3 border border-danger border-opacity-10">
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $project->name }}</div>
                                        <div class="smaller text-danger fw-bold text-uppercase">Target: {{ $project->end_date->format('M d') }}</div>
                                    </div>
                                    <div class="badge bg-danger rounded-pill px-3 py-2">
                                        @php $daysLeft = ceil(now()->diffInHours($project->end_date, false) / 24); @endphp
                                        {{ max(0, $daysLeft) }} Days
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex p-3 mb-3">
                                        <i class="fas fa-shield-check fa-2x"></i>
                                    </div>
                                    <p class="text-muted small fw-bold">All timelines stable</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resource Portfolio Grid -->
            <div class="table-premium-container animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">Managed Portfolio Asset List</h5>
                    <div class="stat-badge-premium bg-light text-dark border">
                        <i class="fas fa-layers-group small text-primary"></i>
                        {{ $managedProjects->count() }} Projects Under Supervision
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-premium mb-0" aria-label="Detailed Project Portfolio">
                        <thead>
                            <tr>
                                <th>Strategic Initiative</th>
                                <th>Operational Status</th>
                                <th>Lifecycle Timeline</th>
                                <th class="text-center">Resource Count</th>
                                <th class="text-end">Temporal Drift</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($managedProjects as $project)
                                <tr>
                                    <td data-label="Strategic Initiative">
                                        <div class="fw-bold text-dark">{{ $project->name }}</div>
                                        <div class="smaller text-muted text-truncate" style="max-width: 250px;">{{ $project->description }}</div>
                                    </td>
                                    <td data-label="Operational Status">
                                        {!! $project->status_badge !!}
                                    </td>
                                    <td data-label="Lifecycle Timeline">
                                        <div class="small fw-bold text-dark">
                                            {{ $project->start_date->format('d M') }} — {{ $project->end_date->format('d M, Y') }}
                                        </div>
                                    </td>
                                    <td data-label="Resource Count" class="text-center">
                                        <span class="badge bg-light text-primary border rounded-pill px-3">
                                            {{ $project->getTeamSize() }} Members
                                        </span>
                                    </td>
                                    <td data-label="Temporal Drift" class="text-end">
                                        @php
                                            $daysRemaining = ceil(now()->diffInHours($project->end_date, false) / 24);
                                        @endphp
                                        @if($project->is_overdue || $daysRemaining < 0)
                                            <span class="text-danger small fw-bold d-flex align-items-center justify-content-end gap-1">
                                                <i class="fas fa-triangle-exclamation"></i>Critical Overdue
                                            </span>
                                        @elseif($daysRemaining == 0)
                                            <span class="text-warning small fw-bold d-flex align-items-center justify-content-end gap-1">
                                                <i class="fas fa-stopwatch"></i>Deadline Today
                                            </span>
                                        @elseif($daysRemaining < 7)
                                            <span class="text-warning small fw-bold">{{ $daysRemaining }} Days Left</span>
                                        @else
                                            <span class="text-success small fw-bold">{{ $daysRemaining }} Days Left</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($managedProjects->hasPages())
                <div class="p-4 border-top d-flex justify-content-center">
                    {{ $managedProjects->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>