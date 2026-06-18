@extends('layouts.employee')

@section('title', 'Projects')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Projects</h1>
            <p class="text-secondary small mb-0">Manage and track your assigned projects and team collaborations.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <!-- Total Projects -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-purple-light shadow-sm">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Total</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $projectStats['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Projects -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light shadow-sm">
                        <i class="fas fa-spinner fa-spin-slow"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Active</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $projectStats['active'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Completed Projects -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-green-light shadow-sm">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Completed</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $projectStats['completed'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Stats -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-light shadow-sm">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Avg Progress</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $projectStats['avg_progress'] }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project List -->
    <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <h5 class="fw-bold text-dark mb-3 px-1">Active Engagements</h5>
        
        <div class="row g-4">
            @forelse($projects as $project)
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4">
                            <div class="flex-grow-1 min-width-0">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="rounded-4 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center shadow-sm" style="width: 56px; height: 56px; flex-shrink: 0;">
                                        <i class="fas fa-project-diagram text-primary fs-4"></i>
                                    </div>
                                    <div class="min-width-0">
                                        <h4 class="fw-bold text-dark mb-1 truncate">{{ $project->name }}</h4>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge rounded-pill px-3 py-1 bg-{{ $project->status === 'completed' ? 'success' : ($project->status === 'in_progress' || $project->status === 'active' ? 'primary' : 'warning') }} bg-opacity-10 text-{{ $project->status === 'completed' ? 'success' : ($project->status === 'in_progress' || $project->status === 'active' ? 'primary' : 'warning') }} border border-{{ $project->status === 'completed' ? 'success' : ($project->status === 'in_progress' || $project->status === 'active' ? 'primary' : 'warning') }} border-opacity-25 small fw-bold">
                                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                            </span>
                                            <small class="text-secondary opacity-75"><i class="far fa-clock me-1"></i> Updated {{ $project->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <p class="text-secondary mb-4">{{ $project->description }}</p>

                                <div class="row g-3 mb-1">
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-user-tie text-primary small"></i>
                                            </div>
                                            <div>
                                                <small class="text-secondary d-block extra-small text-uppercase fw-bold">Project Lead</small>
                                                <span class="text-dark fw-bold small">{{ $project->createdBy?->name ?? 'System' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="far fa-calendar-alt text-danger small"></i>
                                            </div>
                                            <div>
                                                <small class="text-secondary d-block extra-small text-uppercase fw-bold">Deadline</small>
                                                <span class="text-dark fw-bold small">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : 'Open Ended' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-users text-info small"></i>
                                            </div>
                                            <div>
                                                <small class="text-secondary d-block extra-small text-uppercase fw-bold">Team Size</small>
                                                <span class="text-dark fw-bold small">{{ $project->teamMembers->count() }} Collaborators</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if($project->teamMembers->isNotEmpty())
                                <div class="row g-2 mt-3">
                                    <div class="col-12">
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            @foreach($project->teamMembers->take(4) as $member)
                                                <span class="badge bg-light text-dark border">{{ $member->name }}</span>
                                            @endforeach
                                            @if($project->teamMembers->count() > 4)
                                                <span class="badge bg-secondary text-white">+{{ $project->teamMembers->count() - 4 }} more</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                            <div class="d-flex flex-lg-column gap-2 flex-shrink-0 align-items-stretch">
                                <button class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold hover-lift" onclick="openProjectChat({{ $project->id }}, '{{ $project->name }}')">
                                    <i class="fas fa-comments me-2"></i>Project Chat
                                </button>
                                <button class="btn btn-outline-light text-dark border rounded-pill px-4 fw-bold hover-lift bg-white">
                                    <i class="fas fa-info-circle me-2 text-primary"></i>Details
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bottom Progress Bar (Visual Only) -->
                    <div class="progress rounded-0" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <div class="py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 100px; height: 100px;">
                            <i class="fas fa-folder-open fa-4x text-secondary opacity-25"></i>
                        </div>
                        <h4 class="fw-bold text-dark">No projects assigned yet</h4>
                        <p class="text-secondary mx-auto" style="max-width: 400px;">When you are assigned to a project, it will appear here with all its details and communication channels.</p>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Include Chat Modal -->
@include('partials.project-chat-modal')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios@1.11.0/dist/axios.min.js"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
    // Reverb configuration
    window.reverbKey = '{{ env('REVERB_APP_KEY', 'reverb-key') }}';
    window.reverbHost = '{{ env('REVERB_HOST', 'localhost') }}';
    window.reverbPort = '{{ env('REVERB_PORT', 8080) }}';
    window.reverbScheme = '{{ env('REVERB_SCHEME', 'http') }}';
</script>
<script src="{{ asset('js/shared/chat.js') }}"></script>
<script src="{{ asset('js/modal-viewport.js') }}"></script>
@endpush

<style>
    .fa-spin-slow { animation: fa-spin 3s infinite linear; }
    .extra-small { font-size: 0.7rem; }
    .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
</style>
