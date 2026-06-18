@extends('layouts.employee')

@section('title', 'Dashboard')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Welcome Header & Clock -->
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="text-secondary small mb-0">
                <span class="badge bg-primary-opacity-05 text-primary border border-primary-opacity-10 px-2 py-1 rounded-pill me-2">
                    <i class="fas fa-id-badge me-1"></i> {{ Auth::user()->employeeProfile->employee_id ?? 'N/A' }}
                </span>
                Here's a quick look at your activity and statistics for today.
            </p>
        </div>
        
        <div class="d-flex align-items-center gap-3 animate__animated animate__fadeInRight">
            <div class="card border-0 shadow-sm rounded-4 px-4 py-2 bg-white d-flex align-items-center flex-row gap-3 hover-lift transition-all">
                <div class="rounded-circle bg-primary bg-opacity-10 p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fas fa-clock text-primary fa-lg"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark fs-5 mb-0" id="dashboard-clock">00:00:00</div>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->role === 'candidate')
        @include('employee.partials.candidate-dashboard')
    @else
        <!-- Stats Grid -->
        <div class="row g-3 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <!-- Projects Card -->
            <div class="col-6 col-md-4 col-lg">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all" onclick="window.location.href='{{ route('employee.projects') }}'" style="cursor: pointer;">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="stat-icon bg-blue-light mb-3">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-2">Total Projects</h6>
                        <div class="h3 fw-bold text-dark mb-0">{{ $dashboardStats['total_projects'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- Active Projects Card -->
            <div class="col-6 col-md-4 col-lg">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all" onclick="window.location.href='{{ route('employee.projects') }}'" style="cursor: pointer;">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="stat-icon bg-orange-light mb-3">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-2">Active Projects</h6>
                        <div class="h3 fw-bold text-dark mb-0">{{ $dashboardStats['active_projects'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- Approved Leaves Card -->
            <div class="col-6 col-md-4 col-lg">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all" onclick="window.location.href='{{ route('employee.my-leaves') }}'" style="cursor: pointer;">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="stat-icon bg-green-light mb-3">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-2">Approved Leaves</h6>
                        <div class="h3 fw-bold text-dark mb-0">{{ $dashboardStats['approved_leaves'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- Pending Leaves Card -->
            <div class="col-6 col-md-4 col-lg">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all" onclick="window.location.href='{{ route('employee.my-leaves') }}'" style="cursor: pointer;">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="stat-icon bg-warning-light mb-3">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-2">Pending Leaves</h6>
                        <div class="h3 fw-bold text-dark mb-0">{{ $dashboardStats['pending_leaves'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- Total Attendance Card -->
            <div class="col-6 col-md-4 col-lg">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all" onclick="window.location.href='{{ route('employee.attendance-summary') }}'" style="cursor: pointer;">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="stat-icon bg-purple-light mb-3">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-2">Present Today</h6>
                        <div class="h3 fw-bold text-dark mb-0">{{ $todayAttendance ? 'Yes' : 'No' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- Attendance Overview Chart -->
            <div class="col-lg-8 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Attendance Analytics</h5>
                            <small class="text-secondary opacity-75">Visual representation of your attendance pattern</small>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm rounded-pill px-3 border" type="button" data-bs-toggle="dropdown">
                                Last 6 Months <i class="fas fa-chevron-down ms-1 small"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body px-4 pb-4 pt-0">
                        <div style="height: 300px;">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company Holidays -->
            <div class="col-lg-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="fas fa-umbrella-beach text-primary me-2"></i>Company Holidays
                            </h5>
                            <small class="text-secondary opacity-75">HR scheduled off days</small>
                        </div>
                        @php $upcomingCount = $holidays->filter(fn($h) => $h->start_date->isFuture() || $h->start_date->isToday())->count(); @endphp
                        @if($upcomingCount > 0)
                        <span class="badge bg-primary rounded-pill px-2">{{ $upcomingCount }} upcoming</span>
                        @endif
                    </div>
                    <div class="card-body px-3 pb-3 pt-0" style="max-height: 320px; overflow-y: auto;">
                        @forelse($holidays as $holiday)
                            @php
                                $isUpcoming = $holiday->start_date->isFuture() || $holiday->start_date->isToday();
                                $days = $holiday->start_date->diffInDays($holiday->end_date) + 1;
                            @endphp
                            <div class="d-flex align-items-center gap-3 py-2 border-bottom border-light">
                                <!-- Mini calendar icon -->
                                <div class="text-center rounded-3 flex-shrink-0 {{ $isUpcoming ? 'bg-primary bg-opacity-10 text-primary' : 'bg-light text-secondary' }}" style="min-width:52px; height:52px; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                    <span class="text-uppercase fw-bold d-block" style="font-size:0.65rem; letter-spacing:0.5px; line-height:1;">{{ $holiday->start_date->format('M') }}</span>
                                    <span class="fw-bold lh-1" style="font-size:1.1rem;">
                                        @if($holiday->start_date->format('d') == $holiday->end_date->format('d'))
                                            {{ $holiday->start_date->format('d') }}
                                        @else
                                            {{ $holiday->start_date->format('d') }}-{{ $holiday->end_date->format('d') }}
                                        @endif
                                    </span>
                                </div>
                                <!-- Info -->
                                <div class="flex-grow-1 min-width-0">
                                    <h6 class="fw-bold mb-0 small truncate {{ $isUpcoming ? 'text-dark' : 'text-secondary' }}">{{ $holiday->event_name }}</h6>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="badge {{ $isUpcoming ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-light text-secondary border' }} rounded-pill" style="font-size:0.65rem;">
                                            {{ $isUpcoming ? 'Upcoming' : 'Past' }}
                                        </span>
                                        <span class="text-secondary" style="font-size:0.7rem;">{{ $days }} {{ $days == 1 ? 'day' : 'days' }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="far fa-calendar-times fa-3x mb-3 d-block"></i>
                                <p class="small fw-semibold mb-0">No holidays scheduled</p>
                                <p class="extra-small">HR will post holidays here.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- Weekly Hours Chart -->
            <div class="col-lg-6 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h5 class="fw-bold mb-0 text-dark">Weekly Productivity</h5>
                        <small class="text-secondary opacity-75">Work hours distribution for the current week</small>
                    </div>
                    <div class="card-body px-4 pb-4 pt-0">
                        <div style="height: 250px;">
                            <canvas id="hoursChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-6 animate__animated animate__fadeInUp" style="animation-delay: 0.5s">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h5 class="fw-bold mb-0 text-dark">Quick Actions</h5>
                        <small class="text-secondary opacity-75">Most frequent operations</small>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            @foreach($quickActions as $action)
                            <div class="col-6">
                                <a href="{{ route($action['route']) }}" class="text-decoration-none">
                                    <div class="card border rounded-4 p-3 h-100 hover-lift transition-all text-center bg-light bg-opacity-50">
                                        <div class="rounded-circle bg-white shadow-sm mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas {{ $action['icon'] }} text-primary fs-5"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark small mb-1">{{ $action['title'] }}</h6>
                                        <p class="text-secondary extra-small mb-0">{{ $action['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.6s">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <h5 class="fw-bold text-dark mb-0">Recent Activities</h5>
                <a href="{{ route('employee.recent-activities') }}" class="btn btn-link btn-sm text-decoration-none fw-bold">View All <i class="fas fa-chevron-right ms-1"></i></a>
            </div>
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="list-group list-group-flush">
                    @forelse($recentActivities as $activity)
                    <div class="list-group-item d-flex align-items-center gap-3 p-3 border-bottom border-light hover-bg-light transition-all cursor-pointer">
                        <div class="{{ $activity['badge_class'] }} rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 44px; height: 44px;">
                            <i class="fas {{ $activity['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-bold text-dark mb-0 truncate">{{ $activity['title'] }}</h6>
                                <small class="text-secondary opacity-75">{{ $activity['time']->diffForHumans() }}</small>
                            </div>
                            <p class="text-secondary small mb-0 truncate">{{ $activity['description'] }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="p-5 text-center opacity-50">
                        <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                        <p class="fw-bold">No recent activities found</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Real-time Clock for Dashboard
    function updateDashboardClock() {
        const options = { 
            timeZone: 'Asia/Karachi',
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit',
            hour12: true 
        };
        const formatter = new Intl.DateTimeFormat('en-US', options);
        const clockElement = document.getElementById('dashboard-clock');
        if (clockElement) {
            clockElement.textContent = formatter.format(new Date());
        }
    }
    setInterval(updateDashboardClock, 1000);
    updateDashboardClock();

    // Pass PHP chart data to JavaScript
    @if(Auth::user()->role !== 'candidate')
    window.employeeAttendanceLabels = @json($chartData['attendance']['labels']);
    window.employeeAttendancePresent = @json($chartData['attendance']['present']);
    window.employeeAttendanceAbsent = @json($chartData['attendance']['absent']);
    window.employeeWeeklyHoursLabels = @json($chartData['weeklyHours']['labels']);
    window.employeeWeeklyHoursData = @json($chartData['weeklyHours']['data']);
    @endif
    
    // Initialize charts with modern styles
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Chart === 'undefined') return;

        const ctxAttendance = document.getElementById('attendanceChart')?.getContext('2d');
        if (ctxAttendance) {
            new Chart(ctxAttendance, {
                type: 'bar',
                data: {
                    labels: window.employeeAttendanceLabels,
                    datasets: [
                        {
                            label: 'Present',
                            data: window.employeeAttendancePresent,
                            backgroundColor: '#4F46E5',
                            borderRadius: 6,
                            barThickness: 20
                        },
                        {
                            label: 'Absent',
                            data: window.employeeAttendanceAbsent,
                            backgroundColor: '#E2E8F0',
                            borderRadius: 6,
                            barThickness: 20
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true, padding: 20 } }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { borderDash: [5, 5] } }
                    }
                }
            });
        }

        const ctxHours = document.getElementById('hoursChart')?.getContext('2d');
        if (ctxHours) {
            new Chart(ctxHours, {
                type: 'line',
                data: {
                    labels: window.employeeWeeklyHoursLabels,
                    datasets: [{
                        label: 'Work Hours',
                        data: window.employeeWeeklyHoursData,
                        borderColor: '#4F46E5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4F46E5',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { borderDash: [5, 5] } }
                    }
                }
            });
        }
    });
</script>

<style>
    .extra-small { font-size: 0.7rem; }
    .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hover-bg-light:hover { background-color: #f8fafc; }
    .tracking-wider { letter-spacing: 0.05em; }
    .border-start-md { border-left: 1px solid #e2e8f0; }
    @media (max-width: 767.98px) {
        .border-start-md { border-left: none; }
    }
</style>
@endpush
