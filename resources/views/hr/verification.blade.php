<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Document Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Document Verification</h2>
                    <p class="text-secondary mb-0">Verify candidate and employee documents</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="verification-stats-card">
                        <div class="verification-stats-value total">2</div>
                        <div class="verification-stats-label">Total Cases</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="verification-stats-card">
                        <div class="verification-stats-value in-progress">1</div>
                        <div class="verification-stats-label">In Progress</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="verification-stats-card">
                        <div class="verification-stats-value completed">1</div>
                        <div class="verification-stats-label">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Verification Cards -->
            <div class="verification-list">
                <!-- Verification 1: Jennifer Lee - In Progress -->
                <div class="verification-card">
                    <div class="candidate-header">
                        <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">JL</div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="candidate-name">Jennifer Lee</span>
                                <span class="candidate-id">NEW001</span>
                                <span class="status-badge in-progress">in-progress</span>
                            </div>
                            <div class="candidate-position">Marketing Specialist</div>
                        </div>
                    </div>

                    <div class="document-status-label">Document Status:</div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <span class="document-name">Degree Certificate</span>
                        </div>
                        <div class="document-verification">
                            <span class="verified-badge">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <span class="document-name">ID Proof</span>
                        </div>
                        <div class="document-verification">
                            <span class="verified-badge">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <span class="document-name">Previous Employment</span>
                        </div>
                        <div class="document-verification">
                            <span class="pending-badge">
                                <i class="far fa-clock"></i> Pending
                            </span>
                            <button class="btn-review">Review</button>
                        </div>
                    </div>
                </div>

                <!-- Verification 2: Michael Chen - Completed -->
                <div class="verification-card">
                    <div class="candidate-header">
                        <div class="candidate-avatar" style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">MC</div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="candidate-name">Michael Chen</span>
                                <span class="candidate-id">NEW002</span>
                                <span class="status-badge completed">completed</span>
                            </div>
                            <div class="candidate-position">Product Manager</div>
                        </div>
                    </div>

                    <div class="document-status-label">Document Status:</div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <span class="document-name">Degree Certificate</span>
                        </div>
                        <div class="document-verification">
                            <span class="verified-badge">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <span class="document-name">ID Proof</span>
                        </div>
                        <div class="document-verification">
                            <span class="verified-badge">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <span class="document-name">Previous Employment</span>
                        </div>
                        <div class="document-verification">
                            <span class="verified-badge">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>

                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <span class="document-name">Background Check</span>
                        </div>
                        <div class="document-verification">
                            <span class="verified-badge">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
