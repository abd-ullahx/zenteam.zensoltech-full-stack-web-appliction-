<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>ZenTeams | Attendance Intelligence</title>
    <style>
        .glass-header-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }

        .stat-mini-glass {
            background: white;
            border-radius: 16px;
            padding: 1.25rem;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .stat-mini-glass:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .table-premium-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .table-premium thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-premium tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .status-badge-premium {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .bg-present { background: #ecfdf5; color: #065f46; }
        .bg-late { background: #fffbeb; color: #92400e; }
        .bg-absent { background: #fef2f2; color: #991b1b; }
        .bg-leave { background: #eff6ff; color: #1e40af; }

        @media (max-width: 991.98px) {
            .table-premium-container {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body class="bg-light">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
                <div class="text-center text-md-start">
                    <h1 class="h3 fw-bold text-dark mb-1">Attendance Intelligence</h1>
                    <p class="text-secondary mb-0">Quantitative workforce analysis and presence tracking</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
                <div class="col-6 col-lg-3">
                    <div class="stat-mini-glass d-flex align-items-center gap-3">
                        <div class="icon-box bg-success-subtle text-success p-3 rounded-3">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-medium">Present</div>
                            <div class="h5 fw-bold mb-0">{{ $presentCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-mini-glass d-flex align-items-center gap-3">
                        <div class="icon-box bg-warning-subtle text-warning p-3 rounded-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-medium">Late</div>
                            <div class="h5 fw-bold mb-0">{{ $lateCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-mini-glass d-flex align-items-center gap-3">
                        <div class="icon-box bg-info-subtle text-info p-3 rounded-3">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-medium">On Leave</div>
                            <div class="h5 fw-bold mb-0">{{ $onLeaveCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-mini-glass d-flex align-items-center gap-3">
                        <div class="icon-box bg-danger-subtle text-danger p-3 rounded-3">
                            <i class="fas fa-user-times"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-medium">Absent</div>
                            <div class="h5 fw-bold mb-0">{{ $absentCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="glass-header-card p-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                <form action="{{ route('manager.attendance.history') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Date Range</label>
                        <div class="input-group">
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date', date('Y-m-01')) }}">
                            <span class="input-group-text bg-light border-start-0 small">to</span>
                            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date', date('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Member Identification</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Name or Employee ID..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-secondary">Status Filter</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                            <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                            <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                            <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="fas fa-filter me-2"></i> Apply Filters
                        </button>
                        <a href="{{ route('manager.attendance.history') }}" class="btn btn-light btn-sm px-3">
                            <i class="fas fa-undo me-2"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Section -->
            <div class="table-premium-container animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <span class="small text-muted">
                        Displaying <strong>{{ $attendances->firstItem() ?? 0 }}–{{ $attendances->lastItem() ?? 0 }}</strong> of <strong>{{ $totalCount }}</strong> logs
                    </span>
                    @if(request('start_date') || request('end_date') || request('search') || request('status'))
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Filtered View</span>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-premium mb-0" aria-label="Attendance Records">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Member</th>
                                <th scope="col">Status</th>
                                <th scope="col">Check-In</th>
                                <th scope="col">Check-Out</th>
                                <th scope="col">Hours</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                            <tr>
                                <td class="fw-bold">{{ $attendance->date->format('M d, Y') }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ $attendance->user->name }}</span>
                                        <span class="small text-muted">ID: {{ $attendance->user->employeeProfile->employee_id ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge-premium bg-{{ $attendance->status }}">
                                        <i class="fas fa-circle small"></i>
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                                <td><code class="text-dark">{{ $attendance->check_in ? $attendance->check_in->timezone('Asia/Karachi')->format('h:i A') : '--:--' }}</code></td>
                                <td><code class="text-dark">{{ $attendance->check_out ? $attendance->check_out->timezone('Asia/Karachi')->format('h:i A') : '--:--' }}</code></td>
                                <td>
                                    @if($attendance->working_hours)
                                        <span class="badge bg-light text-dark fw-bold">{{ number_format($attendance->working_hours, 1) }}h</span>
                                    @else
                                        <span class="text-muted">--</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="64" class="opacity-25 mb-3" alt="No data">
                                    <h6 class="text-muted">No attendance records matching your criteria</h6>
                                    <p class="small text-secondary">Try adjusting the filters or searching for another member.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($attendances->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $attendances->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewHistory(userId) {
            window.location.href = `/project_manager/team/${userId}/attendance`;
        }
    </script>
</body>
</html>
