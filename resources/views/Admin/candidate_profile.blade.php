<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Zen Teams | {{ $application->candidate->name ?? 'Candidate' }} Profile</title>
</head>

<body class="bg-dashboard-premium">
    @include('Admin.header')

    <main class="main-content">
        <div class="container-fluid py-4 animate__animated animate__fadeIn">
            <!-- Back Action -->
            <div class="mb-4">
                <a href="{{ route('admin.condidates') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3 shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i>Back to Candidates
                </a>
            </div>

            <!-- Profile Identity Header -->
            <div class="stat-card-premium mb-4">
                <div class="row align-items-center">
                    <div class="col-md-auto mb-3 mb-md-0">
                        @if($application->candidate->profile_photo)
                            <img src="{{ $application->candidate->profile_photo_url }}" alt="{{ $application->candidate->name }}" 
                                 class="rounded-circle shadow" 
                                 style="width: 120px; height: 120px; object-fit: cover; border: 4px solid white;">
                        @else
                            <div class="rounded-circle bg-primary bg-gradient text-white d-flex align-items-center justify-content-center shadow"
                                 style="width: 120px; height: 120px; border: 4px solid white;">
                                <span class="fw-bold" style="font-size: 2.5rem;">
                                    {{ collect(explode(' ', $application->candidate->name ?? 'U'))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md px-md-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <h1 class="fw-bold text-dark fs-2 mb-0">{{ $application->candidate->name ?? 'Unknown' }}</h1>
                            <span class="badge-premium {{ $application->status == 'approved' ? 'bg-success text-white' : ($application->status == 'rejected' ? 'bg-danger text-white' : 'bg-warning text-dark') }}">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                        <p class="text-secondary mb-3 fs-6">
                            <i class="fas fa-briefcase me-2"></i>Applied for: <strong>{{ $application->jobPosition->title ?? 'N/A' }}</strong>
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="badge bg-light text-dark border py-2 px-3">
                                <i class="fas fa-envelope me-2 text-primary"></i>
                                <span class="fw-bold">{{ $application->candidate->email ?? 'N/A' }}</span>
                            </div>
                            <div class="badge bg-light text-dark border py-2 px-3">
                                <i class="fas fa-calendar-check me-2 text-success"></i>
                                <span class="fw-bold">Applied: {{ $application->applied_at ? $application->applied_at->format('M d, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Data Columns -->
                <div class="col-lg-8">
                    <!-- Professional Experience & Cover Letter -->
                    <div class="stat-card-premium mb-4 h-100">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark">Professional Details</h6>
                        </div>
                        <div class="p-3">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-3">Cover Letter</h6>
                            <div class="p-4 bg-light rounded-4 mb-4 border text-dark">
                                {{ $application->cover_letter ?? 'No cover letter provided.' }}
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <h6 class="text-secondary small text-uppercase mb-2">Experience</h6>
                                        <div class="fw-bold">{{ $application->candidate->candidateProfile->experience ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <h6 class="text-secondary small text-uppercase mb-2">Education</h6>
                                        <div class="fw-bold">{{ $application->candidate->candidateProfile->education ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact & Metadata -->
                <div class="col-lg-4">
                    <div class="stat-card-premium mb-4">
                        <div class="p-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark">Contact & Documents</h6>
                        </div>
                        <div class="p-3">
                            <div class="mb-4">
                                <label class="text-secondary small text-uppercase fw-bold mb-2">Communication</label>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-phone text-muted"></i>
                                    <span class="text-dark fw-semibold">{{ $application->candidate->phone ?? 'Unspecified' }}</span>
                                </div>
                            </div>
                            
                            <hr>

                            <div class="mb-3">
                                <label class="text-secondary small text-uppercase fw-bold mb-2">Resume / CV</label>
                                <div>
                                    @if($application->resume_path)
                                        <a href="{{ route('admin.candidates.resume', $application->id) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                                            <i class="fas fa-file-pdf me-2"></i>View Resume
                                        </a>
                                    @else
                                        <span class="text-muted small">Not uploaded</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="text-secondary small text-uppercase fw-bold mb-2">Additional Documents</label>
                                <div>
                                    @if($application->additional_documents_path)
                                        <a href="{{ route('admin.candidates.document', $application->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm w-100 rounded-pill">
                                            <i class="fas fa-file-alt me-2"></i>View Documents
                                        </a>
                                    @else
                                        <span class="text-muted small">Not uploaded</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($application->status == 'pending')
                    <div class="stat-card-premium bg-light border-0 shadow-sm">
                        <div class="p-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark">Quick Actions</h6>
                        </div>
                        <div class="p-3">
                            <form method="POST" action="{{ route('admin.candidates.approve', $application->id) }}" class="mb-2">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure you want to approve this candidate?')" class="btn btn-success w-100 rounded-pill fw-bold">
                                    <i class="fas fa-check me-2"></i>Approve Candidate
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.candidates.reject', $application->id) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure you want to reject this candidate?')" class="btn btn-outline-danger w-100 rounded-pill fw-bold">
                                    <i class="fas fa-times me-2"></i>Reject Candidate
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
