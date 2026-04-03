<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Summary | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="mb-4">
                <h4 class="fw-semibold mb-1">Attendance History</h4>
            </div>

            <!-- Stats Cards and Filter -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="attendance-card">
                        <div class="attendance-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="attendance-label">Worked Hours</div>
                            <div class="attendance-value">{{ floor($totalWorkedHours) }}h {{ ($totalWorkedHours - floor($totalWorkedHours)) * 60 }}m</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="attendance-card payroll">
                        <div class="attendance-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <div class="attendance-label">Payroll Hours</div>
                            <div class="attendance-value">{{ floor($totalPayrollHours) }}h {{ ($totalPayrollHours - floor($totalPayrollHours)) * 60 }}m</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <form class="d-flex align-items-center gap-3 h-100" method="GET" action="{{ route('employee.attendance-summary') }}">
                        <label class="text-secondary mb-0">Select Month:</label>
                        <input type="month" name="month" class="month-selector" value="{{ $month }}">
                        <button type="submit" class="filter-btn">Filter</button>
                        <button type="button" class="clear-btn" onclick="window.location.href='{{ route('employee.attendance-summary') }}'">Clear</button>
                    </form>
                </div>
            </div>

            <!-- Attendance History Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table attendance-table mb-0">
                        <thead>
                            <tr class="table-header">
                                <th>Date</th>
                                <th>Day</th>
                                <th>Check In</th>
                                <th>Break</th>
                                <th>Check Out</th>
                                <th>Worked Hours</th>
                                <th>Payroll Hours</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalHours = 0;
                                $totalPayroll = 0;
                            @endphp
                            @forelse($attendances as $attendance)
                                @php
                                    $date = $attendance->created_at;
                                    $dayName = $date->format('l');
                                    
                                    if ($attendance->check_in_time && $attendance->check_out_time) {
                                        $hours = $attendance->check_in_time->diffInHours($attendance->check_out_time);
                                        $payrollHours = min($hours, 8);
                                        $status = 'present';
                                    } else {
                                        $hours = 0;
                                        $payrollHours = 0;
                                        $status = 'absent';
                                    }
                                    
                                    $totalHours += $hours;
                                    $totalPayroll += $payrollHours;
                                    
                                    // Check if weekend
                                    $isWeekend = in_array($dayName, ['Saturday', 'Sunday']);
                                    if ($isWeekend) {
                                        $status = 'weekend';
                                    }
                                @endphp
                            <tr>
                                <td class="date-cell">{{ $date->format('d M Y') }}</td>
                                <td class="day-cell">{{ $dayName }}</td>
                                <td class="time-cell">{{ $attendance->check_in_time ? $attendance->check_in_time->format('h:i A') : '--' }}</td>
                                <td class="time-cell">{{ $attendance->break_duration ?? '0' }} mins</td>
                                <td class="time-cell">{{ $attendance->check_out_time ? $attendance->check_out_time->format('h:i A') : '--' }}</td>
                                <td class="hours-cell">{{ floor($hours) }}h {{ ($hours - floor($hours)) * 60 }}m</td>
                                <td class="hours-cell">{{ floor($payrollHours) }}h {{ ($payrollHours - floor($payrollHours)) * 60 }}m</td>
                                <td>
                                    @if($status == 'weekend')
                                        <span class="status-badge status-weekend">Weekend/Off</span>
                                    @elseif($status == 'absent')
                                        <span class="status-badge status-absent">Absent</span>
                                    @else
                                        <span class="status-badge status-present">Present</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('employee.attendance.show', $date->format('Y-m-d')) }}" class="btn btn-sm btn-link text-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-secondary">
                                    No attendance records found for this month.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function resetFilter() {
            window.location.href = '{{ route('employee.attendance-summary') }}';
        }
    </script>
</body>
</html>
