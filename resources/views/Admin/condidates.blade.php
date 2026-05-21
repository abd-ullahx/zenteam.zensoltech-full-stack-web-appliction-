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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Zen Teams | Candidate Management</title>
</head>
<body class="bg-dashboard-premium">
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="page-header-premium animate__animated animate__fadeInDown">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="h3 fw-bold text-dark mb-1">Candidate Management</h1>
                        <p class="text-secondary mb-0">Review and approve candidate applications</p>
                    </div>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeIn">
                <div class="card-body p-3">
                    <form action="{{ route('admin.condidates') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <div class="input-group input-group-premium d-flex align-items-center bg-white">
                                    <span class="input-group-text bg-transparent border-0 pe-1">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-0 ps-2" placeholder="Search candidates by name, email, or position..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select name="status" class="form-select form-control-premium bg-white border-0">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Hired)</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold h-100">
                                    <i class="fas fa-filter me-2"></i>Filter Results
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Applications List -->
            @if(isset($applications) && count($applications) > 0)
                @foreach($applications as $index => $application)
                <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.1 }}s">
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
                                                <p class="text-uppercase small text-muted mb-1" style="font-size: 0.7rem;">Phone</p>
                                                <p class="fw-semibold text-dark mb-0 small">{{ $application->candidate->phone ?? 'N/A' }}</p>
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
                                            @elseif(in_array($application->status, ['selected', 'offer_accepted']))
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2"><i class="fas fa-check me-1"></i>Approved (Hired)</span>
                                            @elseif($application->status == 'rejected')
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2"><i class="fas fa-times me-1"></i>Rejected</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="d-flex flex-column gap-2">
                                    @if($application->status == 'pending')
                                    <form method="POST" action="{{ route('admin.candidates.approve', $application->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Are you sure you want to approve this candidate?')" class="btn btn-success btn-sm w-100 mb-2 text-start">
                                            <i class="fas fa-check me-2"></i>Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.candidates.reject', $application->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Are you sure you want to reject this candidate?')" class="btn btn-outline-danger btn-sm w-100 mb-2 text-start">
                                            <i class="fas fa-times me-2"></i>Reject
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('admin.candidates.show', $application->id) }}" class="btn btn-outline-secondary btn-sm text-start mb-2">
                                        <i class="fas fa-user me-2"></i>View Profile
                                    </a>
                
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
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-5 text-center">
                        <div class="text-muted mb-3">
                            <i class="fas fa-users-slash fa-3x"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">No Candidates Found</h5>
                        <p class="text-secondary small">There are currently no job applications to review.</p>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>