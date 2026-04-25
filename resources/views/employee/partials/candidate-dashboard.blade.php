{{-- Candidate Dashboard Partial --}}

<!-- Welcome Section -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-gradient-primary text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h2 class="h4 fw-semibold mb-1">Welcome Back, {{ Auth::user()->name }}!</h2>
            <p class="mb-0 opacity-75">Your application is currently <strong>{{ $currentStatus ?? 'No Active Application' }}</strong></p>
        </div>
        <div class="badge bg-white text-dark rounded-pill px-3 py-2 mt-2 mt-sm-0" style="font-size: 0.9rem;">
            <i class="far fa-calendar-alt me-2"></i> {{ now()->format('F d, Y') }}
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card-modern h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon-modern bg-gradient-blue mb-3">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h6 class="stat-label">Total Applications</h6>
                <div class="stat-value">{{ $dashboardStats['total_applications'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card-modern h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon-modern bg-gradient-warning mb-3">
                    <i class="fas fa-search"></i>
                </div>
                <h6 class="stat-label">Under Review</h6>
                <div class="stat-value">{{ $dashboardStats['under_review'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card-modern h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon-modern bg-gradient-success mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h6 class="stat-label">Shortlisted</h6>
                <div class="stat-value">{{ $dashboardStats['shortlisted'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card-modern h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon-modern bg-gradient-purple mb-3">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h6 class="stat-label">Interviews</h6>
                <div class="stat-value">{{ $dashboardStats['interviews_scheduled'] ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Application Timeline & Quick Actions -->
<div class="row g-4 mb-4">
    <!-- Application Timeline -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-route text-primary me-2"></i>Application Timeline</h5>
                <small class="text-muted">Track your application progress</small>
            </div>
            <div class="card-body px-4 pb-4">
                @if(!empty($applicationTimeline) && isset($latestApplication))
                    <div class="timeline-vertical">
                        @foreach($applicationTimeline as $step)
                            <div class="timeline-step {{ $step['status'] }}">
                                <div class="timeline-icon">
                                    <i class="fas {{ $step['icon'] }}"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ $step['label'] }}</h6>
                                    @if($step['date'])
                                        <small class="text-muted">{{ $step['date'] }}</small>
                                    @else
                                        <small class="text-muted">Pending</small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open text-muted fa-3x mb-3"></i>
                        <h6 class="text-muted">No Active Applications</h6>
                        <p class="text-secondary small">Apply for jobs to see your application timeline here.</p>
                        <a href="{{ route('employee.available-jobs') }}" class="btn btn-primary">
                            <i class="fas fa-briefcase me-2"></i>Browse Jobs
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h5>
                <small class="text-muted">Shortcuts for you</small>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-grid gap-2">
                    @foreach($quickActions as $action)
                        <a href="{{ route($action['route']) }}" class="btn btn-outline-primary text-start">
                            <i class="fas {{ $action['icon'] }} me-2"></i>{{ $action['title'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Notifications -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-bell text-info me-2"></i>Recent Notifications</h5>
                    <small class="text-muted">Latest updates about your applications</small>
                </div>
            </div>
            <div class="card-body px-4 pb-4">
                @if(!empty($recentNotifications) && count($recentNotifications) > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentNotifications as $notification)
                            <div class="list-group-item d-flex gap-3 p-3 border-0 {{ !$notification['is_read'] ? 'bg-light' : '' }}">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 
                                    @if($notification['type'] === 'success') bg-success bg-opacity-10 text-success
                                    @elseif($notification['type'] === 'warning') bg-warning bg-opacity-10 text-warning
                                    @elseif($notification['type'] === 'error') bg-danger bg-opacity-10 text-danger
                                    @else bg-info bg-opacity-10 text-info
                                    @endif" style="width: 42px; height: 42px;">
                                    <i class="fas 
                                        @if($notification['type'] === 'success') fa-check
                                        @elseif($notification['type'] === 'warning') fa-exclamation
                                        @elseif($notification['type'] === 'error') fa-times
                                        @else fa-info
                                        @endif"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-1">{{ $notification['title'] }}</h6>
                                    <p class="text-secondary small mb-1">{{ Str::limit($notification['message'], 60) }}</p>
                                    <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $notification['time']->diffForHumans() }}</small>
                                </div>
                                @if(!$notification['is_read'])
                                    <span class="badge bg-primary">New</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-bell-slash text-muted fa-2x mb-2"></i>
                        <p class="text-muted mb-0">No new notifications</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-history text-secondary me-2"></i>Recent Applications</h5>
                    <small class="text-muted">Your latest job applications</small>
                </div>
                <a href="{{ route('employee.view-tracking') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body px-4 pb-4">
                @if(!empty($applications) && count($applications) > 0)
                    <div class="list-group list-group-flush">
                        @foreach($applications->take(5) as $app)
                            <div class="list-group-item d-flex justify-content-between align-items-center p-3 border-0">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2">
                                        <i class="fas fa-briefcase"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-0">{{ $app->jobPosition->title ?? 'Unknown Position' }}</h6>
                                        <small class="text-muted">Applied {{ $app->applied_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-{{ 
                                    $app->status === 'selected' ? 'success' : 
                                    ($app->status === 'rejected' ? 'danger' : 
                                    ($app->status === 'shortlisted' ? 'warning' : 
                                    ($app->status === 'interview_scheduled' ? 'info' : 'primary'))) 
                                }}">
                                    {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-folder-open text-muted fa-2x mb-2"></i>
                        <p class="text-muted mb-0">No applications yet</p>
                        <a href="{{ route('employee.available-jobs') }}" class="btn btn-sm btn-primary mt-2">Browse Jobs</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.bg-gradient-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.bg-gradient-success { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.bg-gradient-purple { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }

.stat-icon-modern {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    margin: 0 auto;
}

.stat-card-modern {
    transition: transform 0.2s;
}
.stat-card-modern:hover {
    transform: translateY(-3px);
}

.timeline-vertical {
    position: relative;
    padding-left: 40px;
}

.timeline-vertical::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e5e7eb;
}

.timeline-step {
    position: relative;
    padding-bottom: 25px;
}

.timeline-step:last-child {
    padding-bottom: 0;
}

.timeline-icon {
    position: absolute;
    left: -40px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    background: #e5e7eb;
    color: #9ca3af;
    border: 3px solid white;
}

.timeline-step.completed .timeline-icon {
    background: #22c55e;
    color: white;
}

.timeline-step.current .timeline-icon {
    background: #3b82f6;
    color: white;
    animation: pulse 2s infinite;
}

.timeline-content h6 {
    color: #374151;
}

.timeline-step.completed .timeline-content h6 {
    color: #22c55e;
}

.timeline-step.current .timeline-content h6 {
    color: #3b82f6;
    font-weight: 600;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
    50% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
}
</style>
