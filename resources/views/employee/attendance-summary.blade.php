<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Attendance Summary | ZenTeams</title>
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

            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Stats Cards and Filter -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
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
                <div class="col-6 col-md-3">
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
                <div class="col-12 col-md-6">
                    <form class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2 gap-sm-3 h-100" method="GET" action="{{ route('employee.attendance-summary') }}">
                        <label class="text-secondary mb-0">Select Month:</label>
                        <input type="month" name="month" class="month-selector" value="{{ $month }}">
                        <div class="d-flex gap-2">
                            <button type="submit" class="filter-btn">Filter</button>
                            <button type="button" class="clear-btn" onclick="window.location.href='{{ route('employee.attendance-summary') }}'">Clear</button>
                        </div>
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
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($processedAttendances as $attendance)
                            <tr>
                                <td class="date-cell">{{ $attendance['date']->format('d M Y') }}</td>
                                <td class="day-cell">{{ $attendance['day_name'] }}</td>
                                <td class="time-cell">{{ $attendance['check_in'] ?? '--' }}</td>
                                <td class="time-cell">{{ $attendance['break_duration'] }} mins</td>
                                <td class="time-cell">{{ $attendance['check_out'] ?? '--' }}</td>
                                <td class="hours-cell">{{ floor($attendance['hours']) }}h {{ ($attendance['hours'] - floor($attendance['hours'])) * 60 }}m</td>
                                <td class="hours-cell">{{ floor($attendance['payroll_hours']) }}h {{ ($attendance['payroll_hours'] - floor($attendance['payroll_hours'])) * 60 }}m</td>
                                <td>
                                    @if($attendance['status'] == 'weekend')
                                        <span class="status-badge status-weekend">Weekend/Off</span>
                                    @elseif($attendance['status'] == 'absent')
                                        <span class="status-badge status-absent">Absent</span>
                                    @else
                                        <span class="status-badge status-present">Present</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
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
        // Set notification context - marks attendance notifications as read automatically when viewing attendance page
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'attendance', id: null, active: true };
        }
        
        function resetFilter() {
            window.location.href = '{{ route('employee.attendance-summary') }}';
        }
    </script>
    @stack('scripts')
</body>
</html>
