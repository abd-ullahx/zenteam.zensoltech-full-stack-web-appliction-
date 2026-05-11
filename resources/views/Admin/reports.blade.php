<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Zen Teams | Reports & Analytics</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Reports & Analytics</h1>
                    <p class="text-secondary small mb-0">View system-wide reports and analytics</p>
                </div>
                <a href="{{ route('admin.reports.export') }}" class="btn btn-primary mt-2 mt-md-0">
                    <i class="fas fa-download me-2"></i>Export Report
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Total Employees</p>
                                <h3 class="fw-bold mb-0">{{ number_format($totalEmployees) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-success bg-opacity-10 rounded-3 text-success">
                                <i class="fas fa-chart-line fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Avg Attendance</p>
                                <h3 class="fw-bold mb-0">{{ $avgAttendance }}%</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-info bg-opacity-10 rounded-3 text-info">
                                <i class="fas fa-calendar-alt fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Leave Days Used</p>
                                <h3 class="fw-bold mb-0">{{ number_format($totalLeaveDays) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-warning bg-opacity-10 rounded-3 text-warning">
                                <i class="fas fa-building fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Departments</p>
                                <h3 class="fw-bold mb-0">{{ $totalDepartments }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="row g-4 mb-4">
                <!-- Attendance Chart -->
                <div class="col-md-6 animate__animated animate__fadeInLeft">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-4 text-start text-dark">Attendance Distribution (Current Month)</h5>
                            <div style="max-height: 300px;">
                                <canvas id="attendanceChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leave Chart -->
                <div class="col-md-6 animate__animated animate__fadeInRight">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-4 text-start text-dark">Leave Requests Breakdown</h5>
                            <div style="max-height: 300px;">
                                <canvas id="leaveChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Candidates Chart -->
                <div class="col-md-6 animate__animated animate__fadeInLeft" style="animation-delay: 0.1s;">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-4 text-start text-dark">Hiring Pipeline</h5>
                            <div style="max-height: 300px;">
                                <canvas id="candidateChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Department Chart -->
                <div class="col-md-6 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-4 text-start text-dark">Workforce by Department</h5>
                            <div style="max-height: 300px;">
                                <canvas id="departmentChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Attendance Chart
        const attCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Late', 'Absent'],
                datasets: [{
                    data: [{{ $attendanceStats['present'] }}, {{ $attendanceStats['late'] }}, {{ $attendanceStats['absent'] }}],
                    backgroundColor: ['#198754', '#ffc107', '#dc3545'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Leave Chart
        const leaveCtx = document.getElementById('leaveChart').getContext('2d');
        new Chart(leaveCtx, {
            type: 'pie',
            data: {
                labels: ['Approved', 'Pending', 'Rejected'],
                datasets: [{
                    data: [{{ $leaveStats['approved'] }}, {{ $leaveStats['pending'] }}, {{ $leaveStats['rejected'] }}],
                    backgroundColor: ['#198754', '#0d6efd', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Candidate Chart
        const candCtx = document.getElementById('candidateChart').getContext('2d');
        new Chart(candCtx, {
            type: 'bar',
            data: {
                labels: ['Hired', 'Pending', 'Rejected'],
                datasets: [{
                    label: 'Applications',
                    data: [{{ $candidateStats['hired'] }}, {{ $candidateStats['pending'] }}, {{ $candidateStats['rejected'] }}],
                    backgroundColor: ['#198754', '#0d6efd', '#dc3545'],
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Department Chart
        const deptCtx = document.getElementById('departmentChart').getContext('2d');
        new Chart(deptCtx, {
            type: 'polarArea',
            data: {
                labels: {!! json_encode(array_keys($departmentStats)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($departmentStats)) !!},
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.7)',
                        'rgba(111, 66, 193, 0.7)',
                        'rgba(214, 51, 132, 0.7)',
                        'rgba(25, 135, 84, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(13, 202, 240, 0.7)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
