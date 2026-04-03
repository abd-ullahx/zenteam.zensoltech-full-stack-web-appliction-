<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GovPortal | Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Welcome Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h2 class="h4 fw-semibold mb-1">Welcome Back, {{ Auth::user()->name }}!</h2>
                        <p class="text-secondary mb-0">Here's what's happening with your account today.</p>
                    </div>
                    <div class="badge bg-light text-dark rounded-pill px-3 py-2 mt-2 mt-sm-0">
                        <i class="far fa-calendar-alt me-2"></i> {{ now()->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">
                            @if(Auth::user()->role === 'employee')
                                <div class="stat-icon bg-blue-light"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg></div>
                                <div>
                                    <h6 class="text-secondary small mb-1">Total Projects</h6>
                                    <div class="h5 h3-xl fw-bold mb-0">3</div>
                                </div>
                            @else
                                <div class="stat-icon bg-blue-light"><i class="fas fa-file-alt"></i></div>
                                <div>
                                    <h6 class="text-secondary small mb-1">Total Applications</h6>
                                    <div class="h5 h3-xl fw-bold mb-0">3</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">  
                            @if(Auth::user()->role === 'employee')
                                <div class="stat-icon bg-orange-light"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path><path d="M8 10v4"></path><path d="M12 10v2"></path><path d="M16 10v6"></path></svg></div>
                                <div>
                                    <h6 class="text-secondary small mb-1">Active Projects</h6>
                                    <div class="h5 h3-xl fw-bold mb-0">2</div>
                                </div>
                            @else
                                <div class="stat-icon bg-orange-light"><i class="fas fa-clock"></i></div>
                                <div>
                                    <h6 class="text-secondary small mb-1">Pending Leaves</h6>
                                    <div class="h5 h3-xl fw-bold mb-0">1</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">
                            <div class="stat-icon bg-green-light"><i class="fas fa-calendar-week"></i></div>
                            <div>
                                <h6 class="text-secondary small mb-1">Attendance Rate</h6>
                                <div class="h5 h3-xl fw-bold mb-0">98<small class="fs-6">%</small></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">
                            <div class="stat-icon bg-orange-light"><i class="fas fa-list-check"></i></div>
                            <div>
                                <h6 class="text-secondary small mb-1">Active Tasks</h6>
                                <div class="h5 h3-xl fw-bold mb-0">5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">
                            <div class="stat-icon bg-blue-light"><i class="fas fa-tasks"></i></div>
                            <div>
                                <h6 class="text-secondary small mb-1">Total Tasks</h6>
                                <div class="h5 h3-xl fw-bold mb-0">12</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">
                            <div class="stat-icon bg-green-light"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <h6 class="text-secondary small mb-1">Approved Leaves</h6>
                                <div class="h5 h3-xl fw-bold mb-0">8</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-2 gap-xl-3">
                            <div class="stat-icon bg-warning-light"><i class="fas fa-hourglass-half"></i></div>
                            <div>
                                <h6 class="text-secondary small mb-1">Pending Leaves</h6>
                                <div class="h5 h3-xl fw-bold mb-0">2</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-6 h-6 text-gray-700"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg> 
                Quick Actions</h5>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.available-jobs') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-briefcase"></i></div>
                            <h6 class="fw-semibold text-dark">Available Jobs</h6>
                            <p class="text-secondary small mb-0">Browse and apply for open positions</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.apply-leave') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-calendar-alt"></i></div>
                            <h6 class="fw-semibold text-dark">Apply Leave</h6>
                            <p class="text-secondary small mb-0">Request time off</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.view-tracking') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-route"></i></div>
                            <h6 class="fw-semibold text-dark">View Tracking</h6>
                            <p class="text-secondary small mb-0">Track application status</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route('employee.attendance-summary') }}" class="text-decoration-none">
                        <div class="card action-card h-100 text-center p-3">
                            <div class="action-icon-lg mx-auto mb-3"><i class="fas fa-user-check"></i></div>
                            <h6 class="fw-semibold text-dark">Attendance Summary</h6>
                            <p class="text-secondary small mb-0">View attendance records</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0"><i class="fas fa-history text-info me-2"></i> Recent Activities</h5>
                <a href="#" class="text-decoration-none small">View All <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="badge-soft-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">Leave Application Approved</h6>
                            <p class="text-secondary small mb-1">Your sick leave for Feb 20–21 has been approved</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> 2 days ago</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="badge-soft-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">New Task Assigned</h6>
                            <p class="text-secondary small mb-1">Complete monthly progress report</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> Yesterday</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex gap-3 p-3">
                        <div class="badge-soft-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <i class="fas fa-fingerprint"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-1">Attendance Marked</h6>
                            <p class="text-secondary small mb-1">Check-in recorded at 9:05 AM</p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> Today, 09:05 AM</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
