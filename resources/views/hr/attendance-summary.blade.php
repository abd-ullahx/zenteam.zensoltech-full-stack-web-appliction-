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

    @php
        $activeTab = request('active_tab', 'employees');
    @endphp

    <!-- Tabs Selector -->
    <ul class="nav nav-pills nav-pills-custom mb-4 gap-2 animate__animated animate__fadeIn" id="attendanceSummaryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'employees' ? 'active' : '' }} fw-bold px-4 py-2.5 rounded-pill shadow-sm" id="employees-tab" data-bs-toggle="tab" data-bs-target="#employees-content" type="button" role="tab" aria-controls="employees-content" aria-selected="{{ $activeTab === 'employees' ? 'true' : 'false' }}" data-tab="employees">
                <i class="fas fa-users me-2"></i>Employees Summary
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'my' ? 'active' : '' }} fw-bold px-4 py-2.5 rounded-pill shadow-sm" id="my-tab" data-bs-toggle="tab" data-bs-target="#my-content" type="button" role="tab" aria-controls="my-content" aria-selected="{{ $activeTab === 'my' ? 'true' : 'false' }}" data-tab="my">
                <i class="fas fa-user me-2"></i>My Summary
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="attendanceSummaryTabsContent">
        <!-- Employees Summary Tab -->
        <div class="tab-pane fade {{ $activeTab === 'employees' ? 'show active' : '' }}" id="employees-content" role="tabpanel" aria-labelledby="employees-tab">
            
            <!-- Search and Filters -->
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
                <div class="card-body p-3">
                    <form action="{{ route('hr.attendance.summary') }}" method="GET" class="row g-3 align-items-center" id="employeesFilterForm">
                        <input type="hidden" name="active_tab" class="active-tab-input" value="employees">
                        <div class="col-12 col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by employee name or ID..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-2">
                            <select name="date_filter" class="form-select">
                                <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month</option>
                                <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <select name="status" class="form-select">
                                <option value="all">All Statuses</option>
                                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                                <a href="{{ route('hr.attendance.summary') }}?active_tab=employees" class="btn btn-light border w-100">Reset</a>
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
            <div class="card border-0 shadow-sm animate__animated animate__fadeInUp mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Employee</th>
                                <th>Check In</th>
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
                                        'late' => 'info',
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

        </div>

        <!-- My Summary Tab -->
        <div class="tab-pane fade {{ $activeTab === 'my' ? 'show active' : '' }}" id="my-content" role="tabpanel" aria-labelledby="my-tab">
            
            <!-- Month Selector Form specifically for My Summary -->
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
                <div class="card-body p-3">
                    <form action="{{ route('hr.attendance.summary') }}" method="GET" class="row g-3 align-items-center" id="myFilterForm">
                        <input type="hidden" name="active_tab" class="active-tab-input" value="my">
                        <div class="col-12 col-md-9">
                            <label class="fw-semibold small text-secondary mb-0"><i class="fas fa-filter me-1"></i> Filter your personal attendance by month:</label>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="d-flex gap-2">
                                <select name="date_filter" class="form-select" onchange="document.getElementById('myFilterForm').submit()">
                                    <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month</option>
                                    <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week</option>
                                    <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                                </select>
                                <a href="{{ route('hr.attendance.summary') }}?active_tab=my" class="btn btn-light border">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stats Cards for My Summary -->
            <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
                <div class="col-md-3">
                    <div class="stat-card-hr" style="background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-clock"></i></div>
                            <div>
                                <div class="stat-value-hr text-primary">{{ floor($myTotalWorkedHours) }}h {{ round(($myTotalWorkedHours - floor($myTotalWorkedHours)) * 60) }}m</div>
                                <div class="stat-label-hr">Worked Hours</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card-hr" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-hr stat-icon-green"><i class="fas fa-file-invoice-dollar"></i></div>
                            <div>
                                <div class="stat-value-hr text-success">{{ floor($myTotalPayrollHours) }}h {{ round(($myTotalPayrollHours - floor($myTotalPayrollHours)) * 60) }}m</div>
                                <div class="stat-label-hr">Payroll Hours</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card-hr" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-hr stat-icon-green text-success" style="background: #a7f3d0;"><i class="fas fa-calendar-check"></i></div>
                            <div>
                                <div class="stat-value-hr text-success">{{ $myPresentDays }} Days</div>
                                <div class="stat-label-hr">Present Days</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card-hr" style="background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-hr text-danger" style="background: #feb2b2; color: #c53030;"><i class="fas fa-calendar-times"></i></div>
                            <div>
                                <div class="stat-value-hr text-danger">{{ $myAbsentDays }} Days</div>
                                <div class="stat-label-hr">Absent Days</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Attendance Table -->
            <div class="card border-0 shadow-sm animate__animated animate__fadeInUp mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Day</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Worked Hours</th>
                                <th>Payroll Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myProcessedAttendances as $attendance)
                                @php
                                    $statusBadgeClass = match($attendance['status']) {
                                        'present' => 'success',
                                        'late' => 'info',
                                        'absent' => 'danger',
                                        'leave' => 'warning',
                                        'weekend' => 'secondary',
                                        default => 'info'
                                    };
                                 @endphp
                                <tr class="{{ $attendance['is_weekend'] ? 'bg-light bg-opacity-50' : '' }}">
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $attendance['date']->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <span class="text-secondary small fw-semibold">{{ $attendance['day_name'] }}</span>
                                    </td>
                                    <td class="text-muted font-monospace">{{ $attendance['check_in'] ?? '--' }}</td>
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
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                        <p>No attendance records found for your account in the selected month.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($myProcessedAttendances->hasPages())
                <div class="mt-4 animate__animated animate__fadeIn">
                    {{ $myProcessedAttendances->appends(['active_tab' => 'my'])->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>

    <!-- Script for persisting active tab state on navigation/filtering -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Keep tabs in sync with forms
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(button => {
                button.addEventListener('shown.bs.tab', function (event) {
                    const tab = event.target.getAttribute('data-tab');
                    document.querySelectorAll('.active-tab-input').forEach(input => {
                        input.value = tab;
                    });
                    
                    // Update current URL without reload
                    const url = new URL(window.location);
                    url.searchParams.set('active_tab', tab);
                    window.history.pushState({}, '', url);
                });
            });
        });
    </script>
@endsection
