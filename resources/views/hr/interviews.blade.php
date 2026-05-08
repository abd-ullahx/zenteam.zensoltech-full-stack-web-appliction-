@extends('layouts.hr')

@section('title', 'Interview Management — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Interview Management</h2>
            <p class="page-subtitle">Schedule and track candidate interviews</p>
        </div>
        <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#scheduleInterviewModal">
            <i class="fas fa-plus me-2"></i> Schedule Interview
        </button>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-3">
            <form action="{{ route('hr.interviews') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by candidate name, email or position..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Interviews</option>
                        <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="past_pending" {{ request('status') == 'past_pending' ? 'selected' : '' }}>Pending Action</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-12 col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-value-hr">{{ $stats['total'] }}</div>
                <div class="stat-label-hr">Total Interviews</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-green"><i class="fas fa-clock"></i></div>
                <div class="stat-value-hr">{{ $stats['upcoming'] }}</div>
                <div class="stat-label-hr">Upcoming</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-purple"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-value-hr">{{ $stats['today'] }}</div>
                <div class="stat-label-hr">Today</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-orange"><i class="fas fa-exclamation-circle"></i></div>
                <div class="stat-value-hr">{{ $stats['pending_action'] }}</div>
                <div class="stat-label-hr">Pending Action</div>
            </div>
        </div>
    </div>

    <!-- Interview List -->
    <div class="interviews-container">
        @forelse($interviews as $index => $interview)
            @php
                $application = $interview->application;
                $candidate = $application?->candidate;
                $position = $application?->jobPosition;
                $name = $candidate?->name ?? 'Unknown';
                $nameParts = explode(' ', $name);
                $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'];
                $color = $colors[$index % count($colors)];
                $isPast = $interview->scheduled_at->lt(now()->startOfDay()) && $interview->status === 'scheduled';
            @endphp
            <div class="card border-0 shadow-sm mb-3 animate__animated animate__fadeInUp {{ $isPast ? 'border-start border-4 border-warning' : '' }}" style="animation-delay: {{ $index * 0.05 }}s">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px; background: {{ $color }}; font-weight: 600; font-size: 16px;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $name }}</h6>
                                    <small class="text-muted">{{ $position?->title ?? 'N/A' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center text-md-start">
                            <div class="text-muted small mb-1"><i class="far fa-calendar me-1"></i> Date & Time</div>
                            <div class="fw-semibold">{{ $interview->scheduled_at->format('M d, Y') }}</div>
                            <div class="small text-secondary">{{ $interview->scheduled_at->format('h:i A') }} ({{ $interview->duration }}m)</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center text-md-start">
                            <div class="text-muted small mb-1"><i class="fas {{ $interview->interview_type === 'phone' ? 'fa-phone' : ($interview->interview_type === 'video' ? 'fa-video' : 'fa-building') }} me-1"></i> Mode</div>
                            <div class="fw-semibold text-capitalize">{{ $interview->interview_type }}</div>
                            <div class="small text-truncate" title="{{ $interview->location }}">{{ Str::limit($interview->location, 20) }}</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center text-md-start">
                            <div class="text-muted small mb-1"><i class="far fa-user me-1"></i> Interviewer</div>
                            <div class="fw-semibold">{{ $interview->interviewer_name }}</div>
                        </div>
                        <div class="col-lg-1 col-md-6 mb-3 mb-lg-0 text-center">
                            <span class="badge rounded-pill bg-{{ $interview->status === 'completed' ? 'success' : ($interview->status === 'cancelled' ? 'danger' : ($isPast ? 'warning text-dark' : 'primary')) }}">
                                {{ $isPast ? 'Pending Action' : ucfirst($interview->status) }}
                            </span>
                        </div>
                        <div class="col-lg-2 col-md-12 text-end">
                            <div class="btn-group">
                                @if($interview->status === 'scheduled')
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#completeModal{{ $interview->id }}" title="Mark Outcome">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-light border" disabled>
                                        <i class="fas fa-info-circle me-1"></i> Done
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
                <div class="card-body text-center py-5">
                    <i class="fas fa-calendar-check text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No interviews found</h5>
                    <p class="text-secondary">Try adjusting your filters or schedule a new interview.</p>
                </div>
            </div>
        @endforelse
        
        @if($interviews->hasPages())
            <div class="mt-4">
                {{ $interviews->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('modals')
    @foreach($interviews as $interview)
        @if($interview->status === 'scheduled')
            <!-- Complete Modal -->
            <div class="modal fade" id="completeModal{{ $interview->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <form action="{{ route('hr.interviews.complete', $interview->id) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Interview Outcome</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Outcome <span class="text-danger">*</span></label>
                                    <select name="outcome" class="form-select" required>
                                        <option value="pass">Pass - Move to Selection</option>
                                        <option value="fail">Fail - Reject Candidate</option>
                                        <option value="no_show">No Show</option>
                                    </select>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label fw-semibold">Feedback</label>
                                    <textarea name="feedback" class="form-control" rows="3" placeholder="Enter interview notes..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary px-4">Submit Result</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <!-- Schedule Interview Modal -->
    <div class="modal fade" id="scheduleInterviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <form action="{{ route('hr.interviews.schedule') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Schedule New Interview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 pb-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Candidate <span class="text-danger">*</span></label>
                            <select name="job_application_id" class="form-select" required>
                                <option value="" selected disabled>Select candidate</option>
                                @foreach($shortlistedCandidates as $sc)
                                    <option value="{{ $sc->id }}">{{ $sc->candidate->name }} - {{ $sc->jobPosition->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Date</label>
                                <input type="date" name="scheduled_at" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Time</label>
                                <input type="time" name="interview_time" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Type</label>
                                <select name="interview_type" class="form-select" required>
                                    <option value="video">Video Call</option>
                                    <option value="phone">Phone Call</option>
                                    <option value="onsite">On-Site</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Duration (m)</label>
                                <input type="number" name="duration" class="form-control" value="60" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Interviewer Name</label>
                            <input type="text" name="interviewer_name" class="form-control" placeholder="Name of the interviewer" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Location / Link</label>
                            <input type="text" name="location" class="form-control" placeholder="Zoom link or Room name" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Instructions for candidate..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Schedule Interview</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
