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
    <title>Zen Teams | Leave Management</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Leave Management</h1>
                    <p class="text-secondary small mb-0">Manage leave policies and requests</p>
                </div>
                <button class="btn btn-primary mt-2 mt-md-0">
                    <i class="fas fa-plus me-2"></i>Add Policy
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-warning bg-opacity-10 rounded-3 text-warning">
                                <i class="fas fa-clock fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Pending Requests</p>
                                <h3 class="fw-bold mb-0">18</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-success bg-opacity-10 rounded-3 text-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Approved This Month</p>
                                <h3 class="fw-bold mb-0">124</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-danger bg-opacity-10 rounded-3 text-danger">
                                <i class="fas fa-times-circle fa-lg"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-1">Rejected This Month</p>
                                <h3 class="fw-bold mb-0">6</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Requests -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Leave Requests</h5>
                    
                    <!-- Request 1 -->
                    <div class="card border mb-3">
                        <div class="card-body p-4">
                            <div class="row align-items-start g-3">
                                <div class="col-md-8">
                                    <div class="d-flex gap-3 mb-3">
                                        <div class="bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-weight: 600;">J</div>
                                        <div>
                                            <h6 class="fw-bold mb-1">John Doe</h6>
                                            <span class="badge bg-primary bg-opacity-10 text-primary">Sick Leave</span>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Start Date</p>
                                            <p class="fw-semibold mb-0 small">2024-06-25</p>
                                        </div>
                                        <div class="col-sm-4">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">End Date</p>
                                            <p class="fw-semibold mb-0 small">2024-06-26</p>
                                        </div>
                                        <div class="col-sm-4">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Duration</p>
                                            <p class="fw-semibold mb-0 small">2 days</p>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Reason</p>
                                        <p class="text-secondary small mb-0">Medical appointment</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2">
                                        <span class="badge bg-warning-subtle text-warning align-self-end">Pending</span>
                                        <button class="btn btn-success btn-sm"><i class="fas fa-check me-2"></i>Approve</button>
                                        <button class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-2"></i>Reject</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Request 2 -->
                    <div class="card border bg-light">
                        <div class="card-body p-4">
                            <div class="row align-items-start g-3">
                                <div class="col-md-8">
                                    <div class="d-flex gap-3 mb-3">
                                        <div class="bg-info bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-weight: 600;">J</div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Jane Smith</h6>
                                            <span class="badge bg-info bg-opacity-10 text-info">Vacation</span>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Start Date</p>
                                            <p class="fw-semibold mb-0 small">2024-07-01</p>
                                        </div>
                                        <div class="col-sm-4">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">End Date</p>
                                            <p class="fw-semibold mb-0 small">2024-07-05</p>
                                        </div>
                                        <div class="col-sm-4">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Duration</p>
                                            <p class="fw-semibold mb-0 small">5 days</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <span class="badge bg-success-subtle text-success">Approved</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Policies -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Leave Policies</h5>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3">Leave Type</th>
                                    <th class="py-3">Days Per Year</th>
                                    <th class="py-3">Carry Forward</th>
                                    <th class="py-3 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-3 fw-medium">Sick Leave</td>
                                    <td class="py-3">12</td>
                                    <td class="py-3"><span class="badge bg-success-subtle text-success">Yes</span></td>
                                    <td class="py-3 text-end">
                                        <button class="btn btn-outline-secondary btn-sm">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-medium">Vacation</td>
                                    <td class="py-3">20</td>
                                    <td class="py-3"><span class="badge bg-success-subtle text-success">Yes</span></td>
                                    <td class="py-3 text-end">
                                        <button class="btn btn-outline-secondary btn-sm">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-medium">Personal Leave</td>
                                    <td class="py-3">5</td>
                                    <td class="py-3"><span class="badge bg-secondary-subtle text-secondary">No</span></td>
                                    <td class="py-3 text-end">
                                        <button class="btn btn-outline-secondary btn-sm">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-medium">Maternity Leave</td>
                                    <td class="py-3">90</td>
                                    <td class="py-3"><span class="badge bg-secondary-subtle text-secondary">No</span></td>
                                    <td class="py-3 text-end">
                                        <button class="btn btn-outline-secondary btn-sm">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-medium">Paternity Leave</td>
                                    <td class="py-3">15</td>
                                    <td class="py-3"><span class="badge bg-secondary-subtle text-secondary">No</span></td>
                                    <td class="py-3 text-end">
                                        <button class="btn btn-outline-secondary btn-sm">Edit</button>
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
