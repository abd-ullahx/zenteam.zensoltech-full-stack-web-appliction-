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
                    <button class="top-action-btn primary" data-bs-toggle="modal" data-bs-target="#scheduleInterviewModal">
                        <i class="fas fa-plus"></i> Schedule Interview
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value total">{{ $stats['total'] }}</div>
                        <div class="interview-stats-label">Total Interviews</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value upcoming">{{ $stats['upcoming'] }}</div>
                        <div class="interview-stats-label">Upcoming</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value today">{{ $stats['today'] }}</div>
                        <div class="interview-stats-label">Today</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="interview-stats-card">
                        <div class="interview-stats-value completed">{{ $stats['completed'] }}</div>
                        <div class="interview-stats-label">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Pending Action Alert -->
            @if($stats['pending_action'] > 0)
            <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2 fs-5"></i>
                    <div>
                        <strong>Action Required!</strong> You have <strong>{{ $stats['pending_action'] }} interview(s)</strong> that need outcome marking. 
                        Please update the interview results below.
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Tabs -->
            <div class="mb-4">
                <div class="interview-tabs">
                    <button class="interview-tab-btn active" onclick="showTab('upcoming')">Upcoming Interviews</button>
                    @if($stats['pending_action'] > 0)
                    <button class="interview-tab-btn pending-action" onclick="showTab('pending')">
                        Pending Action 
                        <span class="badge bg-danger ms-1">{{ $stats['pending_action'] }}</span>
                    </button>
                    @endif
                    <button class="interview-tab-btn" onclick="showTab('completed')">Completed Interviews</button>
                </div>
            </div>

            <!-- Pending Action Interviews (Past scheduled that need marking) -->
            @if($stats['pending_action'] > 0)
            <div class="interviews-list" id="pendingInterviews" style="display: none;">
                <div class="mb-3">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        These interviews have passed their scheduled time. Please mark the outcome (Pass/Fail/No Show) to complete the process.
                    </div>
                </div>
                @forelse($pastPendingInterviews as $interview)
                    @php
                        $application = $interview->application;
                        $candidate = $application?->candidate;
                        $position = $application?->jobPosition;
                        $name = $candidate?->name ?? 'Unknown';
                        $initials = strtoupper(substr($name, 0, 1) . substr(strrchr($name, ' ') ?: ' ', 1, 1));
                        $daysPast = $interview->scheduled_at->diffInDays(now());
                    @endphp
                    <div class="interview-card pending-action-card">
                        <div class="interview-card-header bg-warning bg-opacity-10 p-2 mb-2 rounded">
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>
                                {{ $daysPast }} day(s) past due
                            </span>
                            <span class="badge bg-danger ms-2">Action Required</span>
                        </div>
                        <div class="row align-items-start">
                            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="candidate-avatar" style="background: linear-gradient(135deg, #f59e0b 0%, #f59e0b80 100%);">{{ $initials }}</div>
                                    <div>
                                        <div class="candidate-name">{{ $name }}</div>
                                        <div class="candidate-position">{{ $position?->title ?? 'N/A' }}</div>
                                        <div class="interview-info-row text-danger">
                                            <i class="far fa-calendar"></i>
                                            <span>{{ $interview->scheduled_at?->format('Y-m-d') ?? 'N/A' }}</span>
                                            <small class="text-muted">(was due)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="far fa-clock"></i>
                                    <span>{{ $interview->scheduled_at->format('h:i A') }} ({{ $interview->duration }} mins)</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="fas {{ $interview->interview_type === 'phone' ? 'fa-phone' : ($interview->interview_type === 'video' ? 'fa-video' : 'fa-building') }}"></i>
                                    <span>{{ ucfirst($interview->interview_type) }}</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="far fa-user"></i>
                                    <span>{{ $interview->interviewer_name }}</span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-12">
                                <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                                    <button class="btn btn-sm btn-success" onclick="completeInterview({{ $interview->id }}, 'pass')">
                                        <i class="fas fa-check me-1"></i> Pass
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="completeInterview({{ $interview->id }}, 'fail')">
                                        <i class="fas fa-times me-1"></i> Fail
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="completeInterview({{ $interview->id }}, 'no_show')">
                                        <i class="fas fa-user-slash me-1"></i> No Show
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted">All caught up! No pending interviews.</p>
                    </div>
                @endforelse
            </div>
            @endif

            <!-- Interview Cards -->
            <div class="interviews-list" id="upcomingInterviews">
                @forelse($upcomingInterviews as $interview)
                    @php
                        $application = $interview->application;
                        $candidate = $application?->candidate;
                        $position = $application?->jobPosition;
                        $name = $candidate?->name ?? 'Unknown';
                        $initials = strtoupper(substr($name, 0, 1) . substr(strrchr($name, ' ') ?: ' ', 1, 1));
                        $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'];
                        $color = $colors[$loop->index % count($colors)];
                    @endphp
                    <div class="interview-card">
                        <div class="row align-items-start">
                            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="candidate-avatar" style="background: linear-gradient(135deg, {{ $color }} 0%, {{ $color }}80 100%);">{{ $initials }}</div>
                                    <div>
                                        <div class="candidate-name">{{ $name }}</div>
                                        <div class="candidate-position">{{ $position?->title ?? 'N/A' }}</div>
                                        <div class="interview-info-row">
                                            <i class="far fa-calendar"></i>
                                            <span>{{ $interview->scheduled_at?->format('Y-m-d') ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="far fa-clock"></i>
                                    <span>{{ $interview->scheduled_at->format('h:i A') }} ({{ $interview->duration }} mins)</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="fas {{ $interview->interview_type === 'phone' ? 'fa-phone' : ($interview->interview_type === 'video' ? 'fa-video' : 'fa-building') }}"></i>
                                    <span>{{ ucfirst($interview->interview_type) }}</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="far fa-user"></i>
                                    <span>{{ $interview->interviewer_name }}</span>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                                <div class="status-badges justify-content-lg-end">
                                    <span class="status-badge scheduled">{{ $interview->status }}</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-12">
                                <div class="action-buttons justify-content-lg-end" style="gap: 6px;">
                                    <!-- Mark as Complete -->
                                    <button class="btn-small" style="background: #3b82f6; color: white; border: none;" data-bs-toggle="modal" data-bs-target="#completeModal{{ $interview->id }}">
                                        <i class="fas fa-check-circle"></i> Mark as Complete
                                    </button>
                                    <!-- Reschedule -->
                                    <button class="btn-small" style="background: #f59e0b; color: white; border: none;" data-bs-toggle="modal" data-bs-target="#rescheduleModal{{ $interview->id }}">
                                        <i class="far fa-calendar-alt"></i> Reschedule
                                    </button>
                                    <!-- Cancel -->
                                    <button class="btn-small cancel" style="background: #ef4444; color: white; border: none;" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $interview->id }}">
                                        <i class="far fa-times-circle"></i> Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mark as Complete Confirmation Modal -->
                    <div class="modal fade" id="completeModal{{ $interview->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                            <div class="modal-content" style="border: none; border-radius: 16px;">
                                <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                                    <h5 class="modal-title fw-bold">Mark as Complete?</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body" style="padding: 20px 24px;">
                                    <p class="text-muted mb-0">Are you sure you want to mark this interview as completed? This will move the interview to the <strong>Completed Interviews</strong> tab.</p>
                                </div>
                                <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 10px;">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cancel</button>
                                    <form action="{{ route('hr.interviews.complete', $interview->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn" style="background: #3b82f6; color: white; border-radius: 8px; padding: 10px 20px;">Yes, Mark Complete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel Confirmation Modal -->
                    <div class="modal fade" id="cancelModal{{ $interview->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                            <div class="modal-content" style="border: none; border-radius: 16px;">
                                <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                                    <h5 class="modal-title fw-bold">Cancel Interview?</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body" style="padding: 20px 24px;">
                                    <p class="text-muted mb-0">Are you sure you want to cancel this interview? The candidate will be reverted back to <strong>shortlisted</strong> status.</p>
                                </div>
                                <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 10px;">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cancel</button>
                                    <form action="{{ route('hr.interviews.cancel', $interview->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn" style="background: #ef4444; color: white; border-radius: 8px; padding: 10px 20px;">Yes, Cancel Interview</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reschedule Interview Modal -->
                    <div class="modal fade" id="rescheduleModal{{ $interview->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                            <div class="modal-content" style="border: none; border-radius: 16px;">
                                <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                                    <h5 class="modal-title fw-bold">Reschedule Interview</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('hr.interviews.reschedule', $interview->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body" style="padding: 20px 24px;">
                                        <p class="text-muted mb-3">Current: {{ $interview->scheduled_at->format('Y-m-d h:i A') }}</p>
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <label class="form-label fw-semibold">New Date <span class="text-danger">*</span></label>
                                                <input type="date" name="scheduled_at" class="form-control" required min="{{ date('Y-m-d') }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label fw-semibold">New Time <span class="text-danger">*</span></label>
                                                <input type="time" name="interview_time" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 10px;">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cancel</button>
                                        <button type="submit" class="btn" style="background: #f59e0b; color: white; border-radius: 8px; padding: 10px 20px;">Update Schedule</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="interview-card text-center py-5">
                        <i class="fas fa-calendar-check text-muted fa-3x mb-3"></i>
                        <h5 class="text-muted">No upcoming interviews</h5>
                        <p class="text-secondary">Schedule an interview with a shortlisted candidate.</p>
                    </div>
                @endforelse
            </div>

            <!-- Completed Interviews (Hidden by default) -->
            <div class="interviews-list d-none" id="completedInterviews">
                @forelse($completedInterviews as $interview)
                    @php
                        $application = $interview->application;
                        $candidate = $application?->candidate;
                        $position = $application?->jobPosition;
                        $name = $candidate?->name ?? 'Unknown';
                        $initials = strtoupper(substr($name, 0, 1) . substr(strrchr($name, ' ') ?: ' ', 1, 1));
                        $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'];
                        $color = $colors[$loop->index % count($colors)];
                    @endphp
                    <div class="interview-card">
                        <div class="row align-items-start">
                            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="candidate-avatar" style="background: linear-gradient(135deg, {{ $color }} 0%, {{ $color }}80 100%);">{{ $initials }}</div>
                                    <div>
                                        <div class="candidate-name">{{ $name }}</div>
                                        <div class="candidate-position">{{ $position?->title ?? 'N/A' }}</div>
                                        <div class="interview-info-row">
                                            <i class="far fa-calendar"></i>
                                            <span>{{ $interview->scheduled_at?->format('Y-m-d') ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="far fa-clock"></i>
                                    <span>{{ $interview->scheduled_at->format('h:i A') }} ({{ $interview->duration }} mins)</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="fas {{ $interview->interview_type === 'phone' ? 'fa-phone' : ($interview->interview_type === 'video' ? 'fa-video' : 'fa-building') }}"></i>
                                    <span>{{ ucfirst($interview->interview_type) }}</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                                <div class="interview-meta">
                                    <i class="far fa-user"></i>
                                    <span>{{ $interview->interviewer_name }}</span>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-6 mb-3 mb-lg-0">
                                <div class="status-badges justify-content-lg-end">
                                    @if($interview->outcome === 'pending')
                                        <span class="status-badge bg-warning">Pending</span>
                                    @elseif($interview->outcome === 'pass')
                                        <span class="status-badge bg-success">Pass</span>
                                    @else
                                        <span class="status-badge bg-danger">Fail</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-12">
                                <div class="action-buttons justify-content-lg-end">
                                    <span class="text-muted small">{{ $interview->feedback ?? 'No feedback' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="interview-card text-center py-5">
                        <i class="fas fa-check-circle text-muted fa-3x mb-3"></i>
                        <h5 class="text-muted">No completed interviews</h5>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Schedule Interview Modal -->
    <div class="modal fade" id="scheduleInterviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
            <div class="modal-content" style="border: none; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
                <form action="{{ route('hr.interviews.schedule') }}" method="POST">
                    @csrf
                    <!-- Modal Header -->
                    <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                        <div>
                            <h5 class="modal-title fw-bold mb-1" style="font-size: 18px; color: #1a1a2e;">Schedule New Interview</h5>
                            <p class="text-muted mb-0" style="font-size: 13px;">Set up an interview with a shortlisted candidate</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="modal-body" style="padding: 24px;">
                        <!-- Candidate Dropdown (Shortlisted Only) -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Candidate <span class="text-danger">*</span></label>
                            <select name="job_application_id" class="form-select" required style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option value="" selected disabled>Select shortlisted candidate</option>
                                @forelse($shortlistedCandidates as $candidate)
                                    <option value="{{ $candidate->id }}">{{ $candidate->candidate->name }} - {{ $candidate->jobPosition->title }}</option>
                                @empty
                                    <option value="" disabled>No shortlisted candidates available</option>
                                @endforelse
                            </select>
                        </div>
                        
                        <!-- Date & Time -->
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Date <span class="text-danger">*</span></label>
                                <input type="date" name="scheduled_at" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Time <span class="text-danger">*</span></label>
                                <input type="time" name="interview_time" class="form-control" required style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                            </div>
                        </div>
                        
                        <!-- Duration & Interview Type -->
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Duration <span class="text-danger">*</span></label>
                                <select name="duration" class="form-select" required style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                    <option value="30">30 minutes</option>
                                    <option value="45">45 minutes</option>
                                    <option value="60" selected>60 minutes</option>
                                    <option value="90">90 minutes</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interview Type <span class="text-danger">*</span></label>
                                <select name="interview_type" class="form-select" required style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                    <option value="phone">Phone</option>
                                    <option value="video" selected>Video</option>
                                    <option value="onsite">On-site</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Interviewer Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Interviewer Name <span class="text-danger">*</span></label>
                            <input type="text" name="interviewer_name" class="form-control" required placeholder="e.g., John Smith - Technical Lead" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                        
                        <!-- Location / Meeting Link -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Location / Meeting Link <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control" required placeholder="https://zoom.us/j/xxx or Conference Room A" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                        
                        <!-- Notes -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions or notes..." style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px; resize: none;"></textarea>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 12px;">
                        <button type="button" class="btn" data-bs-dismiss="modal" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e5e7eb; background: white; color: #374151; font-size: 14px; font-weight: 500;">Cancel</button>
                        <button type="submit" class="btn" style="padding: 10px 24px; border-radius: 8px; border: none; background: #1a1a2e; color: white; font-size: 14px; font-weight: 500; flex: 1;">Schedule Interview</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Tab switching functionality
        function showTab(tabName) {
            // Remove active class from all buttons
            document.querySelectorAll('.interview-tab-btn').forEach(b => b.classList.remove('active'));
            
            // Hide all interview lists
            const upcomingDiv = document.getElementById('upcomingInterviews');
            const completedDiv = document.getElementById('completedInterviews');
            const pendingDiv = document.getElementById('pendingInterviews');
            
            if (upcomingDiv) upcomingDiv.style.display = 'none';
            if (completedDiv) completedDiv.style.display = 'none';
            if (pendingDiv) pendingDiv.style.display = 'none';
            
            // Show selected tab
            if (tabName === 'upcoming') {
                if (upcomingDiv) upcomingDiv.style.display = 'block';
                document.querySelector('button[onclick="showTab(\'upcoming\')"]').classList.add('active');
            } else if (tabName === 'completed') {
                if (completedDiv) completedDiv.style.display = 'block';
                document.querySelector('button[onclick="showTab(\'completed\')"]').classList.add('active');
            } else if (tabName === 'pending') {
                if (pendingDiv) pendingDiv.style.display = 'block';
                document.querySelector('button[onclick="showTab(\'pending\')"]').classList.add('active');
            }
        }
        
        // Complete interview function
        async function completeInterview(interviewId, outcome) {
            if (!confirm('Are you sure you want to mark this interview as ' + outcome + '?')) {
                return;
            }
            
            try {
                const response = await fetch(`/hr/interviews/${interviewId}/complete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ outcome: outcome })
                });
                
                if (response.ok) {
                    // Reload page to refresh the lists
                    window.location.reload();
                } else {
                    alert('Failed to update interview. Please try again.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            }
        }
        
        // Legacy tab switching for old buttons
        document.querySelectorAll('.interview-tab-btn').forEach((btn) => {
            if (!btn.getAttribute('onclick')) {
                btn.addEventListener('click', function() {
                    const text = this.textContent.toLowerCase();
                    if (text.includes('upcoming')) {
                        showTab('upcoming');
                    } else if (text.includes('completed')) {
                        showTab('completed');
                    }
                });
            }
        });
    </script>
</body>
</html>
