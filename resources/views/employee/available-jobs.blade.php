@extends('layouts.employee')

@section('title', 'Career Opportunities')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Available Opportunities</h1>
            <p class="text-secondary small mb-0">Discover your next career milestone at ZenTeams.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.view-tracking') }}" class="btn btn-outline-primary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                <i class="fas fa-tasks me-2"></i> Track Applications
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <div class="col-md-3">
            <div class="stat-card-modern p-4 shadow-sm h-100 hover-lift">
                <div class="stat-icon bg-primary text-white mb-3">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h3 class="h2 fw-bold text-dark mb-1">{{ $jobs->count() }}</h3>
                <p class="text-secondary small fw-bold text-uppercase tracking-wider mb-0">Open Positions</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-modern p-4 shadow-sm h-100 hover-lift">
                <div class="stat-icon bg-success text-white mb-3">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <h3 class="h2 fw-bold text-dark mb-1">{{ count($appliedJobs) }}</h3>
                <p class="text-secondary small fw-bold text-uppercase tracking-wider mb-0">Jobs Applied</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4 d-flex align-items-center justify-content-between flex-row">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Join Our Talent Network</h6>
                    <p class="text-secondary small mb-0">Get notified about new roles matching your profile.</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm hover-lift">Notify Me</button>
            </div>
        </div>
    </div>

    <!-- Job Grid -->
    <div class="row g-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        @forelse($jobs as $job)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-5 h-100 bg-white hover-lift transition-all overflow-hidden border-top border-4 border-primary">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon bg-light text-primary shadow-none rounded-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-code"></i>
                            </div>
                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-1 extra-small fw-bold">
                                {{ $job->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h5 class="fw-bold text-dark mb-1">{{ $job->title }}</h5>
                        <p class="text-primary small fw-bold mb-3">{{ $job->department ?? 'General Engineering' }}</p>

                        <p class="text-secondary small mb-4 line-clamp-2">
                            {{ Str::limit($job->description, 120) }}
                        </p>

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 small fw-normal">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $job->location }}
                            </span>
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 small fw-normal">
                                <i class="fas fa-clock text-warning me-1"></i> {{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}
                            </span>
                            @if($job->salary)
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-3 py-2 small fw-bold">
                                    PKR {{ number_format($job->salary/1000) }}k
                                </span>
                            @endif
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            @if(in_array($job->id, $appliedJobs))
                                <span class="text-success small fw-bold animate__animated animate__pulse animate__infinite">
                                    <i class="fas fa-check-circle me-1"></i> Applied Successfully
                                </span>
                                <a href="{{ route('employee.view-tracking') }}" class="btn btn-light rounded-pill px-3 py-1 extra-small fw-bold border">Track</a>
                            @else
                                <span class="text-secondary extra-small fw-bold text-uppercase tracking-wider">Remote Available</span>
                                <a href="{{ route('employee.apply-jobs', $job->id) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm hover-lift">
                                    View Details
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="p-5 rounded-5 bg-white shadow-sm border border-dashed text-center">
                    <div class="stat-icon bg-light text-secondary mx-auto mb-4 shadow-none" style="width: 80px; height: 80px;">
                        <i class="fas fa-search fs-2"></i>
                    </div>
                    <h4 class="fw-bold text-dark">No Positions Found</h4>
                    <p class="text-secondary mb-4 mx-auto" style="max-width: 400px;">We don't have any open roles matching the current criteria. Follow us for future updates!</p>
                    <button class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm hover-lift">Back to Dashboard</button>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (typeof window.notificationContext !== 'undefined') {
        window.notificationContext = { type: 'job_application', id: null, active: true };
    }
</script>
@endpush

<style>
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .stat-card-modern { background: white; border-radius: 1.25rem; border: none; }
    .stat-icon { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
</style>
