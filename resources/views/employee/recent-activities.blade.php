@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">All Activities</h1>
            <p class="text-secondary">View all your recent activities and updates</p>
        </div>
        <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Activities List -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="fw-semibold mb-0">
                <i class="fas fa-history text-info me-2"></i>Recent Activities
                <span class="badge bg-light text-dark ms-2">{{ count($activities) }}</span>
            </h5>
        </div>
        <div class="list-group list-group-flush">
            @forelse($activities as $activity)
            <div class="list-group-item d-flex gap-3 p-3 border-start-0 border-end-0">
                <div class="{{ $activity['badge_class'] }} rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                    <i class="fas {{ $activity['icon'] }}"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-semibold mb-1">{{ $activity['title'] }}</h6>
                    <p class="text-secondary small mb-1">{{ $activity['description'] }}</p>
                    <small class="text-muted">
                        <i class="far fa-clock me-1"></i> {{ $activity['time']->diffForHumans() }}
                        <span class="mx-2">|</span>
                        <i class="far fa-calendar me-1"></i> {{ $activity['time']->format('M d, Y h:i A') }}
                    </small>
                </div>
            </div>
            @empty
            <div class="list-group-item text-center py-5 text-muted">
                <div class="mb-3">
                    <i class="fas fa-inbox fa-3x text-light"></i>
                </div>
                <h6>No activities found</h6>
                <p class="small mb-0">Your recent activities will appear here</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
