<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Attendance</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="fs-2 fw-bold text-dark mb-1">My Attendance</h1>
                <p class="text-muted mb-0">View your attendance records and work hours</p>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <!-- Total Hours -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Total Hours</div>
                                <div class="stat-value">67.7</div>
                                <small class="text-muted">This month</small>
                            </div>
                            <div class="text-primary">
                                <i class="far fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Present Days -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Present Days</div>
                                <div class="stat-value">5</div>
                                <small class="text-muted">On time</small>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Late Days -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Late Days</div>
                                <div class="stat-value text-warning">2</div>
                                <small class="text-muted">After 9:00 AM</small>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Rate -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Attendance Rate</div>
                                <div class="stat-value text-success">100%</div>
                                <small class="text-muted">This month</small>
                            </div>
                            <div class="text-success">
                                <i class="far fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Records Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Attendance Records</h5>
                    <select class="form-select form-select-sm" style="width: auto;">
                        <option>March 2026</option>
                    </select>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light text-muted text-uppercase small">
                                <tr>
                                    <th class="py-3 px-4">Date</th>
                                    <th class="py-3 px-4">Check In</th>
                                    <th class="py-3 px-4">Check Out</th>
                                    <th class="py-3 px-4">Hours</th>
                                    <th class="py-3 px-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-3 px-4">Tue, Mar 24</td>
                                    <td class="py-3 px-4">09:00 AM</td>
                                    <td class="py-3 px-4">06:00 PM</td>
                                    <td class="py-3 px-4 fw-medium">9.0 hrs</td>
                                    <td class="py-3 px-4">
                                        <span class="badge bg-success-subtle text-success rounded-pill">
                                            <i class="fas fa-circle small me-1"></i>Present
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4">Mon, Mar 23</td>
                                    <td class="py-3 px-4">09:15 AM</td>
                                    <td class="py-3 px-4">06:05 PM</td>
                                    <td class="py-3 px-4 fw-medium">8.8 hrs</td>
                                    <td class="py-3 px-4">
                                        <span class="badge bg-warning-subtle text-warning rounded-pill">
                                            <i class="fas fa-circle small me-1"></i>Late
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>