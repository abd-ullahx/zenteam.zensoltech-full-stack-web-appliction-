@extends('layouts.employee')

@section('title', 'Recent Activities')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Activity Audit</h1>
            <p class="text-secondary small mb-0">A comprehensive record of your latest actions and system updates.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Activity Log Card -->
    <div class="card border-0 shadow-sm rounded-5 bg-white overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <div class="card-body p-0">
            @forelse($groupedActivities as $date => $activities)
                <!-- Date Section Header -->
                <div class="bg-primary bg-opacity-05 px-4 py-3 border-bottom border-top border-light-subtle first-item-rounded">
                    <h6 class="fw-bold mb-0 text-primary small text-uppercase tracking-wider">
                        <i class="far fa-calendar-alt me-2"></i>
                        @if(\Carbon\Carbon::parse($date)->isToday())
                            Today
                        @elseif(\Carbon\Carbon::parse($date)->isYesterday())
                            Yesterday
                        @else
                            {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                        @endif
                    </h6>
                </div>
                
                <!-- Activities Group -->
                <div class="activity-group">
                    @foreach($activities as $activity)
                    <div class="d-flex align-items-center gap-3 p-4 border-bottom hover-bg-light transition-all">
                        <div class="stat-icon {{ $activity['badge_class'] }} rounded-4 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 45px; height: 45px;">
                            <i class="fas {{ $activity['icon'] }} small"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $activity['title'] }}</h6>
                                <span class="badge rounded-pill bg-light text-secondary border extra-small fw-bold d-none d-sm-inline-block">
                                    {{ $activity['time']->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-secondary small mb-1 line-height-relaxed">{{ $activity['description'] }}</p>
                            <div class="d-flex align-items-center gap-2">
                                <small class="text-muted extra-small">
                                    <i class="far fa-clock me-1 text-primary"></i> 
                                    {{ $activity['time']->format('g:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="stat-icon bg-light text-secondary mx-auto mb-4 shadow-none" style="width: 80px; height: 80px;">
                        <i class="fas fa-stream fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">No activity recorded</h5>
                    <p class="text-secondary small mb-0">Your recent actions and system logs will appear here.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@style
<style>
    .line-height-relaxed { line-height: 1.6; }
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .bg-primary-opacity-05 { background-color: rgba(79, 70, 229, 0.05); }
    .stat-icon { display: flex; align-items: center; justify-content: center; }
    .hover-bg-light:hover { background-color: rgba(0,0,0,0.01); }
    .first-item-rounded:first-child { border-top: none; }
</style>
@endstyle
