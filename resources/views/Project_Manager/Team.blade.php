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
    <title>ZenTeams | Team Portfolio</title>
    <style>
        :root {
            --team-primary: #23428E;
            --glass-white: rgba(255, 255, 255, 0.95);
        }

        .team-directory-container {
            background: var(--glass-white);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .talent-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .talent-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .directory-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .directory-table tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .initial-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #23428E, #3B82F6);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .status-pill {
            padding: 0.4rem 0.75rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pill-active { background: #dcfce7; color: #166534; }
        .pill-offline { background: #f1f5f9; color: #475569; }
        .pill-leave { background: #fef3c7; color: #92400e; }

        @media (max-width: 992px) {
            .directory-table thead { display: none; }
            .directory-table tbody tr {
                display: block;
                padding: 1rem;
                border-bottom: 8px solid #f8fafc;
            }
            .directory-table tbody td {
                display: flex;
                justify-content: space-between;
                padding: 0.5rem 0;
                border: none;
                text-align: right;
            }
            .directory-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                text-align: left;
                color: #64748b;
            }
        }
    </style>
</head>

<body class="bg-light">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                <div class="text-center text-md-start">
                    <h1 class="h2 fw-bold text-dark mb-1">Team Portfolio</h1>
                    <p class="text-secondary mb-0">Centralized management of human capital and workforce allocation</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <div class="badge bg-primary rounded-pill px-4 py-2 fs-6">
                        {{ $statistics['total_members'] ?? 0 }} Professionals
                    </div>
                </div>
            </div>

            <!-- Analytics Row -->
            <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
                <div class="col-6 col-lg-3">
                    <div class="talent-card p-4 h-100 d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-primary bg-opacity-10 p-3 text-primary">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Total Headcount</div>
                            <div class="h4 fw-bold mb-0">{{ $statistics['total_members'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="talent-card p-4 h-100 d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-success bg-opacity-10 p-3 text-success">
                            <i class="fas fa-user-check fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Present Today</div>
                            <div class="h4 fw-bold mb-0">{{ $attendanceOverview['present_today'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="talent-card p-4 h-100 d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-warning bg-opacity-10 p-3 text-warning">
                            <i class="fas fa-plane-departure fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">On Leave</div>
                            <div class="h4 fw-bold mb-0">{{ $attendanceOverview['on_leave'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="talent-card p-4 h-100 d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-info bg-opacity-10 p-3 text-info">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Avg. Capacity</div>
                            <div class="h4 fw-bold mb-0">{{ $attendanceOverview['average_hours'] ?? '0.0' }}h</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="talent-card p-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Search by name, ID or role...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select id="departmentFilter" class="form-select border-0 bg-light">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="projectFilter" class="form-select border-0 bg-light">
                            <option value="">All Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="statusFilter" class="form-select border-0 bg-light">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button id="refreshBtn" class="btn btn-primary w-100 rounded-3">
                            <i class="fas fa-sync-alt me-2"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>

            <!-- Directory Table -->
            <div class="team-directory-container animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <div class="table-responsive">
                    <table class="table directory-table mb-0" id="teamTable" aria-label="Team Directory">
                        <thead>
                            <tr>
                                <th scope="col">Professional</th>
                                <th scope="col">Designation</th>
                                <th scope="col">Account Status</th>
                                <th scope="col">Projects</th>
                                <th scope="col">Availability</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="teamMembersContainer">
                            @forelse($teamMembers as $member)
                            <tr class="team-member-row" data-name="{{ $member['name'] }}" data-role="{{ $member['position'] }}" data-department="{{ $member['department'] }}" data-status="{{ $member['status'] }}" data-projects="{{ $member['active_projects'] }}">
                                <td data-label="Professional">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($member['avatar'])
                                            <img src="{{ $member['avatar'] }}" alt="" class="rounded-3" style="width: 42px; height: 42px; object-fit: cover;">
                                        @else
                                            <div class="initial-avatar">
                                                {{ collect(explode(' ', $member['name']))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $member['name'] }}</div>
                                            <div class="text-muted small">UID: {{ $member['employee_id'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Designation">
                                    <div class="fw-bold text-dark small">{{ $member['position'] }}</div>
                                    <div class="text-muted smaller">{{ $member['department'] }}</div>
                                </td>
                                <td data-label="Account Status">
                                    <span class="status-pill {{ $member['status'] === 'active' ? 'pill-active' : 'pill-offline' }}">
                                        <i class="fas fa-shield-check"></i> {{ ucfirst($member['status']) }}
                                    </span>
                                </td>
                                <td data-label="Projects">
                                    <div class="fw-bold text-dark small">{{ $member['active_projects'] }} Managed</div>
                                </td>
                                <td data-label="Availability">
                                    <span class="status-pill {{ $member['on_leave'] ? 'pill-leave' : ($member['attendance_today'] ? 'pill-active' : 'pill-offline') }}">
                                        <i class="fas fa-circle small"></i>
                                        {{ $member['on_leave'] ? 'On Leave' : ($member['attendance_today'] ? ucfirst($member['attendance_today']['status']) : 'Offline') }}
                                    </span>
                                </td>
                                <td data-label="Actions" class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('manager.team.show', $member['id']) }}" class="btn btn-light btn-sm rounded-circle" title="View Profile">
                                            <i class="fas fa-id-card"></i>
                                        </a>
                                        <button class="btn btn-light btn-sm rounded-circle" onclick="showMemberDetails({{ $member['id'] }})" data-bs-toggle="modal" data-bs-target="#memberModal" title="Analytics">
                                            <i class="fas fa-chart-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="opacity-25 mb-3" alt="No data">
                                    <h6 class="text-muted">No organizational resources found</h6>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($teamMembers->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $teamMembers->links() }}
            </div>
            @endif
        </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-light border-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">Professional Analytics</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="memberModalBody">
                    <div class="text-center py-5">
                        <div class="spinner-grow text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const departmentFilter = document.getElementById('departmentFilter');
            const statusFilter = document.getElementById('statusFilter');
            const refreshBtn = document.getElementById('refreshBtn');
            const rows = document.querySelectorAll('#teamTable tbody tr');

            let currentSearch = '';
            let currentDept = '';
            let currentStatus = '';

            const filterRows = () => {
                rows.forEach(row => {
                    const name = row.dataset.name?.toUpperCase() || '';
                    const role = row.dataset.role?.toUpperCase() || '';
                    const dept = row.dataset.department || '';
                    const status = row.dataset.status || '';
                    let visible = true;
                    if (currentSearch && !(name.includes(currentSearch) || role.includes(currentSearch))) {
                        visible = false;
                    }
                    if (currentDept && dept !== currentDept) {
                        visible = false;
                    }
                    if (currentStatus && status !== currentStatus) {
                        visible = false;
                    }
                    row.style.display = visible ? '' : 'none';
                });
            };

            // Search input debounce
            let searchTimer;
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => {
                        currentSearch = this.value.trim().toUpperCase();
                        filterRows();
                    }, 300);
                });
            }

            // Department filter
            if (departmentFilter) {
                departmentFilter.addEventListener('change', function() {
                    currentDept = this.value;
                    filterRows();
                });
            }

            // Status filter
            if (statusFilter) {
                statusFilter.addEventListener('change', function() {
                    currentStatus = this.value;
                    filterRows();
                });
            }

            // Refresh button
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    currentSearch = '';
                    currentDept = '';
                    currentStatus = '';
                    if (searchInput) searchInput.value = '';
                    if (departmentFilter) departmentFilter.value = '';
                    if (statusFilter) statusFilter.value = '';
                    filterRows();
                });
            }
        });
    </script>
</body>
</html>
