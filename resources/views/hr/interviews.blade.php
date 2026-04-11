<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Interview Management</title>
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
                    <h2 class="h4 fw-bold mb-1">Interview Management</h2>
                    <p class="text-secondary mb-0">Schedule and track candidate interviews</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="top-action-btn">
                        <i class="far fa-calendar"></i> Calendar
                    </button>
                    <button class="top-action-btn active">
                        <i class="fas fa-list"></i> List View
                    </button>
                    <button class="top-action-btn primary">
                        <i class="fas fa-plus"></i> Schedule Interview
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value total">5</div>
                        <div class="interview-stats-label">Total Interviews</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value upcoming">4</div>
                        <div class="interview-stats-label">Upcoming</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value today">2</div>
                        <div class="interview-stats-label">Today</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value completed">1</div>
                        <div class="interview-stats-label">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="mb-4">
                <div class="interview-tabs">
                    <button class="interview-tab-btn active">Upcoming Interviews</button>
                    <button class="interview-tab-btn">Completed Interviews</button>
                </div>
            </div>

            <!-- Interview Cards -->
            <div class="interviews-list">
                <!-- Interview 1: Sarah Johnson -->
                <div class="interview-card">
                    <div class="row align-items-start">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">SJ</div>
                                <div>
                                    <div class="candidate-name">Sarah Johnson</div>
                                    <div class="candidate-position">Senior Software Engineer</div>
                                    <div class="interview-info-row">
                                        <i class="far fa-calendar"></i>
                                        <span>2026-02-22</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-clock"></i>
                                <span>10:00 AM (60 mins)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="fas fa-building"></i>
                                <span>In-Person (Office)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-user"></i>
                                <span>John Doe, Mike Wilson</span>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="status-badges justify-content-lg-end">
                                <span class="status-badge technical">Technical</span>
                                <span class="status-badge scheduled">scheduled</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons justify-content-lg-end">
                                <button class="btn-small">
                                    <i class="far fa-envelope"></i> Send Reminder
                                </button>
                                <button class="btn-small">
                                    <i class="far fa-edit"></i> Edit
                                </button>
                                <button class="btn-small cancel">
                                    <i class="far fa-times-circle"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interview 2: Michael Chen -->
                <div class="interview-card">
                    <div class="row align-items-start">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">MC</div>
                                <div>
                                    <div class="candidate-name">Michael Chen</div>
                                    <div class="candidate-position">Product Manager</div>
                                    <div class="interview-info-row">
                                        <i class="far fa-calendar"></i>
                                        <span>2026-02-22</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-clock"></i>
                                <span>2:00 PM (45 mins)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="fas fa-building"></i>
                                <span>In-Person (Office)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-user"></i>
                                <span>Jane Smith</span>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="status-badges justify-content-lg-end">
                                <span class="status-badge hr-round">HR Round</span>
                                <span class="status-badge scheduled">scheduled</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons justify-content-lg-end">
                                <button class="btn-small">
                                    <i class="far fa-envelope"></i> Send Reminder
                                </button>
                                <button class="btn-small">
                                    <i class="far fa-edit"></i> Edit
                                </button>
                                <button class="btn-small cancel">
                                    <i class="far fa-times-circle"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interview 3: Emma Wilson -->
                <div class="interview-card">
                    <div class="row align-items-start">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #c4b5fd 100%);">EW</div>
                                <div>
                                    <div class="candidate-name">Emma Wilson</div>
                                    <div class="candidate-position">UX Designer</div>
                                    <div class="interview-info-row">
                                        <i class="far fa-calendar"></i>
                                        <span>2026-02-23</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-clock"></i>
                                <span>11:00 AM (90 mins)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="fas fa-building"></i>
                                <span>In-Person (Office)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-user"></i>
                                <span>Sarah Lee, Tom Brown</span>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="status-badges justify-content-lg-end">
                                <span class="status-badge design-challenge">Design Challenge</span>
                                <span class="status-badge scheduled">scheduled</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons justify-content-lg-end">
                                <button class="btn-small">
                                    <i class="far fa-envelope"></i> Send Reminder
                                </button>
                                <button class="btn-small">
                                    <i class="far fa-edit"></i> Edit
                                </button>
                                <button class="btn-small cancel">
                                    <i class="far fa-times-circle"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interview 4: David Anderson -->
                <div class="interview-card">
                    <div class="row align-items-start">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">DA</div>
                                <div>
                                    <div class="candidate-name">David Anderson</div>
                                    <div class="candidate-position">Data Analyst</div>
                                    <div class="interview-info-row">
                                        <i class="far fa-calendar"></i>
                                        <span>2026-02-24</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-clock"></i>
                                <span>9:00 AM (60 mins)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="fas fa-building"></i>
                                <span>In-Person (Office)</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="interview-meta">
                                <i class="far fa-user"></i>
                                <span>Robert Taylor</span>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                            <div class="status-badges justify-content-lg-end">
                                <span class="status-badge technical">Technical</span>
                                <span class="status-badge scheduled">scheduled</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <div class="action-buttons justify-content-lg-end">
                                <button class="btn-small">
                                    <i class="far fa-envelope"></i> Send Reminder
                                </button>
                                <button class="btn-small">
                                    <i class="far fa-edit"></i> Edit
                                </button>
                                <button class="btn-small cancel">
                                    <i class="far fa-times-circle"></i> Cancel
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
        document.querySelectorAll('.interview-tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.interview-tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
