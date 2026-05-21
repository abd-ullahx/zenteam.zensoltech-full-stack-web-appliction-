@extends('layouts.hr')

@section('title', 'ZenTeams | Application Details')

@section('content')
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

<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Application Details</h2>
            <p class="page-subtitle">View candidate information and application status</p>
        </div>
        <a href="{{ route('hr.applications') }}" class="btn btn-outline-secondary animate__animated animate__fadeInRight">
            <i class="fas fa-arrow-left me-2"></i>Back to Applications
        </a>
    </div>

    <div class="row g-4">
        <!-- Candidate Profile Card -->
        <div class="col-lg-4 animate__animated animate__fadeInLeft" style="animation-delay: 0.1s">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body text-center p-4">
                    <div class="mb-3" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: {{ $color }}; color: white; font-size: 36px; font-weight: 700; margin: 0 auto; box-shadow: 0 8px 20px {{ $color }}55;">
                        {{ $initials }}
                    </div>
                    <h4 class="mb-1 fw-bold" style="font-size: 20px; color: #1a1a2e;">{{ $candidate->name }}</h4>
                    <p class="text-muted mb-3" style="font-size: 14px;">{{ $job->title ?? 'N/A' }}</p>

                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge px-3 py-2 rounded-pill fw-semibold" style="font-size: 12px; background: {{ $application->status === 'shortlisted' ? '#d1fae5' : ($application->status === 'rejected' ? '#fee2e2' : ($application->status === 'interview_scheduled' ? '#fef3c7' : '#dbeafe')) }}; color: {{ $application->status === 'shortlisted' ? '#065f46' : ($application->status === 'rejected' ? '#991b1b' : ($application->status === 'interview_scheduled' ? '#92400e' : '#1e40af')) }};">
                            {{ str_replace('_', ' ', ucfirst($application->status)) }}
                        </span>
                    </div>

                    <div class="text-start" style="font-size: 14px;">
                        <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded" style="background: #f8fafc;">
                            <i class="fas fa-envelope text-primary" style="width: 16px;"></i>
                            <span class="text-muted text-truncate">{{ $candidate->email }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded" style="background: #f8fafc;">
                            <i class="fas fa-phone text-success" style="width: 16px;"></i>
                            <span class="text-muted">{{ $candidate->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded" style="background: #f8fafc;">
                            <i class="fas fa-map-marker-alt text-danger" style="width: 16px;"></i>
                            <span class="text-muted">{{ $candidate->candidateProfile?->current_address ?? $candidate->candidateProfile?->address ?? $candidate->location ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 p-2 rounded" style="background: #f8fafc;">
                            <i class="fas fa-calendar text-info" style="width: 16px;"></i>
                            <span class="text-muted">Applied: {{ $application->applied_at?->format('M d, Y') ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mt-3 animate__animated animate__fadeInLeft" style="border-radius: 16px; animation-delay: 0.2s">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-muted fw-semibold mb-3" style="font-size: 11px; letter-spacing: 0.8px;">Actions</h6>
                    <div class="d-grid gap-2">
                        @if($application->status === 'submitted')
                            <form action="{{ route('hr.applications.update-status', $application->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="under_review">
                                <button type="submit" class="btn btn-info w-100" style="border-radius: 8px; font-size: 14px; font-weight: 500;">
                                    <i class="fas fa-eye me-2"></i>Mark as Reviewed
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('hr.applications.shortlist', $application->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" style="border-radius: 8px; font-size: 14px; font-weight: 500;" {{ in_array($application->status, ['submitted', 'under_review']) ? '' : 'disabled' }}>
                                <i class="fas fa-check me-2"></i>Shortlist Candidate
                            </button>
                        </form>

                        @php
                            $latestInterview = $application->interviews()->latest()->first();
                        @endphp

                        @if($latestInterview && $latestInterview->outcome === 'pass' && $application->status !== 'selected' && $application->status !== 'rejected')
                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#selectModal" style="border-radius: 8px; font-size: 14px; font-weight: 500;">
                                <i class="fas fa-trophy me-2"></i>Mark as Selected
                            </button>
                        @endif

                        @if($application->status !== 'selected')
                            @if($application->status !== 'rejected')
                                <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal" style="border-radius: 8px; font-size: 14px; font-weight: 500;">
                                    <i class="fas fa-times me-2"></i>Reject Candidate
                                </button>
                            @else
                                <button type="button" class="btn btn-danger w-100" disabled style="border-radius: 8px; font-size: 14px;">
                                    <i class="fas fa-times me-2"></i>Candidate Rejected
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Details -->
        <div class="col-lg-8">
            <!-- Job Information -->
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInRight" style="border-radius: 16px; animation-delay: 0.15s">
                <div class="card-header bg-white border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="mb-0 fw-semibold" style="font-size: 15px; color: #1a1a2e;">
                        <i class="fas fa-briefcase text-primary me-2"></i>Job Position Details
                    </h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="text-muted mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Position</div>
                            <div class="fw-semibold" style="font-size: 14px; color: #1a1a2e;">{{ $job->title ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Location</div>
                            <div class="fw-semibold" style="font-size: 14px; color: #1a1a2e;">{{ $job->location ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Employment Type</div>
                            <div class="fw-semibold" style="font-size: 14px; color: #1a1a2e;">{{ str_replace('_', ' ', ucfirst($job->employment_type ?? 'N/A')) }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Department</div>
                            <div class="fw-semibold" style="font-size: 14px; color: #1a1a2e;">{{ $job->department ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInRight" style="border-radius: 16px; animation-delay: 0.25s">
                <div class="card-header bg-white border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="mb-0 fw-semibold" style="font-size: 15px; color: #1a1a2e;">
                        <i class="fas fa-file-alt text-primary me-2"></i>Submitted Documents
                    </h5>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($application->resume_path)
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center p-3 rounded gap-2 mb-3" style="background: #f8fafc; border: 1px solid #e5e7eb;">
                            <div class="d-flex align-items-center gap-3 overflow-hidden" style="min-width: 0;">
                                <div class="rounded p-2 flex-shrink-0" style="background: #fee2e2; color: #ef4444;">
                                    <i class="fas fa-file-pdf fa-lg"></i>
                                </div>
                                <div class="overflow-hidden" style="min-width: 0;">
                                    <div class="fw-semibold text-truncate" style="font-size: 14px;">Resume/CV</div>
                                    <small class="text-muted text-truncate d-block" style="max-width: 200px; font-size: 12px;">{{ basename($application->resume_path) }}</small>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <a href="{{ route('hr.applications.view-resume', $application->id) }}" target="_blank" class="btn btn-sm btn-outline-primary" style="border-radius: 6px; font-size: 13px;">
                                    <i class="fas fa-eye me-1"></i><span class="d-none d-sm-inline">View</span>
                                </a>
                                <a href="{{ route('hr.applications.download-resume', $application->id) }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px; font-size: 13px;">
                                    <i class="fas fa-download me-1"></i><span class="d-none d-sm-inline">Download</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-3" style="font-size: 14px;">No resume uploaded</p>
                    @endif

                    @if($application->additional_documents_path)
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center p-3 rounded gap-2" style="background: #f8fafc; border: 1px solid #e5e7eb;">
                            <div class="d-flex align-items-center gap-3 overflow-hidden" style="min-width: 0;">
                                <div class="rounded p-2 flex-shrink-0" style="background: #dbeafe; color: #3b82f6;">
                                    <i class="fas fa-file-alt fa-lg"></i>
                                </div>
                                <div class="overflow-hidden" style="min-width: 0;">
                                    <div class="fw-semibold text-truncate" style="font-size: 14px;">Transcript/Degree</div>
                                    <small class="text-muted text-truncate d-block" style="max-width: 200px; font-size: 12px;">{{ basename($application->additional_documents_path) }}</small>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <a href="{{ route('hr.applications.view-documents', $application->id) }}" target="_blank" class="btn btn-sm btn-outline-primary" style="border-radius: 6px; font-size: 13px;">
                                    <i class="fas fa-eye me-1"></i><span class="d-none d-sm-inline">View</span>
                                </a>
                                <a href="{{ route('hr.applications.download-documents', $application->id) }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px; font-size: 13px;">
                                    <i class="fas fa-download me-1"></i><span class="d-none d-sm-inline">Download</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Cover Letter -->
            @if($application->cover_letter)
                <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInRight" style="border-radius: 16px; animation-delay: 0.35s">
                    <div class="card-header bg-white border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                        <h5 class="mb-0 fw-semibold" style="font-size: 15px; color: #1a1a2e;">
                            <i class="fas fa-envelope text-primary me-2"></i>Cover Letter
                        </h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="p-3 rounded" style="background: #f8fafc; border: 1px solid #e5e7eb; font-size: 14px; line-height: 1.7; color: #374151;">
                            <p class="mb-0" style="white-space: pre-line;">{{ $application->cover_letter }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('modals')
    <!-- Mark as Selected Modal -->
    <div class="modal fade" id="selectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 64px; height: 64px; background: #d1fae5;">
                            <i class="fas fa-trophy text-success fs-3"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #1a1a2e;">Mark Candidate as Selected?</h5>
                    <p class="text-secondary mb-4" style="font-size: 13px;">
                        Are you sure you want to mark <strong>{{ $candidate->name }}</strong> as selected for
                        <strong>{{ $job->title ?? 'this position' }}</strong>? This will send a selection notification to the candidate.
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                        <form action="{{ route('hr.applications.update-status', $application->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="selected">
                            <button type="submit" class="btn btn-success px-4">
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
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <form action="{{ route('hr.applications.reject', $application->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="text-center mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 64px; height: 64px; background: #fee2e2;">
                                <i class="fas fa-times text-danger fs-3"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2 text-center" style="color: #1a1a2e;">Reject Candidate?</h5>
                        <p class="text-secondary text-center mb-3" style="font-size: 13px;">
                            Are you sure you want to reject <strong>{{ $candidate->name }}</strong> for
                            <strong>{{ $job->title ?? 'this position' }}</strong>? This action cannot be undone.
                        </p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280;">Rejection Feedback (Optional)</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Provide feedback regarding the decision..." style="border-radius: 8px; font-size: 14px; border: 2px solid #e5e7eb;"></textarea>
                            <div class="form-text text-muted" style="font-size: 12px;">
                                <i class="fas fa-info-circle me-1"></i> If provided, this feedback may be shared with the applicant.
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="fas fa-times me-2"></i>Confirm Rejection
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
