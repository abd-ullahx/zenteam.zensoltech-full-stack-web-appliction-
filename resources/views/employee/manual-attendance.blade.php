<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Manual Attendance | GovPortal</title>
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
                <h1 class="h3 fw-semibold mb-1">My Manual Attendance</h1>
                <p class="text-secondary">View your manual attendance request history</p>
            </div>

            <!-- Attendance Cards -->
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6">
                    <div class="card border-0 rounded-4 p-4 attendance-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #EEF2FF;">
                                    <i class="far fa-calendar-check text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">February 14, 2024</h5>
                                    <small class="text-secondary">Manual Attendance Request</small>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="background: #D1FAE5; color: #059669;">
                                <i class="fas fa-check-circle" style="font-size: 0.7rem;"></i> Approved
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-secondary d-block mb-1">Reason:</small>
                            <p class="mb-0">System error during check-in - network connectivity issue</p>
                        </div>
                        
                        <div class="mt-auto pt-3 border-top">
                            <div class="progress mb-2" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 100%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Approved by: Manager</small>
                                <small class="text-secondary">Feb 15, 2024</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6">
                    <div class="card border-0 rounded-4 p-4 attendance-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #EEF2FF;">
                                    <i class="far fa-calendar-check text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">February 10, 2024</h5>
                                    <small class="text-secondary">Manual Attendance Request</small>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="background: #D1FAE5; color: #059669;">
                                <i class="fas fa-check-circle" style="font-size: 0.7rem;"></i> Approved
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-secondary d-block mb-1">Reason:</small>
                            <p class="mb-0">Forgot to check-out due to emergency meeting</p>
                        </div>
                        
                        <div class="mt-auto pt-3 border-top">
                            <div class="progress mb-2" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 100%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Approved by: HR Department</small>
                                <small class="text-secondary">Feb 11, 2024</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6">
                    <div class="card border-0 rounded-4 p-4 attendance-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #EEF2FF;">
                                    <i class="far fa-calendar-check text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">January 28, 2024</h5>
                                    <small class="text-secondary">Manual Attendance Request</small>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="background: #D1FAE5; color: #059669;">
                                <i class="fas fa-check-circle" style="font-size: 0.7rem;"></i> Approved
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-secondary d-block mb-1">Reason:</small>
                            <p class="mb-0">Biometric device malfunction</p>
                        </div>
                        
                        <div class="mt-auto pt-3 border-top">
                            <div class="progress mb-2" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 100%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Approved by: Manager</small>
                                <small class="text-secondary">Jan 29, 2024</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .attendance-card {
            transition: box-shadow 0.3s ease;
        }
        .attendance-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
</body>
</html>
