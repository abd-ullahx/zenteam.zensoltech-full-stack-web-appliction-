<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Application Tracking | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
            <div class="container-fluid">
                <!-- Flash Messages -->
                @include('employee.partials.flash-messages')

                <h1 class="h3 fw-semibold mb-4">Application Tracking</h1>
                
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="timeline">
                        @forelse($trackingSteps as $step)
                            <div class="timeline-item {{ $step['status'] }}">
                                <div class="timeline-icon {{ $step['status'] }}">
                                    <i class="fas {{ $step['status'] === 'completed' ? 'fa-check' : ($step['status'] === 'in_progress' ? 'fa-spinner fa-spin' : 'fa-clock') }}"></i>
                                </div>
                                <div class="timeline-content d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <h5 class="fw-semibold mb-1">{{ $step['title'] }}</h5>
                                        <p class="text-secondary small mb-1">{{ $step['description'] }}</p>
                                        <small class="text-muted">{{ $step['date'] ?? 'Pending' }}</small>
                                    </div>
                                    <span class="badge-status badge-{{ $step['status'] }}">
                                        {{ $step['status'] === 'completed' ? 'Completed' : ($step['status'] === 'in_progress' ? 'In Progress' : 'Pending') }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>
                                No applications found. <a href="{{ route('employee.available-jobs') }}">Apply for jobs</a> to track your progress.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
