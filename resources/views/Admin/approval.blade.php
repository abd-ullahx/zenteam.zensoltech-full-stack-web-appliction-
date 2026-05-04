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
    <title>Zen Teams | Approvals</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Approvals</h1>
                    <p class="text-secondary small mb-0">Review and approve pending requests</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fas fa-clock fa-lg"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-muted small mb-1">Pending Approvals</p>
                                    <h3 class="fw-bold mb-0">24</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fas fa-check-circle fa-lg"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-muted small mb-1">Approved This Month</p>
                                    <h3 class="fw-bold mb-0">156</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fas fa-times-circle fa-lg"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-muted small mb-1">Rejected This Month</p>
                                    <h3 class="fw-bold mb-0">8</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Requests Section -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0">Pending Requests</h5>
                </div>
                <div class="card-body p-4">
                    <!-- Leave Request -->
                    <div class="card border mb-3">
                        <div class="card-body p-4">
                            <div class="row align-items-start g-3">
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">Leave Request</span>
                                        <span class="badge bg-warning bg-opacity-10 text-warning"><i class="fas fa-clock me-1"></i>Pending</span>
                                    </div>
                                    <h5 class="fw-bold mb-2">John Doe</h5>
                                    <p class="text-secondary mb-3">Sick leave for 2 days</p>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Date</p>
                                            <p class="fw-semibold mb-0 small">2024-06-20 to 2024-06-21</p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Submitted On</p>
                                            <p class="fw-semibold mb-0 small">2024-06-18</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2">
                                        <button onclick="approveLeave(1)" class="btn btn-success btn-sm">
                                            <i class="fas fa-check me-2"></i>Approve
                                        </button>
                                        <button onclick="rejectLeave(1)" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-times me-2"></i>Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Correction -->
                    <div class="card border mb-3">
                        <div class="card-body p-4">
                            <div class="row align-items-start g-3">
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-info bg-opacity-10 text-info">Attendance Override</span>
                                        <span class="badge bg-warning bg-opacity-10 text-warning"><i class="fas fa-clock me-1"></i>Pending</span>
                                    </div>
                                    <h5 class="fw-bold mb-2">Jane Smith</h5>
                                    <p class="text-secondary mb-3">Late entry due to emergency</p>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Date</p>
                                            <p class="fw-semibold mb-0 small">2024-06-19</p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Submitted On</p>
                                            <p class="fw-semibold mb-0 small">2024-06-19</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2">
                                        <button onclick="approveAttendanceCorrection(1)" class="btn btn-success btn-sm">
                                            <i class="fas fa-check me-2"></i>Approve
                                        </button>
                                        <button onclick="rejectAttendanceCorrection(1)" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-times me-2"></i>Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Role Change -->
                    <div class="card border mb-3">
                        <div class="card-body p-4">
                            <div class="row align-items-start g-3">
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">Role Change</span>
                                        <span class="badge bg-warning bg-opacity-10 text-warning"><i class="fas fa-clock me-1"></i>Pending</span>
                                    </div>
                                    <h5 class="fw-bold mb-2">Mike Johnson</h5>
                                    <p class="text-secondary mb-3">Promotion to Senior Developer</p>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Date</p>
                                            <p class="fw-semibold mb-0 small">2024-07-01</p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Submitted On</p>
                                            <p class="fw-semibold mb-0 small">2024-06-15</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column gap-2">
                                        <button onclick="approveCandidate(1)" class="btn btn-success btn-sm">
                                            <i class="fas fa-check me-2"></i>Approve
                                        </button>
                                        <button onclick="rejectCandidate(1)" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-times me-2"></i>Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Leave Request Actions
    function approveLeave(leaveId) {
        if (confirm('Are you sure you want to approve this leave request?')) {
            alert('Approved leave request #' + leaveId);
        }
    }

    function rejectLeave(leaveId) {
        const reason = prompt('Please provide a reason for rejection:');
        if (reason) {
            alert('Rejected leave request #' + leaveId + ' for: ' + reason);
        }
    }

    // Attendance Correction Actions
    function approveAttendanceCorrection(correctionId) {
        if (confirm('Are you sure you want to approve this attendance correction?')) {
            alert('Approved attendance correction #' + correctionId);
        }
    }

    function rejectAttendanceCorrection(correctionId) {
        const reason = prompt('Please provide a reason for rejection:');
        if (reason) {
            alert('Rejected attendance correction #' + correctionId + ' for: ' + reason);
        }
    }

    // Candidate Application Actions
    function approveCandidate(applicationId) {
        if (confirm('Are you sure you want to approve this candidate application?')) {
            alert('Approved candidate #' + applicationId);
        }
    }

    function rejectCandidate(applicationId) {
        const reason = prompt('Please provide a reason for rejection:');
        if (reason) {
            alert('Rejected candidate #' + applicationId + ' for: ' + reason);
        }
    }
    </script>
</body>
</html>
