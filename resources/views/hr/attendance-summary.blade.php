@extends('layouts.hr')

@section('title', 'Attendance History — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Attendance History</h2>
            @php
                $filterDate = \Carbon\Carbon::parse($month);
                $isCurrentMonth = $filterDate->format('Y-m') === now()->format('Y-m');
            @endphp
            <p class="page-subtitle">
                <i class="fas fa-calendar-alt me-1"></i>
                <span>Showing: <strong>{{ $filterDate->format('F Y') }}</strong></span>
                @if($isCurrentMonth)
                    <span class="badge bg-primary rounded-pill ms-2">Current Month</span>
                @endif
            </p>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-3">
            <form action="{{ route('hr.attendance.summary') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by employee name or ID..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <input type="month" name="month" class="form-select" value="{{ $month }}">
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select">
                        <option value="all">All Statuses</option>
                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                        <option value="weekend" {{ request('status') == 'weekend' ? 'selected' : '' }}>Weekend/Off</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('hr.attendance.summary') }}" class="btn btn-light border w-100">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
        <div class="col-md-6">
            <div class="stat-card-hr" style="background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="stat-value-hr text-primary">{{ floor($totalWorkedHours) }}h {{ round(($totalWorkedHours - floor($totalWorkedHours)) * 60) }}m</div>
                        <div class="stat-label-hr">Total Worked Hours</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card-hr" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon-hr stat-icon-green"><i class="fas fa-file-invoice-dollar"></i></div>
                    <div>
                        <div class="stat-value-hr text-success">{{ floor($totalPayrollHours) }}h {{ round(($totalPayrollHours - floor($totalPayrollHours)) * 60) }}m</div>
                        <div class="stat-label-hr">Total Payroll Hours</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card border-0 shadow-sm animate__animated animate__fadeInUp">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Employee</th>
                        <th>Check In</th>
                        <th>Break</th>
                        <th>Check Out</th>
                        <th>Worked</th>
                        <th>Payroll</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($processedAttendances as $index => $attendance)
                        @php
                            $statusBadgeClass = match($attendance['status']) {
                                'present' => 'success',
                                'absent' => 'danger',
                                'leave' => 'warning',
                                'weekend' => 'secondary',
                                default => 'info'
                            };
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $attendance['date']->format('d M Y') }}</div>
                                <small class="text-muted">{{ $attendance['day_name'] }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white small fw-bold" style="width: 32px; height: 32px; background: {{ $attendance['employee_color'] }}">
                                        {{ $attendance['employee_initials'] }}
                                    </div>
                                    <div>
                                        <span class="fw-semibold d-block">{{ $attendance['employee_name'] }}</span>
                                        <small class="text-muted">{{ $attendance['employee_id'] }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted font-monospace">{{ $attendance['check_in'] ?? '--' }}</td>
                            <td class="text-muted small">{{ $attendance['break_duration'] ?? '-' }}m</td>
                            <td class="text-muted font-monospace">{{ $attendance['check_out'] ?? '--' }}</td>
                            <td class="fw-semibold text-primary">{{ floor($attendance['hours']) }}h {{ round(($attendance['hours'] - floor($attendance['hours'])) * 60) }}m</td>
                            <td class="fw-semibold text-success">{{ floor($attendance['payroll_hours']) }}h {{ round(($attendance['payroll_hours'] - floor($attendance['payroll_hours'])) * 60) }}m</td>
                            <td>
                                <span class="badge rounded-pill bg-{{ $statusBadgeClass }}-subtle text-{{ $statusBadgeClass }} border border-{{ $statusBadgeClass }}-subtle px-3">
                                    {{ ucfirst($attendance['status']) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                <p>No attendance records found for the selected criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($processedAttendances->hasPages())
        <div class="mt-4 animate__animated animate__fadeIn">
            {{ $processedAttendances->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
