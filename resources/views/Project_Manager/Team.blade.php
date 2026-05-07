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
    <style>
        :root {
            --primary-color: #2563eb;
            --table-border: #e2e8f0;
            --table-hover: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }
        .pro-table-container {
            background: #fff;
            border: 1px solid var(--table-border);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .pro-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .pro-table thead {
            background: #f8fafc;
            border-bottom: 1px solid var(--table-border);
        }
        .pro-table th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
        }
        .pro-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--table-border);
            vertical-align: middle;
        }
        .pro-table tr:hover { background: var(--table-hover); }
        
        .member-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .member-avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            object-fit: cover;
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        .dot-active { background: #10b981; }
        .dot-inactive { background: #94a3b8; }
        .dot-late { background: #f59e0b; }
        
        .stat-mini-card {
            padding: 16px;
            border: 1px solid var(--table-border);
            border-radius: 8px;
            background: #fff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .filter-pro {
            background: #fff;
            border: 1px solid var(--table-border);
            border-radius: 8px;
            padding: 16px;
        }
    </style>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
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

            <!-- Statistics Mini Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-users text-primary"></i>
                        <div>
                            <div class="text-muted smaller">Total Members</div>
                            <div class="fw-bold">{{ $statistics['total_members'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-user-check text-success"></i>
                        <div>
                            <div class="text-muted smaller">Active Now</div>
                            <div class="fw-bold" id="stat-active-members">{{ $statistics['active_members'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-project-diagram text-info"></i>
                        <div>
                            <div class="text-muted smaller">Projects</div>
                            <div class="fw-bold">{{ $projects->count() ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Workforce Analytics Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md">
                    <div class="stat-mini-card">
                        <i class="fas fa-users text-primary"></i>
                        <div>
                            <div class="pro-text-muted">Presence</div>
                            <div class="pro-heading fs-6" id="attendance-present">
                                {{ $attendanceOverview['present_today'] ?? 0 }}/{{ $attendanceOverview['total_team'] ?? 0 }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-mini-card">
                        <i class="fas fa-hourglass-half text-info"></i>
                        <div>
                            <div class="pro-text-muted">Avg. Hours</div>
                            <div class="pro-heading fs-6" id="attendance-avg-hours">{{ $attendanceOverview['average_hours'] ?? '0.0' }}h</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-mini-card">
                        <i class="fas fa-calendar-alt text-warning"></i>
                        <div>
                            <div class="pro-text-muted">On Leave</div>
                            <div class="pro-heading fs-6" id="attendance-leave">{{ $attendanceOverview['on_leave'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-mini-card">
                        <i class="fas fa-clock text-danger"></i>
                        <div>
                            <div class="pro-text-muted">Late</div>
                            <div class="pro-heading fs-6" id="attendance-late">{{ $attendanceOverview['late_arrivals'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md">
                    <div class="stat-mini-card border-danger">
                        <i class="fas fa-user-times text-danger"></i>
                        <div>
                            <div class="pro-text-muted">Absent</div>
                            <div class="pro-heading fs-6 text-danger" id="attendance-absent">{{ $attendanceOverview['absent'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters Area -->
            <div class="filter-pro mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group input-group-pro p-1">
                            <span class="input-group-text border-0 bg-transparent"><i class="fas fa-search pro-text-muted"></i></span>
                            <input type="text" id="searchInput" class="form-control" placeholder="Search talent... (Press Enter)">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select id="departmentFilter" class="form-select pro-input">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="projectFilter" class="form-select pro-input">
                            <option value="">All Initiatives</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="statusFilter" class="form-select pro-input">
                            <option value="">Availability</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button id="refreshBtn" class="btn btn-outline-secondary w-100 pro-input">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Team Members Table -->
            <div class="pro-table-container mb-5">
                <table class="pro-table">
                    <thead>
                        <tr>
                            <th>Resource</th>
                            <th>Functional Role</th>
                            <th>Status</th>
                            <th>Allocation</th>
                            <th>Attendance</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="teamMembersContainer">
                        @forelse($teamMembers as $member)
                        <tr class="team-member-row" data-member-id="{{ $member['id'] }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($member['avatar'])
                                        <img src="{{ $member['avatar'] }}" alt="{{ $member['name'] }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center fw-bold smaller" style="width: 32px; height: 32px;">
                                            {{ collect(explode(' ', $member['name']))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $member['name'] }}</div>
                                        <div class="pro-text-muted smaller">UID: {{ $member['employee_id'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark smaller">{{ $member['position'] }}</div>
                                <div class="pro-text-muted smaller">{{ $member['department'] }}</div>
                            </td>
                            <td>
                                <span class="status-chip {{ $member['status'] === 'active' ? 'chip-active' : 'chip-planning' }}">
                                    {{ ucfirst($member['status']) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark smaller">{{ $member['active_projects'] }} Initiatives</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center smaller fw-bold">
                                    <span class="status-dot {{ $member['on_leave'] ? 'dot-late' : ($member['attendance_today'] ? 'dot-active' : 'dot-inactive') }} me-2"></span>
                                    <span class="text-dark">{{ $member['on_leave'] ? 'On Leave' : ($member['attendance_today'] ? ucfirst($member['attendance_today']['status']) : 'Offline') }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('manager.team.show', $member['id']) }}" class="btn btn-sm btn-outline-secondary" title="View Profile">
                                        <i class="fas fa-user-circle"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="showMemberDetails({{ $member['id'] }})" data-bs-toggle="modal" data-bs-target="#memberModal" title="Analytics">
                                        <i class="fas fa-chart-bar"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-users-slash fa-2x text-muted mb-3 d-block"></i>
                                <h6 class="text-muted">No organizational resources found</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
