<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leaves | GovPortal</title>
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
                <h1 class="h3 fw-semibold mb-1">My Leaves</h1>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E6F7F0 0%, #F0FDF4 100%);">
                        <div class="card-body p-3">
                            <small class="text-success d-block mb-1">Total Leave Balance</small>
                            <h3 class="fw-bold text-success mb-0">18 Days</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E8F4FD 0%, #F0F9FF 100%);">
                        <div class="card-body p-3">
                            <small class="text-primary d-block mb-1">Leave Taken</small>
                            <h3 class="fw-bold text-primary mb-0">9 Days</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #F3E8FD 0%, #FAF5FF 100%);">
                        <div class="card-body p-3">
                            <small class="text-purple d-block mb-1" style="color: #7C3AED;">Remaining</small>
                            <h3 class="fw-bold mb-0" style="color: #7C3AED;">9 Days</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Request Cards -->
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-calendar-check text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Annual Leave</h5>
                                <small class="text-secondary">Applied on Feb 10, 2024</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check-circle me-1"></i> Approved
                        </span>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Start Date</small>
                            <span class="fw-medium">March 15, 2024</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">End Date</small>
                            <span class="fw-medium">March 20, 2024</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Total Days</small>
                            <span class="fw-medium">6 days</span>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 p-3">
                        <small class="text-secondary d-block mb-1">Reason</small>
                        <p class="mb-0">Family vacation</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-danger bg-opacity-10 rounded-3 p-2" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-first-aid text-danger fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Sick Leave</h5>
                                <small class="text-secondary">Applied on Feb 5, 2024</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check-circle me-1"></i> Approved
                        </span>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Start Date</small>
                            <span class="fw-medium">February 5, 2024</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">End Date</small>
                            <span class="fw-medium">February 6, 2024</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Total Days</small>
                            <span class="fw-medium">2 days</span>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 p-3">
                        <small class="text-secondary d-block mb-1">Reason</small>
                        <p class="mb-0">Medical emergency</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-coffee text-warning fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Casual Leave</h5>
                                <small class="text-secondary">Applied on Jan 18, 2024</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check-circle me-1"></i> Approved
                        </span>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Start Date</small>
                            <span class="fw-medium">January 20, 2024</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">End Date</small>
                            <span class="fw-medium">January 20, 2024</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Total Days</small>
                            <span class="fw-medium">1 days</span>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 p-3">
                        <small class="text-secondary d-block mb-1">Reason</small>
                        <p class="mb-0">Personal matters</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
