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
    <title>Zen Teams | Workflow Management</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Workflow Management</h1>
                    <p class="text-secondary small mb-0">Configure approval workflows and stages</p>
                </div>
                <button class="btn btn-primary mt-2 mt-md-0">
                    <i class="fas fa-plus me-2"></i>Create Workflow
                </button>
            </div>

            <!-- Workflows -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <!-- Candidate Onboarding -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex gap-3">
                            <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Candidate Onboarding</h5>
                                <p class="text-muted small mb-0">12 active processes</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-link text-primary p-0"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-link text-secondary p-0"><i class="fas fa-cog"></i></button>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="badge bg-primary bg-opacity-10 text-primary py-2 px-3">Application</div>
                        <div class="flex-grow-1" style="height: 2px; background: #e9ecef;"></div>
                        <div class="badge bg-primary bg-opacity-10 text-primary py-2 px-3">Review</div>
                        <div class="flex-grow-1" style="height: 2px; background: #e9ecef;"></div>
                        <div class="badge bg-primary bg-opacity-10 text-primary py-2 px-3">Interview</div>
                        <div class="flex-grow-1" style="height: 2px; background: #e9ecef;"></div>
                        <div class="badge bg-primary bg-opacity-10 text-primary py-2 px-3">Offer</div>
                    </div>
                    <hr class="my-4">
                    <!-- Leave Approval -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex gap-3">
                            <div class="p-2 bg-success bg-opacity-10 rounded-3 text-success">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Leave Approval</h5>
                                <p class="text-muted small mb-0">18 active processes</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-link text-primary p-0"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-link text-secondary p-0"><i class="fas fa-cog"></i></button>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="badge bg-success bg-opacity-10 text-success py-2 px-3">Request</div>
                        <div class="flex-grow-1" style="height: 2px; background: #e9ecef;"></div>
                        <div class="badge bg-success bg-opacity-10 text-success py-2 px-3">Manager Review</div>
                        <div class="flex-grow-1" style="height: 2px; background: #e9ecef;"></div>
                        <div class="badge bg-success bg-opacity-10 text-success py-2 px-3">HR Approval</div>
                        <div class="flex-grow-1" style="height: 2px; background: #e9ecef;"></div>
                        <div class="badge bg-success bg-opacity-10 text-success py-2 px-3">Approved</div>
                    </div>
                </div>
            </div>

            <!-- Workflow Rules -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Workflow Rules</h5>
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">Auto-approve leaves less than 2 days</h6>
                            <p class="text-secondary small mb-0">Automatically approve leave requests for 1-2 days without manager review</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3">
                        <div>
                            <h6 class="fw-bold mb-1">Require HR approval for role changes</h6>
                            <p class="text-secondary small mb-0">All role changes must be approved by HR department</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
