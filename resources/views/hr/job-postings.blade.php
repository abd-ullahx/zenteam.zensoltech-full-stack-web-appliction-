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
