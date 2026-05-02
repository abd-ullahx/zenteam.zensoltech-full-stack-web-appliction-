<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Leave</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Leave Management</h1>
                    <p class="text-muted mb-0">Apply for leaves and track your requests</p>
                </div>
                <button class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Apply Leave
                </button>
            </div>

            <!-- Leave Cards Grid -->
            <div class="row g-4 mb-4">
                <!-- Casual Leave -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-dark mb-0">Casual Leave</h5>
                                <i class="far fa-calendar text-primary"></i>
                            </div>
                            <div class="small">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Total</span>
                                    <span class="fw-medium">12 days</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Used</span>
                                    <span class="fw-medium">3 days</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="text-muted">Remaining</span>
                                    <span class="fs-4 fw-bold text-primary">9 days</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Sick Leave -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold text-dark mb-0">Sick Leave</h5>
                                    <i class="fas fa-file-medical text-success"></i>
                                </div>
                                <div class="small">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Total</span>
                                        <span class="fw-medium">10 days</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Used</span>
                                        <span class="fw-medium">2 days</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="text-muted">Remaining</span>
                                        <span class="fs-4 fw-bold text-success">8 days</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Annual Leave -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold text-dark mb-0">Annual Leave</h5>
                                    <i class="far fa-calendar text-success"></i>
                                </div>
                                <div class="small">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Total</span>
                                        <span class="fw-medium">20 days</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Used</span>
                                        <span class="fw-medium">5 days</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="text-muted">Remaining</span>
                                        <span class="fs-4 fw-bold text-success">15 days</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leave Requests Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0">Leave Requests</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light text-muted text-uppercase small">
                                    <tr>
                                        <th class="py-3 px-4">Leave Type</th>
                                        <th class="py-3 px-4">Start Date</th>
                                        <th class="py-3 px-4">End Date</th>
                                        <th class="py-3 px-4 text-center">Days</th>
                                        <th class="py-3 px-4">Reason</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4">Applied On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="py-3 px-4 fw-medium">Casual Leave</td>
                                        <td class="py-3 px-4 text-muted">Apr 5, 2026</td>
                                        <td class="py-3 px-4 text-muted">Apr 7, 2026</td>
                                        <td class="py-3 px-4 text-center text-muted">3</td>
                                        <td class="py-3 px-4 text-muted">Personal work</td>
                                        <td class="py-3 px-4">
                                            <span class="badge bg-success-subtle text-success rounded-pill">
                                                <i class="fas fa-check small me-1"></i>Approved
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-muted">Mar 20</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 fw-medium">Sick Leave</td>
                                        <td class="py-3 px-4 text-muted">Mar 15, 2026</td>
                                        <td class="py-3 px-4 text-muted">Mar 16, 2026</td>
                                        <td class="py-3 px-4 text-center text-muted">2</td>
                                        <td class="py-3 px-4 text-muted">Medical checkup</td>
                                        <td class="py-3 px-4">
                                            <span class="badge bg-success-subtle text-success rounded-pill">
                                                <i class="fas fa-check small me-1"></i>Approved
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-muted">Mar 14</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>