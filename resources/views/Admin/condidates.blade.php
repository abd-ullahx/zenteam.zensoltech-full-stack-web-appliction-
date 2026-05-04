<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Zen Teams | Candidate Management</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Candidate Management</h1>
                    <p class="text-secondary small mb-0">Review and approve candidate applications</p>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Search candidates by name, email, or position...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-secondary w-100">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Applications List -->
            @if(isset($applications) && count($applications) > 0)
                @foreach($applications as $application)
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="row align-items-start g-4">
                            <!-- Candidate Info -->
                            <div class="col-md-8">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.2rem; font-weight: 600;">
                                            {{ strtoupper(substr($application->candidate->name ?? 'U', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold text-dark mb-1">{{ $application->candidate->name ?? 'Unknown' }}</h5>
                                        <p class="text-secondary small mb-3"><i class="far fa-envelope me-1"></i>{{ $application->candidate->email ?? 'N/A' }}</p>
                                        
                                        <div class="row g-3">
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Position</p>
                                                <p class="fw-semibold text-dark mb-0 small">{{ $application->jobPosition->title ?? 'N/A' }}</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Experience</p>
                                                <p class="fw-semibold text-dark mb-0 small">{{ $application->candidate->experience ?? 'N/A' }}</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Applied Date</p>
                                                <p class="fw-semibold text-dark mb-0 small">{{ $application->applied_at ? $application->applied_at->format('Y-m-d') : 'N/A' }}</p>
                                            </div>
                                        </div>

                                        <!-- Status Badge -->
                                        <div class="mt-3">
                                            @if($application->status == 'pending')
                                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2"><i class="fas fa-clock me-1"></i>Pending</span>
                                            @elseif($application->status == 'approved')
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2"><i class="fas fa-check me-1"></i>Approved</span>
                                            @elseif($application->status == 'rejected')
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2"><i class="fas fa-times me-1"></i>Rejected</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">{{ ucfirst($application->status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="d-flex flex-column gap-2">
                                    @if($application->status == 'pending')
                                    <button onclick="approveCandidate({{ $application->id }})" class="btn btn-success btn-sm">
                                        <i class="fas fa-check me-2"></i>Approve
                                    </button>
                                    <button onclick="rejectCandidate({{ $application->id }})" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-times me-2"></i>Reject
                                    </button>
                                    @endif
                                    <button class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-user me-2"></i>View Profile
                                    </button>
                                    @if($application->resume_path)
                                    <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-file-alt me-2"></i>View Resume
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Pagination -->
                @if($applications->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $applications->links() }}
                </div>
                @endif
            @else
                <!-- Sample Data (when no applications in database) -->
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="row align-items-start g-4">
                            <div class="col-md-8">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.2rem; font-weight: 600;">A</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold text-dark mb-1">Alice Thompson</h5>
                                        <p class="text-secondary small mb-3"><i class="far fa-envelope me-1"></i>alice.t@example.com</p>
                                        <div class="row g-3">
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Position</p>
                                                <p class="fw-semibold text-dark mb-0 small">Software Engineer</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Experience</p>
                                                <p class="fw-semibold text-dark mb-0 small">5 years</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Applied Date</p>
                                                <p class="fw-semibold text-dark mb-0 small">2024-06-10</p>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2"><i class="fas fa-clock me-1"></i>Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex flex-column gap-2">
                                    <button onclick="approveCandidate(1)" class="btn btn-success btn-sm"><i class="fas fa-check me-2"></i>Approve</button>
                                    <button onclick="rejectCandidate(1)" class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-2"></i>Reject</button>
                                    <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-user me-2"></i>View Profile</button>
                                    <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-file-alt me-2"></i>View Resume</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="row align-items-start g-4">
                            <div class="col-md-8">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-info bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.2rem; font-weight: 600;">B</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold text-dark mb-1">Bob Martin</h5>
                                        <p class="text-secondary small mb-3"><i class="far fa-envelope me-1"></i>bob.m@example.com</p>
                                        <div class="row g-3">
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Position</p>
                                                <p class="fw-semibold text-dark mb-0 small">Product Manager</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Experience</p>
                                                <p class="fw-semibold text-dark mb-0 small">7 years</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Applied Date</p>
                                                <p class="fw-semibold text-dark mb-0 small">2024-06-12</p>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2"><i class="fas fa-clock me-1"></i>Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex flex-column gap-2">
                                    <button onclick="approveCandidate(2)" class="btn btn-success btn-sm"><i class="fas fa-check me-2"></i>Approve</button>
                                    <button onclick="rejectCandidate(2)" class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-2"></i>Reject</button>
                                    <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-user me-2"></i>View Profile</button>
                                    <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-file-alt me-2"></i>View Resume</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Pagination placeholder -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </main>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function approveCandidate(applicationId) {
        if (confirm('Are you sure you want to approve this candidate?')) {
            // Show loading or make API call
            alert('Approved candidate #' + applicationId);
        }
    }

    function rejectCandidate(applicationId) {
        const reason = prompt('Please provide a reason for rejection:');
        if (reason) {
            alert('Rejected candidate #' + applicationId + ' for: ' + reason);
        }
    }
    </script>
</body>
</html>
