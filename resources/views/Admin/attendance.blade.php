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
    <title>Zen Teams | Attendance Control</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Attendance Control</h1>
                    <p class="text-secondary small mb-0">Monitor and manage employee attendance</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                        <div class="mx-auto mb-3 bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                        <h3 class="fw-bold mb-1">820</h3>
                        <p class="text-muted small text-uppercase mb-0" style="font-size: 0.7rem;">Present today</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                        <div class="mx-auto mb-3 bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-times-circle fa-lg"></i>
                        </div>
                        <h3 class="fw-bold mb-1">36</h3>
                        <p class="text-muted small text-uppercase mb-0" style="font-size: 0.7rem;">Absent today</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                        <div class="mx-auto mb-3 bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                        <h3 class="fw-bold mb-1">42</h3>
                        <p class="text-muted small text-uppercase mb-0" style="font-size: 0.7rem;">Late Entries</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                        <div class="mx-auto mb-3 bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-calendar-check fa-lg"></i>
                        </div>
                        <h3 class="fw-bold mb-1">96%</h3>
                        <p class="text-muted small text-uppercase mb-0" style="font-size: 0.7rem;">Attendance Rate</p>
                    </div>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Search employees...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" value="2024-06-20">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3 px-4">Employee</th>
                                    <th class="py-3 px-4">Date</th>
                                    <th class="py-3 px-4">Check In</th>
                                    <th class="py-3 px-4">Check Out</th>
                                    <th class="py-3 px-4">Location</th>
                                    <th class="py-3 px-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-3 px-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem; font-weight: 600;">J</div>
                                            <span class="fw-medium">John Doe</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-secondary">2024-06-20</td>
                                    <td class="py-3 px-4 text-primary fw-medium">09:05 AM</td>
                                    <td class="py-3 px-4 text-primary fw-medium">06:15 PM</td>
                                    <td class="py-3 px-4 text-secondary"><i class="fas fa-map-marker-alt me-1 small"></i>Office</td>
                                    <td class="py-3 px-4"><span class="badge bg-success-subtle text-success rounded-pill">P</span></td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-info bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem; font-weight: 600;">S</div>
                                            <span class="fw-medium">Sarah Williams</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-secondary">2024-06-20</td>
                                    <td class="py-3 px-4 text-warning fw-medium">09:30 AM</td>
                                    <td class="py-3 px-4 text-warning fw-medium">06:10 PM</td>
                                    <td class="py-3 px-4 text-secondary"><i class="fas fa-map-marker-alt me-1 small"></i>Office</td>
                                    <td class="py-3 px-4"><span class="badge bg-warning-subtle text-warning rounded-pill">L</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Geo-fence Configuration -->
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Geo-fence Configuration</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center gap-2 text-primary fw-bold mb-2">
                                        <i class="fas fa-map-marker-alt"></i> Main Office
                                    </div>
                                    <p class="text-secondary small mb-1">123 Business Street, City</p>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">Radius: 100 meters</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center gap-2 text-primary fw-bold mb-2">
                                        <i class="fas fa-map-marker-alt"></i> Branch Office
                                    </div>
                                    <p class="text-secondary small mb-1">456 Commerce Avenue, City</p>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">Radius: 100 meters</p>
                                </div>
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
