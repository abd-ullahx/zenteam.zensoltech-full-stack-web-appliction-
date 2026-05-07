<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Attendance Intelligence</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="pro-heading fs-3 mb-1">Attendance Intelligence</h1>
                    <p class="pro-text-muted mb-0">Quantitative analysis of team presence and workforce availability</p>
                </div>
            </div>

            <!-- Statistics Mini Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-user-check text-success"></i>
                        <div>
                            <div class="pro-text-muted">Present</div>
                            <div class="pro-heading fs-6">{{ $presentCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-clock text-warning"></i>
                        <div>
                            <div class="pro-text-muted">Late</div>
                            <div class="pro-heading fs-6">{{ $lateCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-calendar-alt text-info"></i>
                        <div>
                            <div class="pro-text-muted">Leave</div>
                            <div class="pro-heading fs-6">{{ $onLeaveCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-user-times text-danger"></i>
                        <div>
                            <div class="pro-text-muted">Absent</div>
                            <div class="pro-heading fs-6">{{ $absentCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-pro mb-4">
                <form action="{{ route('manager.attendance.history') }}" method="GET">
                    <div class="row g-4 align-items-end">

                        {{-- Start Date --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="pro-form-label">From Date</label>
                            <input type="date" name="start_date" class="form-control pro-input"
                                   value="{{ request('start_date', date('Y-m-01')) }}">
                        </div>

                        {{-- End Date --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="pro-form-label">To Date</label>
                            <input type="date" name="end_date" class="form-control pro-input"
                                   value="{{ request('end_date', date('Y-m-d')) }}">
                        </div>

                        {{-- Search --}}
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="pro-form-label">Search Member</label>
                            <input type="text" name="search" class="form-control pro-input"
                                   placeholder="Name or Employee ID..."
                                   value="{{ request('search') }}">
                        </div>

                        {{-- Status --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="pro-form-label">Status</label>
                            <select name="status" class="form-select pro-input">
                                <option value="">All Logs</option>
                                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="late"    {{ request('status') == 'late'    ? 'selected' : '' }}>Late</option>
                                <option value="absent"  {{ request('status') == 'absent'  ? 'selected' : '' }}>Absent</option>
                                <option value="leave"   {{ request('status') == 'leave'   ? 'selected' : '' }}>On Leave</option>
                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="col-12 col-md-3 d-flex gap-2 align-items-end">
                            <button type="submit" class="btn btn-primary pro-radius px-4 flex-shrink-0">
                                <i class="fas fa-search me-1"></i> Apply
                            </button>
                            <a href="{{ route('manager.attendance.history') }}"
                               class="btn btn-outline-secondary pro-radius px-3 flex-shrink-0">
                                <i class="fas fa-times me-1"></i> Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>


            <!-- Attendance Table -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="pro-text-muted">
                    Showing <strong>{{ $attendances->firstItem() ?? 0 }}–{{ $attendances->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $totalCount }}</strong> record{{ $totalCount !== 1 ? 's' : '' }}
                    @if(request('start_date') || request('end_date') || request('search') || request('status'))
                        <span class="badge bg-primary ms-2">Filtered</span>
                    @endif
                </span>
            </div>
            <div class="pro-table-container">
                <table class="pro-table">
                    <thead>
                        <tr>
                            <th>Reference Date</th>
                            <th>Organizational Resource</th>
                            <th>Status</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Operating Hours</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td class="fw-bold text-dark">{{ $attendance->date->format('M d, Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="fw-bold text-dark">{{ $attendance->user->name }}</div>
                                        <div class="pro-text-muted smaller">UID: {{ $attendance->user->employeeProfile->employee_id ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-chip {{ 
                                        $attendance->status === 'present' ? 'chip-active' : 
                                        ($attendance->status === 'late' ? 'chip-on-hold' : 
                                        ($attendance->status === 'leave' ? 'chip-completed' : 'chip-danger')) 
                                    }}">
                                        <span class="status-dot {{ $attendance->status === 'present' ? 'dot-active' : ($attendance->status === 'late' ? 'dot-late' : 'dot-inactive') }}"></span>
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                                <td>
                                    <code class="text-dark fw-bold">{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '--:--' }}</code>
                                </td>
                                <td>
                                    <code class="text-dark fw-bold">{{ $attendance->check_out ? $attendance->check_out->format('H:i') : '--:--' }}</code>
                                </td>
                                <td>
                                    @if($attendance->working_hours)
                                        <span class="fw-bold text-primary">{{ number_format($attendance->working_hours, 1) }}h</span>
                                    @else
                                        <span class="pro-text-muted">--</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-secondary pro-radius" onclick="viewHistory({{ $attendance->user_id }})">
                                        <i class="fas fa-history"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-calendar-times fa-2x text-muted mb-3 d-block"></i>
                                    <h6 class="text-muted">No attendance records found</h6>
                                    @if(request('start_date') || request('end_date') || request('search') || request('status'))
                                        <p class="text-muted small mb-2">Try adjusting your filters or date range.</p>
                                        <a href="{{ route('manager.attendance.history') }}" class="btn btn-sm btn-outline-secondary">Clear Filters</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($attendances->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $attendances->links() }}
                </div>
            @endif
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
