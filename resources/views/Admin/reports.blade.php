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
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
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
                <button class="btn btn-primary mt-2 mt-md-0">
                    <i class="fas fa-download me-2"></i>Export Report
                </button>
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
                                <h3 class="fw-bold mb-0">1,248</h3>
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
                                <h3 class="fw-bold mb-0">96%</h3>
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
                                <h3 class="fw-bold mb-0">600</h3>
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
                                <h3 class="fw-bold mb-0">5</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Employees by Department</h5>
                            <div class="d-flex align-items-end justify-content-around" style="height: 250px; border-bottom: 1px solid #e9ecef;">
                                <div class="text-center">
                                    <div class="bg-primary rounded-top" style="width: 60px; height: 180px;"></div>
                                    <p class="text-muted small mt-2 mb-0">Engineering</p>
                                </div>
                                <div class="text-center">
                                    <div class="bg-primary rounded-top" style="width: 60px; height: 120px;"></div>
                                    <p class="text-muted small mt-2 mb-0">Sales</p>
                                </div>
                                <div class="text-center">
                                    <div class="bg-primary rounded-top" style="width: 60px; height: 80px;"></div>
                                    <p class="text-muted small mt-2 mb-0">Marketing</p>
                                </div>
                                <div class="text-center">
                                    <div class="bg-primary rounded-top" style="width: 60px; height: 40px;"></div>
                                    <p class="text-muted small mt-2 mb-0">HR</p>
                                </div>
                                <div class="text-center">
                                    <div class="bg-primary rounded-top" style="width: 60px; height: 60px;"></div>
                                    <p class="text-muted small mt-2 mb-0">Finance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Attendance Trend</h5>
                            <div class="d-flex flex-column justify-content-end" style="height: 250px;">
                                <svg viewBox="0 0 500 200" class="w-100" style="height: 200px;">
                                    <polyline fill="none" stroke="#198754" stroke-width="3" points="0,150 100,140 200,145 300,130 400,140 500,120"/>
                                </svg>
                                <div class="d-flex justify-content-between text-muted small">
                                    <span>Jan</span>
                                    <span>Feb</span>
                                    <span>Mar</span>
                                    <span>Apr</span>
                                    <span>May</span>
                                    <span>Jun</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Distribution & Quick Actions -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Leave Distribution</h5>
                            <div class="d-flex justify-content-center">
                                <div class="position-relative" style="width: 200px; height: 200px;">
                                    <div class="rounded-circle w-100 h-100" style="background: conic-gradient(#6f42c1 0% 50%, #0d6efd 50% 75%, #198754 75% 85%, #ffc107 85% 100%);"></div>
                                    <div class="position-absolute top-50 start-50 translate-middle bg-white rounded px-3 py-2 shadow-sm text-center">
                                        <p class="mb-0 small">Vacation</p>
                                        <p class="mb-0 fw-bold">312</p>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center gap-4 mt-3">
                                <span class="badge bg-primary">Sick Leave</span>
                                <span class="badge bg-success">Personal</span>
                                <span class="badge bg-warning text-dark">Others</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Quick Report Actions</h5>
                            <div class="d-flex flex-column gap-3">
                                <button class="btn btn-outline-secondary text-start d-flex align-items-center gap-3 p-3">
                                    <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0 small">Monthly Attendance Report</p>
                                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Generate monthly attendance summary</p>
                                    </div>
                                </button>
                                <button class="btn btn-outline-secondary text-start d-flex align-items-center gap-3 p-3">
                                    <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                                        <i class="fas fa-chart-pie"></i>
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0 small">Leave Analysis Report</p>
                                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Analyze leave patterns and usage</p>
                                    </div>
                                </button>
                                <button class="btn btn-outline-secondary text-start d-flex align-items-center gap-3 p-3">
                                    <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0 small">Workforce Statistics</p>
                                        <p class="text-muted mb-0" style="font-size: 0.75rem;">View comprehensive workforce data</p>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
