<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Application Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('hr.header')

    @php
        $candidate = $application->candidate;
        $job = $application->jobPosition;
        $nameParts = explode(' ', $candidate->name ?? '');
        $firstInitial = substr($nameParts[0] ?? 'A', 0, 1);
        $lastInitial = count($nameParts) > 1 ? substr($nameParts[count($nameParts) - 1], 0, 1) : '';
        $initials = strtoupper($firstInitial . $lastInitial);
        $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1', '#ec4899', '#14b8a6'];
        $color = $colors[$application->id % count($colors)];
    @endphp

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="page-header mb-0">
                    <h2 class="page-title">Application Details</h2>
                    <p class="page-subtitle">View candidate information and application status</p>
                </div>
                <a href="{{ route('hr.applications') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Applications
                </a>
            </div>

            <div class="row g-4">
                <!-- Candidate Profile Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="candidate-avatar-large mb-3" style="background: {{ $color }}; width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; font-weight: 600; margin: 0 auto;">
                                {{ $initials }}
                            </div>
                            <h4 class="mb-1">{{ $candidate->name }}</h4>
                            <p class="text-muted mb-3">{{ $job->title ?? 'N/A' }}</p>
                            
                            <div class="d-flex justify-content-center gap-2 mb-3">
                                <span class="badge bg-{{ $application->status === 'shortlisted' ? 'success' : ($application->status === 'rejected' ? 'danger' : ($application->status === 'interview_scheduled' ? 'warning' : 'primary')) }}">
                                    {{ str_replace('_', ' ', ucfirst($application->status)) }}
                                </span>
                            </div>

                            <div class="text-start">
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted">
                                    <i class="fas fa-envelope text-primary"></i>
                                    <span>{{ $candidate->email }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted">
                                    <i class="fas fa-phone text-success"></i>
                                    <span>{{ $candidate->phone ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted">
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                    <span>{{ $candidate->candidateProfile?->current_address ?? $candidate->candidateProfile?->address ?? $candidate->location ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i class="fas fa-calendar text-info"></i>
                                    <span>Applied: {{ $application->applied_at?->format('M d, Y') ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase text-muted small fw-semibold mb-3">Actions</h6>
                            <div class="d-grid gap-2">
                                <!-- Mark as Reviewed (only for submitted) -->
                                @if($application->status === 'submitted')
                                    <form action="{{ route('hr.applications.update-status', $application->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="under_review">
                                        <button type="submit" class="btn btn-info w-100">
                                            <i class="fas fa-eye me-2"></i>Mark as Reviewed
                                        </button>
                                    </form>
                                @endif

                                <!-- Shortlist Candidate (for submitted/under_review) -->
                                <form action="{{ route('hr.applications.shortlist', $application->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100" {{ in_array($application->status, ['submitted', 'under_review']) ? '' : 'disabled' }}>
                                        <i class="fas fa-check me-2"></i>Shortlist Candidate
                                    </button>
                                </form>

                                <!-- Mark as Selected (only after interview is completed) -->
                                @if($application->status === 'interview_completed')
                                    <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#selectModal">
                                        <i class="fas fa-trophy me-2"></i>Mark as Selected
                                    </button>
                                @endif

                                <!-- Reject Candidate (always available unless rejected) -->
                                @if($application->status !== 'rejected')
                                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                        <i class="fas fa-times me-2"></i>Reject Candidate
                                    </button>
                                @else
                                    <button type="button" class="btn btn-danger w-100" disabled>
                                        <i class="fas fa-times me-2"></i>Candidate Rejected
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Details -->
                <div class="col-lg-8">
                    <!-- Job Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0"><i class="fas fa-briefcase text-primary me-2"></i>Job Position Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Position</label>
                                    <p class="mb-0 fw-medium">{{ $job->title ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Location</label>
                                    <p class="mb-0 fw-medium">{{ $job->location ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Employment Type</label>
                                    <p class="mb-0 fw-medium">{{ $job->employment_type ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Department</label>
                                    <p class="mb-0 fw-medium">{{ $job->department ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0"><i class="fas fa-file-alt text-primary me-2"></i>Submitted Documents</h5>
                        </div>
                        <div class="card-body">
                            @if($application->resume_path)
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center p-3 border rounded gap-2">
                                    <div class="d-flex align-items-center gap-3 overflow-hidden" style="min-width: 0;">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded p-2 flex-shrink-0">
                                            <i class="fas fa-file-pdf fa-lg"></i>
                                        </div>
                                        <div class="overflow-hidden" style="min-width: 0;">
                                            <h6 class="mb-1 text-truncate">Resume/CV</h6>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;">{{ basename($application->resume_path) }}</small>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 flex-shrink-0">
                                        <a href="{{ route('hr.applications.view-resume', $application->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i><span class="d-none d-sm-inline">View</span>
                                        </a>
                                        <a href="{{ route('hr.applications.download-resume', $application->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-download me-1"></i><span class="d-none d-sm-inline">Download</span>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted mb-0">No resume uploaded</p>
                            @endif

                            @if($application->additional_documents_path)
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center p-3 border rounded gap-2">
                                    <div class="d-flex align-items-center gap-3 overflow-hidden" style="min-width: 0;">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2 flex-shrink-0">
                                            <i class="fas fa-file-alt fa-lg"></i>
                                        </div>
                                        <div class="overflow-hidden" style="min-width: 0;">
                                            <h6 class="mb-1 text-truncate">Transcript/Degree</h6>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;">{{ basename($application->additional_documents_path) }}</small>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 flex-shrink-0">
                                        <a href="{{ route('hr.applications.view-documents', $application->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i><span class="d-none d-sm-inline">View</span>
                                        </a>
                                        <a href="{{ route('hr.applications.download-documents', $application->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-download me-1"></i><span class="d-none d-sm-inline">Download</span>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Cover Letter -->
                    @if($application->cover_letter)
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0"><i class="fas fa-envelope text-primary me-2"></i>Cover Letter</h5>
                            </div>
                            <div class="card-body">
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0" style="white-space: pre-line;">{{ $application->cover_letter }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </main>


    <!-- Mark as Selected Modal -->
    <div class="modal fade" id="selectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #D1FAE5;">
                            <i class="fas fa-trophy text-success fs-3"></i>
                        </div>
                    </div>
                    <h5 class="fw-semibold mb-2">Mark Candidate as Selected?</h5>
                    <p class="text-secondary small mb-4">
                        Are you sure you want to mark <strong>{{ $candidate->name }}</strong> as selected for the position of 
                        <strong>{{ $job->title ?? 'Position' }}</strong>? This action will send a selection notification to the candidate 
                        and update the application status.
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <form action="{{ route('hr.applications.update-status', $application->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="selected">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-2"></i>Confirm Selection
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Candidate Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form action="{{ route('hr.applications.reject', $application->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="text-center mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #FEE2E2;">
                                <i class="fas fa-times text-danger fs-3"></i>
                            </div>
                        </div>
                        <h5 class="fw-semibold mb-2 text-center">Reject Candidate?</h5>
                        <p class="text-secondary small mb-3 text-center">
                            Are you sure you want to reject <strong>{{ $candidate->name }}</strong> for the position of 
                            <strong>{{ $job->title ?? 'Position' }}</strong>? This action cannot be undone.
                        </p>
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Rejection Feedback (Optional)</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Provide feedback regarding the decision (optional)..."></textarea>
                            <div class="form-text text-muted small">
                                <i class="fas fa-info-circle me-1"></i>
                                If provided, this feedback may be shared with the applicant.
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times me-2"></i>Confirm Rejection
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
