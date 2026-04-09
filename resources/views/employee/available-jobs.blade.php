<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Apply for Job | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <h1 class="h3 fw-semibold mb-4">Available Jobs</h1>
            
            <!-- Flash Messages -->
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Job Grid -->
            <div class="row g-4">
                @forelse($jobs as $job)
                    <div class="col-md-6 col-lg-4">
                        <div class="card job-card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <div class="job-icon-container bg-primary bg-opacity-10">
                                        <i class="fas fa-briefcase text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="job-title mb-1">{{ $job->title }}</h6>
                                        <span class="job-department">{{ $job->department ?? 'General' }}</span>
                                    </div>
                                </div>
                                <p class="job-description mb-3">{{ Str::limit($job->description, 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="salary-tag">{{ $job->job_type }}</span>
                                    @if(in_array($job->id, $appliedJobs))
                                        <button class="btn btn-success apply-btn" disabled>
                                            <i class="fas fa-check me-1"></i>Applied
                                        </button>
                                    @else
                                        <a href="{{ route('employee.apply-jobs', $job->id) }}" class="btn btn-primary apply-btn">
                                            Apply Now
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5">
                            <i class="fas fa-info-circle fa-2x mb-3"></i>
                            <h5>No Vacancy Available</h5>
                            <p class="mb-0">There are currently no job openings available. Please check back later.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set notification context - marks job application notifications as read automatically when viewing jobs page
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'job_application', id: null, active: true };
        }
    </script>
    @stack('scripts')
</body>
</html>
