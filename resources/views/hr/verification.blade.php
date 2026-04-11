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
    <style>
        /* Document Verification Styles */
        .verification-stats-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .verification-stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .verification-stats-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .verification-stats-value.total { color: #1a1a2e; }
        .verification-stats-value.in-progress { color: #f59e0b; }
        .verification-stats-value.completed { color: #10b981; }

        .verification-stats-label {
            font-size: 13px;
            color: #6b7280;
        }

        /* Verification Card */
        .verification-card {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .verification-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .candidate-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .candidate-name {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 2px;
        }

        .candidate-id {
            font-size: 11px;
            color: #9ca3af;
            font-weight: 500;
        }

        .candidate-position {
            font-size: 12px;
            color: #6b7280;
        }

        /* Status Badges */
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.in-progress {
            background: #fef3c7;
            color: #d97706;
        }

        .status-badge.completed {
            background: #d1fae5;
            color: #059669;
        }

        .status-badge.new {
            background: #dbeafe;
            color: #2563eb;
        }

        /* Document Status */
        .document-status-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .document-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .document-item:last-child {
            border-bottom: none;
        }

        .document-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .document-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 14px;
        }

        .document-name {
            font-size: 13px;
            color: #374151;
            font-weight: 500;
        }

        .document-verification {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .verified-badge {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            color: #10b981;
            font-weight: 500;
        }

        .verified-badge i {
            font-size: 12px;
        }

        .pending-badge {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            color: #f97316;
            font-weight: 500;
        }

        .pending-badge i {
            font-size: 12px;
        }

        .btn-review {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            background: white;
            color: #374151;
        }

        .btn-review:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        /* Header Info Row */
        .candidate-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .candidate-meta {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .verification-stats-value {
                font-size: 28px;
            }

            .verification-card {
                padding: 16px;
            }

            .candidate-header {
                flex-wrap: wrap;
            }
        }
    </style>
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
