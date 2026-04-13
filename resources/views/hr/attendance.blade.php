<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Attendance Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        .attendance-stats-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .attendance-stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }
        .attendance-stats-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .attendance-stats-value.total { color: #1a1a2e; }
        .attendance-stats-value.present { color: #10b981; }
        .attendance-stats-value.absent { color: #ef4444; }
        .attendance-stats-value.late { color: #f59e0b; }
        .attendance-stats-value.leave { color: #3b82f6; }
        .attendance-stats-label {
            font-size: 13px;
            color: #6b7280;
        }
        .calendar-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            padding: 20px;
        }
        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .calendar-nav-btn {
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .calendar-nav-btn:hover {
            background: #f3f4f6;
            color: #374151;
        }
        .calendar-title {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            text-align: center;
        }
        .calendar-day-header {
            font-size: 11px;
            color: #9ca3af;
            font-weight: 500;
            padding: 8px 0;
        }
        .calendar-day {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            border-radius: 50%;
            margin: 0 auto;
            transition: all 0.2s;
        }
        .calendar-day:hover {
            background: #f3f4f6;
        }
        .calendar-day.active {
            background: #6366f1;
            color: white;
        }
        .calendar-day.today {
            border: 2px solid #6366f1;
            color: #6366f1;
        }
        .calendar-day.other-month {
            color: #d1d5db;
        }
        .attendance-list-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .attendance-list-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .attendance-list-title {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 2px;
        }
        .attendance-list-subtitle {
            font-size: 13px;
            color: #9ca3af;
        }
        .attendance-row {
            padding: 16px 24px;
            border-bottom: 1px solid #f3f4f6;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 0.8fr;
            align-items: center;
            gap: 16px;
        }
        .attendance-row:last-child {
            border-bottom: none;
        }
        .attendance-employee {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .attendance-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }
        .attendance-name {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 2px;
        }
        .attendance-id {
            font-size: 12px;
            color: #9ca3af;
        }
        .attendance-time {
            text-align: center;
        }
        .attendance-time-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .attendance-time-value {
            font-size: 13px;
            color: #374151;
            font-weight: 500;
        }
        .attendance-time-value.missing {
            color: #d1d5db;
        }
        .attendance-status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }
        .attendance-status-badge.present {
            background: #dcfce7;
            color: #166534;
        }
        .attendance-status-badge.late {
            background: #fef3c7;
            color: #92400e;
        }
        .attendance-status-badge.absent {
            background: #fee2e2;
            color: #991b1b;
        }
        .attendance-status-badge.on-leave {
            background: #dbeafe;
            color: #1e40af;
        }
        .weekly-summary-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            padding: 20px 24px;
            margin-top: 20px;
        }
        .weekly-summary-title {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 16px;
        }
        .weekly-summary-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 12px;
        }
        .weekly-day-card {
            text-align: center;
            padding: 16px 12px;
            border-radius: 12px;
            background: #f9fafb;
            transition: all 0.2s;
        }
        .weekly-day-card:hover {
            background: #f3f4f6;
        }
        .weekly-day-name {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .weekly-day-status {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 8px;
        }
        .weekly-day-count {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .weekly-day-count.present { color: #10b981; }
        .weekly-day-count.absent { color: #ef4444; }
        .weekly-day-percentage {
            font-size: 11px;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .weekly-day-percentage.up { color: #10b981; }
        .weekly-day-percentage.down { color: #ef4444; }
        @media (max-width: 991px) {
            .attendance-row {
                grid-template-columns: 2fr 1fr 1fr 1fr 1fr 0.8fr;
                gap: 12px;
            }
        }
        @media (max-width: 768px) {
            .attendance-stats-value {
                font-size: 24px;
            }
            .weekly-summary-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .attendance-row {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                padding: 16px;
            }
            .attendance-employee {
                grid-column: 1 / -1;
            }
        }
        @media (max-width: 576px) {
            .attendance-stats-card {
                padding: 12px 8px;
                border-radius: 12px;
            }
            .attendance-stats-value {
                font-size: 18px;
                margin-bottom: 2px;
            }
            .attendance-stats-label {
                font-size: 11px;
            }
            .row.g-3 {
                --bs-gutter-x: 8px;
                --bs-gutter-y: 8px;
            }
            .weekly-summary-card {
                padding: 16px;
                margin-top: 12px;
            }
            .weekly-summary-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .weekly-day-card {
                padding: 12px 8px;
            }
            .weekly-day-count {
                font-size: 16px;
            }
            .weekly-summary-title {
                font-size: 14px;
                margin-bottom: 12px;
            }
            .calendar-card {
                display: none;
            }
            .attendance-list-card {
                background: transparent;
                box-shadow: none;
                border-radius: 0;
            }
            .attendance-list-header {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                background: white;
                border-radius: 12px;
                margin-bottom: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            }
            .attendance-rows {
                display: flex;
                flex-direction: column;
                gap: 12px;
                padding: 0 12px 12px;
            }
            .attendance-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                padding: 16px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
                border-bottom: none;
            }
            .attendance-row > div {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }
            .attendance-row > div::before {
                content: attr(data-label);
                font-size: 10px;
                color: #9ca3af;
                text-transform: uppercase;
                font-weight: 500;
            }
            .attendance-employee {
                grid-column: 1 / -1;
                flex-direction: row;
                align-items: center;
                padding-bottom: 12px;
                border-bottom: 1px solid #f3f4f6;
            }
            .attendance-employee::before {
                display: none !important;
            }
            .attendance-name {
                font-size: 15px;
            }
            .attendance-time {
                text-align: left;
            }
            .attendance-time-label {
                display: block;
                font-size: 10px;
                color: #9ca3af;
                margin-bottom: 2px;
            }
            .attendance-time-value {
                font-size: 13px;
                font-weight: 500;
            }
            .attendance-status-badge {
                font-size: 10px;
                padding: 3px 8px;
            }
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Attendance Monitoring</h2>
                    <p class="text-secondary mb-0">Track employee attendance and check-ins</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="top-action-btn">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg">
                    <div class="attendance-stats-card">
                        <div class="attendance-stats-value total">1,247</div>
                        <div class="attendance-stats-label">Total Employees</div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="attendance-stats-card">
                        <div class="attendance-stats-value present">1,189</div>
                        <div class="attendance-stats-label">Present</div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="attendance-stats-card">
                        <div class="attendance-stats-value absent">35</div>
                        <div class="attendance-stats-label">Absent</div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="attendance-stats-card">
                        <div class="attendance-stats-value late">15</div>
                        <div class="attendance-stats-label">Late Arrivals</div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="attendance-stats-card">
                        <div class="attendance-stats-value leave">8</div>
                        <div class="attendance-stats-label">On Leave</div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row g-4">
                <!-- Calendar -->
                <div class="col-lg-3">
                    <div class="calendar-card">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Select Date</label>
                        </div>
                        <div class="calendar-header">
                            <button class="calendar-nav-btn">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <span class="calendar-title">April 2026</span>
                            <button class="calendar-nav-btn">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        <div class="calendar-grid">
                            <div class="calendar-day-header">Su</div>
                            <div class="calendar-day-header">Mo</div>
                            <div class="calendar-day-header">Tu</div>
                            <div class="calendar-day-header">We</div>
                            <div class="calendar-day-header">Th</div>
                            <div class="calendar-day-header">Fr</div>
                            <div class="calendar-day-header">Sa</div>
                            
                            <div class="calendar-day other-month">29</div>
                            <div class="calendar-day other-month">30</div>
                            <div class="calendar-day other-month">31</div>
                            <div class="calendar-day">1</div>
                            <div class="calendar-day">2</div>
                            <div class="calendar-day">3</div>
                            <div class="calendar-day">4</div>
                            
                            <div class="calendar-day">5</div>
                            <div class="calendar-day">6</div>
                            <div class="calendar-day">7</div>
                            <div class="calendar-day">8</div>
                            <div class="calendar-day">9</div>
                            <div class="calendar-day">10</div>
                            <div class="calendar-day">11</div>
                            
                            <div class="calendar-day">12</div>
                            <div class="calendar-day today">13</div>
                            <div class="calendar-day">14</div>
                            <div class="calendar-day">15</div>
                            <div class="calendar-day active">16</div>
                            <div class="calendar-day">17</div>
                            <div class="calendar-day">18</div>
                            
                            <div class="calendar-day">19</div>
                            <div class="calendar-day">20</div>
                            <div class="calendar-day">21</div>
                            <div class="calendar-day">22</div>
                            <div class="calendar-day">23</div>
                            <div class="calendar-day">24</div>
                            <div class="calendar-day">25</div>
                            
                            <div class="calendar-day">26</div>
                            <div class="calendar-day">27</div>
                            <div class="calendar-day">28</div>
                            <div class="calendar-day">29</div>
                            <div class="calendar-day">30</div>
                            <div class="calendar-day other-month">1</div>
                            <div class="calendar-day other-month">2</div>
                        </div>
                    </div>
                </div>

                <!-- Daily Attendance List -->
                <div class="col-lg-9">
                    <div class="attendance-list-card">
                        <div class="attendance-list-header">
                            <div>
                                <div class="attendance-list-title">Daily Attendance - February 21, 2026</div>
                                <div class="attendance-list-subtitle">Real-time attendance tracking</div>
                            </div>
                            <div class="dropdown">
                                <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    All Status
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item active" href="#">All Status</a></li>
                                    <li><a class="dropdown-item" href="#">Present</a></li>
                                    <li><a class="dropdown-item" href="#">Late</a></li>
                                    <li><a class="dropdown-item" href="#">Absent</a></li>
                                    <li><a class="dropdown-item" href="#">On Leave</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="attendance-rows">
                            @php
                                $attendanceData = [
                                    ['name' => 'Alice Johnson', 'id' => 'EMP001', 'initials' => 'AJ', 'color' => '#8b5cf6', 'checkIn' => '09:05 AM', 'checkOut' => '06:15 PM', 'hours' => '9h 10m', 'location' => 'Office - SF', 'status' => 'present', 'statusLabel' => 'Present'],
                                    ['name' => 'Bob Smith', 'id' => 'EMP002', 'initials' => 'BS', 'color' => '#3b82f6', 'checkIn' => '09:15 AM', 'checkOut' => '06:00 PM', 'hours' => '8h 45m', 'location' => 'Office - NY', 'status' => 'late', 'statusLabel' => 'Late'],
                                    ['name' => 'Carol Williams', 'id' => 'EMP003', 'initials' => 'CW', 'color' => '#6366f1', 'checkIn' => '-', 'checkOut' => '-', 'hours' => '0h', 'location' => '-', 'status' => 'absent', 'statusLabel' => 'Absent'],
                                    ['name' => 'David Brown', 'id' => 'EMP004', 'initials' => 'DB', 'color' => '#f59e0b', 'checkIn' => '08:55 AM', 'checkOut' => '06:10 PM', 'hours' => '9h 15m', 'location' => 'Remote', 'status' => 'present', 'statusLabel' => 'Present'],
                                    ['name' => 'Emma Davis', 'id' => 'EMP005', 'initials' => 'ED', 'color' => '#ec4899', 'checkIn' => '-', 'checkOut' => '-', 'hours' => '0h', 'location' => '-', 'status' => 'on-leave', 'statusLabel' => 'On Leave'],
                                ];
                            @endphp

                            @foreach($attendanceData as $record)
                            <div class="attendance-row">
                                <div class="attendance-employee" data-label="Employee">
                                    <div class="attendance-avatar" style="background: {{ $record['color'] }};">
                                        {{ $record['initials'] }}
                                    </div>
                                    <div>
                                        <div class="attendance-name">{{ $record['name'] }}</div>
                                        <div class="attendance-id">{{ $record['id'] }}</div>
                                    </div>
                                </div>
                                <div class="attendance-time" data-label="Check In">
                                    <div class="attendance-time-label">Check In</div>
                                    <div class="attendance-time-value {{ $record['checkIn'] === '-' ? 'missing' : '' }}">{{ $record['checkIn'] }}</div>
                                </div>
                                <div class="attendance-time" data-label="Check Out">
                                    <div class="attendance-time-label">Check Out</div>
                                    <div class="attendance-time-value {{ $record['checkOut'] === '-' ? 'missing' : '' }}">{{ $record['checkOut'] }}</div>
                                </div>
                                <div class="attendance-time" data-label="Hours">
                                    <div class="attendance-time-label">Hours</div>
                                    <div class="attendance-time-value">{{ $record['hours'] }}</div>
                                </div>
                                <div class="attendance-time" data-label="Location">
                                    <div class="attendance-time-label">Location</div>
                                    <div class="attendance-time-value {{ $record['location'] === '-' ? 'missing' : '' }}">{{ $record['location'] }}</div>
                                </div>
                                <div data-label="Status">
                                    <span class="attendance-status-badge {{ $record['status'] }}">{{ $record['statusLabel'] }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

            <!-- Weekly Summary - Full Width -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="weekly-summary-card">
                        <div class="weekly-summary-title">Weekly Attendance Summary</div>
                        <div class="weekly-summary-grid">
                            @php
                                $weeklyData = [
                                    ['day' => 'Mon', 'status' => 'Present', 'count' => '1234', 'percentage' => '98%', 'trend' => 'up'],
                                    ['day' => 'Tue', 'status' => 'Present', 'count' => '1221', 'percentage' => '97.9%', 'trend' => 'up'],
                                    ['day' => 'Wed', 'status' => 'Present', 'count' => '1189', 'percentage' => '95.3%', 'trend' => 'up'],
                                    ['day' => 'Thu', 'status' => 'Present', 'count' => '1240', 'percentage' => '99.4%', 'trend' => 'up'],
                                    ['day' => 'Fri', 'status' => 'Present', 'count' => '1210', 'percentage' => '97%', 'trend' => 'up'],
                                    ['day' => 'Sat', 'status' => 'Present', 'count' => '890', 'percentage' => '71.4%', 'trend' => 'down'],
                                    ['day' => 'Sun', 'status' => 'Absent', 'count' => '45', 'percentage' => '3.6%', 'trend' => 'down'],
                                ];
                            @endphp

                            @foreach($weeklyData as $day)
                            <div class="weekly-day-card">
                                <div class="weekly-day-name">{{ $day['day'] }}</div>
                                <div class="weekly-day-status">{{ $day['status'] }}</div>
                                <div class="weekly-day-count {{ $day['trend'] === 'down' && $day['status'] === 'Absent' ? 'absent' : 'present' }}">{{ $day['count'] }}</div>
                                <div class="weekly-day-percentage {{ $day['trend'] }}">
                                    <i class="fas fa-arrow-{{ $day['trend'] === 'up' ? 'up' : 'down' }}"></i>
                                    {{ $day['percentage'] }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Calendar day selection
        document.querySelectorAll('.calendar-day:not(.other-month)').forEach(day => {
            day.addEventListener('click', function() {
                document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
