<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Attendance Summary | ZenTeams HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        /* Attendance Summary Page Styles */
        .attendance-summary-card {
            background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            height: 100%;
        }
        .attendance-summary-card.payroll {
            background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        }
        .attendance-summary-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: rgba(99, 102, 241, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6366F1;
            font-size: 24px;
            flex-shrink: 0;
        }
        .attendance-summary-card.payroll .attendance-summary-icon {
            background: rgba(16, 185, 129, 0.15);
            color: #10B981;
        }
        .attendance-summary-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #6B7280;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .attendance-summary-value {
            font-size: 28px;
            font-weight: 700;
            color: #1F2937;
        }
        .filter-section {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .month-selector {
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            padding: 12px 16px;
            background: white;
            color: #374151;
            font-size: 14px;
            min-width: 160px;
        }
        .month-selector:focus {
            outline: none;
            border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        .btn-filter {
            background: #4F46E5;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .btn-filter:hover {
            background: #4338CA;
            transform: translateY(-1px);
        }
        .btn-clear {
            background: #F3F4F6;
            border: 1px solid #E5E7EB;
            padding: 12px 24px;
            border-radius: 10px;
            color: #374151;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .btn-clear:hover {
            background: #E5E7EB;
        }
        .attendance-table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .attendance-table {
            width: 100%;
            margin-bottom: 0;
        }
        .attendance-table thead {
            background: #F9FAFB;
        }
        .attendance-table th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            color: #6B7280;
            letter-spacing: 0.5px;
            padding: 16px 12px;
            border-bottom: 1px solid #E5E7EB;
            white-space: nowrap;
        }
        .attendance-table td {
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #F3F4F6;
            font-size: 14px;
        }
        .attendance-table tbody tr:last-child td {
            border-bottom: none;
        }
        .attendance-table tbody tr:hover {
            background: #F9FAFB;
        }
        .date-cell {
            font-weight: 600;
            color: #1F2937;
        }
        .day-cell {
            color: #6B7280;
        }
        .time-cell {
            color: #9CA3AF;
            font-family: 'SF Mono', monospace;
        }
        .hours-cell {
            font-weight: 500;
            color: #374151;
        }
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .status-present {
            background: #D1FAE5;
            color: #059669;
        }
        .status-absent {
            background: #FEE2E2;
            color: #DC2626;
        }
        .status-weekend {
            background: #F3F4F6;
            color: #6B7280;
        }
        .status-leave {
            background: #FEF3C7;
            color: #D97706;
        }
        .employee-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .employee-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 12px;
            flex-shrink: 0;
        }
        .employee-name {
            font-weight: 500;
            color: #1F2937;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9CA3AF;
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #D1D5DB;
        }
        .page-title-section {
            margin-bottom: 24px;
        }
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 8px;
        }
        .page-subtitle {
            font-size: 14px;
            color: #6B7280;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .current-month-badge {
            background: #3B82F6;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .attendance-summary-value {
                font-size: 22px;
            }
            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }
            .month-selector {
                width: 100%;
            }
            .btn-filter, .btn-clear {
                justify-content: center;
            }
            .attendance-table th,
            .attendance-table td {
                padding: 12px 8px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="page-title-section">
                <h1 class="page-title">Attendance History</h1>
                @php
                    $filterDate = \Carbon\Carbon::parse($month);
                    $isCurrentMonth = $filterDate->format('Y-m') === now()->format('Y-m');
                @endphp
                <div class="page-subtitle">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Showing: <strong>{{ $filterDate->format('F Y') }}</strong></span>
                    @if($isCurrentMonth)
                        <span class="current-month-badge">Current Month</span>
                    @endif
                </div>
            </div>

            <!-- Flash Messages -->
            @include('hr.partials.flash-messages')

            <!-- Stats Cards and Filter -->
            <div class="row g-3 mb-4">
                <!-- Worked Hours Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="attendance-summary-card">
                        <div class="attendance-summary-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="attendance-summary-label">Worked Hours</div>
                            <div class="attendance-summary-value">{{ floor($totalWorkedHours) }}h {{ round(($totalWorkedHours - floor($totalWorkedHours)) * 60) }}m</div>
                        </div>
                    </div>
                </div>
                <!-- Payroll Hours Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="attendance-summary-card payroll">
                        <div class="attendance-summary-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <div class="attendance-summary-label">Payroll Hours</div>
                            <div class="attendance-summary-value">{{ floor($totalPayrollHours) }}h {{ round(($totalPayrollHours - floor($totalPayrollHours)) * 60) }}m</div>
                        </div>
                    </div>
                </div>
                <!-- Filter Section -->
                <div class="col-md-6 col-sm-12">
                    <form class="filter-section h-100 justify-content-md-end" method="GET" action="{{ route('hr.attendance.summary') }}">
                        <label class="text-secondary mb-0">Select Month:</label>
                        <input type="month" name="month" class="month-selector" value="{{ $month }}">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i>Filter
                        </button>
                        <button type="button" class="btn-clear" onclick="resetFilter()">
                            <i class="fas fa-times"></i>Clear
                        </button>
                    </form>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="attendance-table-container">
                <div class="table-responsive">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Employee</th>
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
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background: {{ $attendance['employee_color'] }}">
                                            {{ $attendance['employee_initials'] }}
                                        </div>
                                        <span class="employee-name">{{ $attendance['employee_name'] }}</span>
                                    </div>
                                </td>
                                <td class="time-cell">{{ $attendance['check_in'] ?? '--' }}</td>
                                <td class="time-cell">{{ $attendance['break_duration'] ?? '-' }} mins</td>
                                <td class="time-cell">{{ $attendance['check_out'] ?? '--' }}</td>
                                <td class="hours-cell">{{ floor($attendance['hours']) }}h {{ round(($attendance['hours'] - floor($attendance['hours'])) * 60) }}m</td>
                                <td class="hours-cell">{{ floor($attendance['payroll_hours']) }}h {{ round(($attendance['payroll_hours'] - floor($attendance['payroll_hours'])) * 60) }}m</td>
                                <td>
                                    @if($attendance['status'] == 'weekend')
                                        <span class="status-badge status-weekend">Weekend/Off</span>
                                    @elseif($attendance['status'] == 'absent')
                                        <span class="status-badge status-absent">Absent</span>
                                    @elseif($attendance['status'] == 'leave')
                                        <span class="status-badge status-leave">On Leave</span>
                                    @else
                                        <span class="status-badge status-present">Present</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times"></i>
                                        <p>No attendance records found for this month.</p>
                                    </div>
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
        /**
         * Reset filter to show current month's attendance
         */
        function resetFilter() {
            // Show loading state
            const clearBtn = document.querySelector('.btn-clear');
            const originalText = clearBtn.innerHTML;
            clearBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Loading...';
            clearBtn.disabled = true;
            
            // Get current URL and remove month parameter
            const url = new URL(window.location.href);
            url.searchParams.delete('month');
            
            // Navigate to clean URL
            window.location.href = url.toString();
        }
        
        /**
         * Validate month input before form submission
         */
        document.querySelector('form').addEventListener('submit', function(e) {
            const monthInput = document.querySelector('input[name="month"]');
            const filterBtn = document.querySelector('.btn-filter');
            
            if (!monthInput.value) {
                e.preventDefault();
                monthInput.value = new Date().toISOString().slice(0, 7);
            }
            
            // Show loading state
            filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Filtering...';
            filterBtn.disabled = true;
        });
        
        // Auto-set current month if no value selected
        document.addEventListener('DOMContentLoaded', function() {
            const monthInput = document.querySelector('input[name="month"]');
            if (!monthInput.value) {
                monthInput.value = new Date().toISOString().slice(0, 7);
            }
        });
    </script>
</body>
</html>
