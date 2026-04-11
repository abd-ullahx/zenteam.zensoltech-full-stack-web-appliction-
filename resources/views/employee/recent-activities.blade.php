<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recent Activities | ZenTeams</title>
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

            <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Recent Activities</h4>
            <p class="text-secondary mb-0">View all your recent activities and updates</p>
        </div>
        <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

            <!-- Activity Timeline -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    @forelse($groupedActivities as $date => $activities)
                        <!-- Date Header -->
                        <div class="bg-light px-4 py-3 border-bottom">
                            <h6 class="fw-semibold mb-0 text-secondary">
                                @if(\Carbon\Carbon::parse($date)->isToday())
                                    Today
                                @elseif(\Carbon\Carbon::parse($date)->isYesterday())
                                    Yesterday
                                @else
                                    {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                                @endif
                            </h6>
                        </div>
                        
                        <!-- Activities for this date -->
                        <div class="list-group list-group-flush">
                            @foreach($activities as $activity)
                            <div class="list-group-item d-flex align-items-center gap-3 p-3 border-bottom">
                                <div class="{{ $activity['badge_class'] }} rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                    <i class="fas {{ $activity['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-semibold mb-1 text-truncate">{{ $activity['title'] }}</h6>
                                    <p class="text-secondary small mb-1">{{ $activity['description'] }}</p>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i> 
                                        {{ $activity['time']->format('g:i A') }}
                                    </small>
                                </div>
                                <div class="flex-shrink-0 d-none d-sm-block">
                                    <span class="badge bg-light text-secondary">
                                        {{ $activity['time']->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-inbox fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-secondary mb-2">No recent activities</h5>
                            <p class="text-muted mb-0">You don't have any recent activities to display.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
