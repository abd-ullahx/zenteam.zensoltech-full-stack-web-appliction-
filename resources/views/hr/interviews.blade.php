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
                    <button class="top-action-btn primary" data-bs-toggle="modal" data-bs-target="#scheduleInterviewModal">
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

    <!-- Schedule Interview Modal -->
    <div class="modal fade" id="scheduleInterviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
            <div class="modal-content" style="border: none; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
                <!-- Modal Header -->
                <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                    <div>
                        <h5 class="modal-title fw-bold mb-1" style="font-size: 18px; color: #1a1a2e;">Schedule New Interview</h5>
                        <p class="text-muted mb-0" style="font-size: 13px;">Set up an interview with a candidate</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <!-- Modal Body -->
                <div class="modal-body" style="padding: 24px;">
                    <form id="scheduleInterviewForm">
                        <!-- Candidate -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Candidate</label>
                            <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option selected disabled>Select candidate</option>
                                <option>Sarah Johnson - Senior Software Engineer</option>
                                <option>Michael Chen - Product Manager</option>
                                <option>Emma Wilson - UX Designer</option>
                                <option>David Brown - DevOps Engineer</option>
                                <option>Lisa Anderson - Data Scientist</option>
                            </select>
                        </div>
                        
                        <!-- Date & Time -->
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Date</label>
                                <input type="date" class="form-control" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Time</label>
                                <input type="time" class="form-control" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                            </div>
                        </div>
                        
                        <!-- Duration & Type -->
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Duration</label>
                                <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                    <option selected disabled>Select duration</option>
                                    <option>30 minutes</option>
                                    <option>45 minutes</option>
                                    <option>60 minutes</option>
                                    <option>90 minutes</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Type</label>
                                <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                    <option selected disabled>Select type</option>
                                    <option>Technical</option>
                                    <option>HR Round</option>
                                    <option>Design Challenge</option>
                                    <option>Cultural Fit</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Mode -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Mode</label>
                            <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option selected disabled>Select mode</option>
                                <option>Video Call</option>
                                <option>In-Person (Office)</option>
                                <option>Phone Call</option>
                            </select>
                        </div>
                        
                        <!-- Location / Meeting Link -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Location / Meeting Link</label>
                            <input type="text" class="form-control" placeholder="https://meet.example.com/xyz or Conference Room A" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                        
                        <!-- Interview Panel -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Panel</label>
                            <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option selected disabled>Select panel members</option>
                                <option>John Doe, Mike Wilson</option>
                                <option>Jane Smith</option>
                                <option>Sarah Lee, Tom Brown</option>
                                <option>Robert Taylor</option>
                            </select>
                        </div>
                        
                        <!-- Notes -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Notes</label>
                            <textarea class="form-control" rows="2" placeholder="Add any special instructions or notes..." style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px; resize: none;"></textarea>
                        </div>
                    </form>
                </div>
                
                <!-- Modal Footer -->
                <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 12px;">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e5e7eb; background: white; color: #374151; font-size: 14px; font-weight: 500;">Cancel</button>
                    <button type="button" class="btn" style="padding: 10px 24px; border-radius: 8px; border: none; background: #1a1a2e; color: white; font-size: 14px; font-weight: 500; flex: 1;">Schedule Interview</button>
                </div>
            </div>
        </div>
    </div>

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
