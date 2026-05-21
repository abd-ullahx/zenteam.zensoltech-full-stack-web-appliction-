@extends('layouts.employee')

@section('title', 'Application Tracking')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Application Status</h1>
            <p class="text-secondary small mb-0">Monitor your recruitment journey and upcoming milestones.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.available-jobs') }}" class="btn btn-primary rounded-pill px-4 shadow-sm hover-lift fw-bold">
                <i class="fas fa-search me-2"></i> Browse More Jobs
            </a>
        </div>
    </div>

    <!-- Tracking Timeline Card -->
    <div class="card border-0 shadow-sm rounded-5 bg-white overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <div class="card-body p-4 p-xl-5">
            <div class="timeline-modern">
                @forelse($trackingSteps as $step)
                    <div class="timeline-item-modern mb-5 position-relative ps-5">
                        <!-- Connector Line -->
                        @if(!$loop->last)
                            <div class="timeline-connector position-absolute start-0 h-100 border-start border-2 border-dashed border-light-subtle" style="left: 19px !important; top: 40px; z-index: 0;"></div>
                        @endif

                        <!-- Timeline Icon -->
                        <div class="timeline-dot-wrapper position-absolute start-0 top-0 d-flex align-items-center justify-content-center bg-white" style="width: 40px; height: 40px; z-index: 1;">
                            <div class="stat-icon {{ in_array($step['status'], ['completed', 'pass']) ? 'bg-success text-white' : ($step['status'] === 'fail' ? 'bg-danger text-white' : ($step['status'] === 'in_progress' ? 'bg-primary text-white' : 'bg-light text-secondary')) }} shadow-sm" style="width: 32px; height: 32px; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                <i class="fas {{ $step['status'] === 'completed' ? 'fa-check' : ($step['status'] === 'pass' ? 'fa-thumbs-up' : ($step['status'] === 'fail' ? 'fa-times' : ($step['status'] === 'in_progress' ? 'fa-spinner fa-spin' : 'fa-clock'))) }}"></i>
                            </div>
                        </div>

                        <!-- Content Card -->
                        <div class="p-4 rounded-5 border {{ $step['status'] === 'fail' ? 'border-danger border-opacity-25 bg-danger bg-opacity-5' : 'bg-light bg-opacity-50' }} hover-lift transition-all">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $step['title'] }}</h5>
                                    <p class="text-secondary small mb-2 line-height-relaxed">{{ $step['description'] }}</p>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-pill bg-white text-secondary border px-3 py-1 extra-small fw-bold">
                                            <i class="far fa-calendar-alt me-1"></i> {{ $step['date'] ?? 'Upcoming' }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    @if($step['status'] === 'completed')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-3 py-2 small fw-bold">
                                            Completed
                                        </span>
                                    @elseif($step['status'] === 'pass')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-3 py-2 small fw-bold">
                                            Pass
                                        </span>
                                    @elseif($step['status'] === 'fail')
                                        <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 px-3 py-2 small fw-bold">
                                            Fail
                                        </span>
                                    @elseif($step['status'] === 'in_progress')
                                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-3 py-2 small fw-bold animate__animated animate__pulse animate__infinite">
                                            In Progress
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 small fw-bold">
                                            Pending
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <div class="stat-icon bg-light text-secondary mx-auto mb-4 shadow-none" style="width: 80px; height: 80px;">
                            <i class="fas fa-history fs-2"></i>
                        </div>
                        <h4 class="fw-bold text-dark">No Active Applications</h4>
                        <p class="text-secondary mb-4 mx-auto" style="max-width: 400px;">Apply for a position to see your recruitment progress here.</p>
                        <a href="{{ route('employee.available-jobs') }}" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm hover-lift">Explore Careers</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@style
<style>
    .line-height-relaxed { line-height: 1.6; }
    .extra-small { font-size: 0.7rem; }
    .stat-icon { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 10px; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.05) !important; border-color: var(--bs-primary) !important; }
    .timeline-dot-wrapper { border-radius: 50%; }
</style>
@endstyle
