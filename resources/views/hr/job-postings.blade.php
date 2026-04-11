<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Job Postings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        /* Job Postings Styles */
        .job-stats-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .job-stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .job-stats-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .job-stats-value.total { color: #1a1a2e; }
        .job-stats-value.open { color: #3b82f6; }
        .job-stats-value.closed { color: #6b7280; }
        .job-stats-value.draft { color: #f59e0b; }

        .job-stats-label {
            font-size: 13px;
            color: #6b7280;
        }

        /* Tab Buttons */
        .job-tabs {
            background: #f3f4f6;
            border-radius: 10px;
            padding: 4px;
            display: inline-flex;
            gap: 4px;
        }

        .job-tab-btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            background: transparent;
            font-size: 14px;
            font-weight: 500;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .job-tab-btn.active {
            background: white;
            color: #1a1a2e;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .job-tab-btn:hover:not(.active) {
            color: #1a1a2e;
        }

        /* Job Card */
        .job-card {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .job-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .job-title {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .job-department {
            font-size: 13px;
            color: #6b7280;
        }

        .job-detail-label {
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .job-detail-value {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
        }

        /* Status Badges */
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .status-badge.open {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-badge.closed {
            background: #f3f4f6;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }

        .status-badge.draft {
            background: #fef3c7;
            color: #d97706;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            background: white;
            color: #374151;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-action:hover {
            background: #f9fafb;
        }

        .btn-action.primary {
            background: #3b82f6;
            color: white;
            border: none;
        }

        .btn-action.primary:hover {
            background: #2563eb;
        }

        .btn-action.publish {
            background: #1a1a2e;
            color: white;
            border: none;
        }

        .btn-action.publish:hover {
            background: #2d3748;
        }

        .btn-action.danger {
            color: #ef4444;
            border-color: #fecaca;
        }

        .btn-action.danger:hover {
            background: #fef2f2;
        }

        /* Top Action Button */
        .top-action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            background: #3b82f6;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .top-action-btn:hover {
            background: #2563eb;
        }

        /* Applicants Count */
        .applicants-count {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #6b7280;
        }

        .applicants-count i {
            color: #3b82f6;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .job-card .row > div {
                margin-bottom: 12px;
            }

            .action-buttons {
                justify-content: flex-start;
            }
        }

        @media (max-width: 768px) {
            .job-stats-value {
                font-size: 28px;
            }

            .job-card {
                padding: 16px;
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
                    <h2 class="h4 fw-bold mb-1">Job Postings</h2>
                    <p class="text-secondary mb-0">Manage open positions and recruitment</p>
                </div>
                <div>
                    <button class="top-action-btn">
                        <i class="fas fa-plus"></i> Create Job
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="job-stats-card">
                        <div class="job-stats-value total">5</div>
                        <div class="job-stats-label">Total Jobs</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="job-stats-card">
                        <div class="job-stats-value open">3</div>
                        <div class="job-stats-label">Open</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="job-stats-card">
                        <div class="job-stats-value closed">1</div>
                        <div class="job-stats-label">Closed</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="job-stats-card">
                        <div class="job-stats-value draft">1</div>
                        <div class="job-stats-label">Drafts</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="mb-4">
                <div class="job-tabs">
                    <button class="job-tab-btn active">All Jobs</button>
                    <button class="job-tab-btn">Open</button>
                    <button class="job-tab-btn">Closed</button>
                    <button class="job-tab-btn">Drafts</button>
                </div>
            </div>

            <!-- Job Cards -->
            <div class="jobs-list">
                <!-- Job 1: Senior Software Engineer - Open -->
                <div class="job-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="job-title">Senior Software Engineer</div>
                            <div class="job-department">Engineering Department</div>
                            <span class="status-badge open">open</span>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Location</div>
                            <div class="job-detail-value">New York, NY</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Salary Range</div>
                            <div class="job-detail-value">$120k - $160k</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Posted</div>
                            <div class="job-detail-value">Feb 15, 2026</div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="applicants-count">
                                <i class="fas fa-users"></i>
                                <span>12</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action primary">
                                    <i class="fas fa-pen"></i> Edit
                                </button>
                                <button class="btn-action danger">
                                    <i class="fas fa-times"></i> Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job 2: Product Manager - Open -->
                <div class="job-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="job-title">Product Manager</div>
                            <div class="job-department">Product Department</div>
                            <span class="status-badge open">open</span>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Location</div>
                            <div class="job-detail-value">San Francisco, CA</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Salary Range</div>
                            <div class="job-detail-value">$130k - $170k</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Posted</div>
                            <div class="job-detail-value">Feb 18, 2026</div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="applicants-count">
                                <i class="fas fa-users"></i>
                                <span>8</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action primary">
                                    <i class="fas fa-pen"></i> Edit
                                </button>
                                <button class="btn-action danger">
                                    <i class="fas fa-times"></i> Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job 3: UX Designer - Open -->
                <div class="job-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="job-title">UX Designer</div>
                            <div class="job-department">Design Department</div>
                            <span class="status-badge open">open</span>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Location</div>
                            <div class="job-detail-value">Remote</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Salary Range</div>
                            <div class="job-detail-value">$90k - $130k</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Posted</div>
                            <div class="job-detail-value">Feb 20, 2026</div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="applicants-count">
                                <i class="fas fa-users"></i>
                                <span>15</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action primary">
                                    <i class="fas fa-pen"></i> Edit
                                </button>
                                <button class="btn-action danger">
                                    <i class="fas fa-times"></i> Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job 4: DevOps Engineer - Closed -->
                <div class="job-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="job-title">DevOps Engineer</div>
                            <div class="job-department">Engineering Department</div>
                            <span class="status-badge closed">closed</span>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Location</div>
                            <div class="job-detail-value">Austin, TX</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Salary Range</div>
                            <div class="job-detail-value">$110k - $150k</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Posted</div>
                            <div class="job-detail-value">Jan 10, 2026</div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="applicants-count">
                                <i class="fas fa-users"></i>
                                <span>24</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action primary">
                                    <i class="fas fa-redo"></i> Reopen
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job 5: Marketing Specialist - Draft -->
                <div class="job-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="job-title">Marketing Specialist</div>
                            <div class="job-department">Marketing Department</div>
                            <span class="status-badge draft">draft</span>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Location</div>
                            <div class="job-detail-value">Chicago, IL</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Salary Range</div>
                            <div class="job-detail-value">$70k - $95k</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="job-detail-label">Created</div>
                            <div class="job-detail-value">Feb 22, 2026</div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="applicants-count">
                                <i class="fas fa-users"></i>
                                <span>0</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action primary">
                                    <i class="fas fa-pen"></i> Edit
                                </button>
                                <button class="btn-action publish">
                                    <i class="fas fa-paper-plane"></i> Publish
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.job-tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.job-tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
