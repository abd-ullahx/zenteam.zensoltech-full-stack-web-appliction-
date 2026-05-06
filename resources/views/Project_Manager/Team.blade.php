<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Team Management</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Team Management</h1>
                    <p class="text-muted mb-0">Manage your team members, workload, and performance</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary fs-6">{{ $statistics['total_members'] ?? 0 }} Members</span>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card stat-card primary border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Active Members</p>
                                    <h3 class="fw-bold mb-0" id="stat-active-members">{{ $statistics['active_members'] ?? 0 }}</h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-users text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card stat-card success border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Total Projects</p>
                                    <h3 class="fw-bold mb-0">{{ $projects->count() ?? 0 }}</h3>
                                </div>
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-project-diagram text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card stat-card warning border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Departments</p>
                                    <h3 class="fw-bold mb-0">{{ $departments->count() ?? 0 }}</h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-sitemap text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card stat-card danger border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Present Today</p>
                                    <h3 class="fw-bold mb-0">{{ $attendanceOverview['present_today'] ?? 0 }}</h3>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-user-check text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Attendance Overview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-primary"></i>Team Attendance Overview - {{ now()->format('M d, Y') }}</h5>
                    <div class="row g-4">
                        <div class="col-6 col-lg">
                            <div class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle mb-2" style="width: 60px; height: 60px;">
                                    <i class="fas fa-user-check text-success fs-4"></i>
                                </div>
                                <p class="text-muted small mb-1">Present Today</p>
                                <p class="fs-4 fw-bold text-dark mb-0" id="attendance-present">
                                    {{ $attendanceOverview['present_today'] ?? 0 }}/{{ $attendanceOverview['total_team'] ?? 0 }}
                                </p>
                            </div>
                        </div>
                        <div class="col-6 col-lg">
                            <div class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 rounded-circle mb-2" style="width: 60px; height: 60px;">
                                    <i class="fas fa-clock text-info fs-4"></i>
                                </div>
                                <p class="text-muted small mb-1">Average Hours</p>
                                <p class="fs-4 fw-bold text-dark mb-0" id="attendance-avg-hours">{{ $attendanceOverview['average_hours'] ?? '0.0' }} hrs</p>
                            </div>
                        </div>
                        <div class="col-6 col-lg">
                            <div class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle mb-2" style="width: 60px; height: 60px;">
                                    <i class="fas fa-umbrella-beach text-primary fs-4"></i>
                                </div>
                                <p class="text-muted small mb-1">On Leave</p>
                                <p class="fs-4 fw-bold text-dark mb-0" id="attendance-leave">{{ $attendanceOverview['on_leave'] ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="col-6 col-lg">
                            <div class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 rounded-circle mb-2" style="width: 60px; height: 60px;">
                                    <i class="fas fa-user-clock text-warning fs-4"></i>
                                </div>
                                <p class="text-muted small mb-1">Late Arrivals</p>
                                <p class="fs-4 fw-bold text-dark mb-0" id="attendance-late">{{ $attendanceOverview['late_arrivals'] ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="col-6 col-lg">
                            <div class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle mb-2" style="width: 60px; height: 60px;">
                                    <i class="fas fa-user-times text-danger fs-4"></i>
                                </div>
                                <p class="text-muted small mb-1">Absent</p>
                                <p class="fs-4 fw-bold text-dark mb-0" id="attendance-absent">{{ $attendanceOverview['absent'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="filter-section mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="small text-muted mb-1">Search Members</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Name, email, position...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="small text-muted mb-1">Project</label>
                        <select class="form-select" id="projectFilter">
                            <option value="">All Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small text-muted mb-1">Department</label>
                        <select class="form-select" id="departmentFilter">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department }}">{{ $department }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small text-muted mb-1">Status</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small text-muted mb-1">Sort By</label>
                        <select class="form-select" id="sortBy">
                            <option value="name">Name</option>
                            <option value="status">Status</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-outline-secondary w-100" id="refreshBtn" title="Refresh Data">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Team Members Grid -->
            <div id="teamMembersContainer" class="row g-4">
                @forelse($teamMembers as $member)
                    <div class="col-md-6 col-xl-4 team-member-card" data-member-id="{{ $member['id'] }}">
                        <div class="card team-card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <!-- Member Header -->
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    @if($member['avatar'])
                                        <img src="{{ $member['avatar'] }}" alt="{{ $member['name'] }}" class="member-avatar">
                                    @else
                                        <div class="avatar-placeholder">
                                            {{ collect(explode(' ', $member['name']))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                        </div>
                                    @endif
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h5 class="fw-bold text-dark mb-1 text-truncate">{{ $member['name'] }}</h5>
                                                <p class="text-muted small mb-0">{{ $member['position'] }}</p>
                                            </div>
                                            @if($member['on_leave'])
                                                <span class="status-badge status-leave">On Leave</span>
                                            @elseif($member['attendance_today'])
                                                @if($member['attendance_today']['status'] === 'present')
                                                    <span class="status-badge status-present">Present</span>
                                                @elseif($member['attendance_today']['status'] === 'late')
                                                    <span class="status-badge status-late">Late</span>
                                                @else
                                                    <span class="status-badge status-absent">Absent</span>
                                                @endif
                                            @else
                                                <span class="status-badge status-absent">Absent</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Member Info -->
                                <div class="mb-3">
                                    <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                        <i class="far fa-envelope fa-fw"></i>
                                        <span class="text-truncate">{{ $member['email'] }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                        <i class="fas fa-building fa-fw"></i>
                                        <span>{{ $member['department'] }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                        <i class="far fa-folder fa-fw"></i>
                                        <span>{{ $member['active_projects'] }} active projects</span>
                                    </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="fas fa-check-circle fa-fw text-success"></i>
                                    <span>Active team member</span>
                                </div>
                                </div>



                                <!-- Action Buttons -->
                                <div class="d-flex gap-2">
                                    <a href="{{ route('manager.team.show', $member['id']) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="showMemberDetails({{ $member['id'] }})" data-bs-toggle="modal" data-bs-target="#memberModal">
                                        <i class="fas fa-chart-bar"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No team members found</h5>
                            <p class="text-muted small">You don't have any team members assigned to your projects yet.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Member Details Modal -->
    <div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Member Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="memberModalBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted mt-2">Loading member details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://unpkg.com/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script src="{{ asset('js/manager.js') }}"></script>
    <script>
        window.Pusher = Pusher;
    </script>
</body>
</html>
