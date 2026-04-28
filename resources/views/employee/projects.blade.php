<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Projects | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://js.pusher.com https://unpkg.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https:; connect-src 'self' * ws://* wss://* http://* https://*;">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">Projects</h1>
                <p class="text-secondary">View and update your assigned projects</p>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #F3E8FF;">
                        <small class="text-purple d-block mb-1" style="color: #7C3AED;">Total Projects</small>
                        <h3 class="fw-bold mb-0" style="color: #7C3AED;">{{ $projectStats['total'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #DBEAFE;">
                        <small class="d-block mb-1" style="color: #2563EB;">Active</small>
                        <h3 class="fw-bold mb-0" style="color: #2563EB;">{{ $projectStats['active'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #D1FAE5;">
                        <small class="d-block mb-1" style="color: #059669;">Completed</small>
                        <h3 class="fw-bold mb-0" style="color: #059669;">{{ $projectStats['completed'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #FFEDD5;">
                        <small class="d-block mb-1" style="color: #EA580C;">Avg Progress</small>
                        <h3 class="fw-bold mb-0" style="color: #EA580C;">{{ $projectStats['avg_progress'] }}%</h3>
                    </div>
                </div>
            </div>

            <!-- Project Cards -->
            <div class="row g-3">
                @forelse($projects as $project)
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 project-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-folder text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="fw-semibold mb-0">{{ $project->name }}</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: {{ $project->status === 'completed' ? '#D1FAE5' : ($project->status === 'in_progress' || $project->status === 'active' ? '#DBEAFE' : '#FEF3C7') }}; color: {{ $project->status === 'completed' ? '#059669' : ($project->status === 'in_progress' || $project->status === 'active' ? '#2563EB' : '#D97706') }}; font-size: 0.7rem;">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#projectUpdatesModal{{ $project->id }}">
                                <i class="far fa-comment-alt me-1"></i> View Updates
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">{{ $project->description }}</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> {{ $project->createdBy?->name ?? 'Unknown' }} - Project Manager</span>
                            <span><i class="far fa-calendar me-1"></i> End: {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : 'No deadline' }}</span>
                            <span><i class="fas fa-users me-1"></i> {{ $project->teamMembers->count() }} members</span>
                        </div>
                    </div>

                    <!-- Project Updates Modal - Dynamic for each project -->
                    <div class="modal fade project-chat-modal" id="projectUpdatesModal{{ $project->id }}" tabindex="-1" aria-hidden="true" data-project-id="{{ $project->id }}">
                        <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 16px;">
                                <!-- Modal Header with Gradient -->
                                <div class="modal-header border-0 text-white p-3 p-md-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);">
                                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: rgba(255,255,255,0.2);">
                                            <i class="fas fa-project-diagram text-white"></i>
                                        </div>
                                        <div class="min-width-0">
                                            <h5 class="modal-title fw-bold mb-0 text-truncate">{{ $project->name }}</h5>
                                            <small class="opacity-75 d-block text-truncate">Team Chat & Updates</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                
                                <!-- Project Stats Row -->
                                <div class="px-3 px-md-4 py-2 border-bottom bg-light">
                                    <div class="row g-2 text-center">
                                        <div class="col-4">
                                            <small class="text-secondary d-block" style="font-size: 0.7rem;">STATUS</small>
                                            <span class="badge" style="background: {{ $project->status === 'completed' ? '#10B981' : ($project->status === 'in_progress' || $project->status === 'active' ? '#3B82F6' : '#F59E0B') }}; font-size: 0.75rem;">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                                        </div>
                                        <div class="col-4">
                                            <small class="text-secondary d-block" style="font-size: 0.7rem;">TEAM</small>
                                            <span class="fw-semibold" style="font-size: 0.875rem;">{{ $project->teamMembers->count() }} <i class="fas fa-users text-secondary" style="font-size: 0.7rem;"></i></span>
                                        </div>
                                        <div class="col-4">
                                            <small class="text-secondary d-block" style="font-size: 0.7rem;">DEADLINE</small>
                                            <span class="fw-semibold {{ $project->end_date && \Carbon\Carbon::parse($project->end_date)->isPast() ? 'text-danger' : '' }}" style="font-size: 0.875rem;">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M j') : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Modal Body - Contains loader and chat -->
                                <div class="modal-body p-0" id="modalBody{{ $project->id }}">
                                    <!-- Loading State - Visible by default -->
                                    <div id="chatLoader{{ $project->id }}" class="chat-loader">
                                        <div class="spinner-container">
                                            <div class="spinner-border text-primary" role="status" style="width: 2.5rem; height: 2.5rem;">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p class="text-secondary mt-3 mb-0">Loading messages...</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Updates/Chat Section - Hidden by default until loaded -->
                                    <div class="chat-container d-none" id="chatContainer{{ $project->id }}">
                                    </div>
                                </div>
                                
                                <!-- Input Area - Fixed at bottom -->
                                <div class="modal-footer border-top p-3" style="background: #f8fafc;">
                                    <div class="w-100">
                                        <form class="chat-form" data-project-id="{{ $project->id }}" onsubmit="return false;">
                                            <div class="input-group shadow-sm" style="border-radius: 24px; overflow: hidden; background: white;">
                                                <textarea 
                                                    class="form-control chat-input border-0" 
                                                    data-project-id="{{ $project->id }}" 
                                                    placeholder="Type your message..." 
                                                    rows="1"
                                                    style="resize: none; padding: 12px 16px; min-height: 48px; max-height: 120px;"
                                                ></textarea>
                                                <button class="btn btn-outline-secondary attachment-btn px-3" type="button" data-project-id="{{ $project->id }}" style="border-radius: 0; border: none;" title="Attach file">
                                                    <i class="fas fa-paperclip"></i>
                                                </button>
                                                <button class="btn btn-primary send-btn px-4" type="submit" data-project-id="{{ $project->id }}" style="border-radius: 0;">
                                                    <i class="fas fa-paper-plane"></i>
                                                </button>
                                            </div>
                                            <input type="file" class="attachment-input d-none" data-project-id="{{ $project->id }}" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip,.rar">
                                        </form>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <small class="text-secondary" style="font-size: 0.7rem;">
                                                <i class="fas fa-info-circle me-1"></i>Press Enter to send
                                            </small>
                                            <small class="text-secondary typing-indicator" id="typingIndicator{{ $project->id }}" style="font-size: 0.7rem; opacity: 0;">
                                                <i class="fas fa-pencil-alt me-1"></i>Someone is typing...
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 text-center">
                        <i class="fas fa-folder-open text-secondary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-secondary">No Projects Assigned</h5>
                        <p class="text-muted mb-0">You are not assigned to any projects yet. Check back later or contact your manager.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://unpkg.com/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script src="{{ asset('js/employee.js') }}"></script>
    
    <!-- Global variables for project chat -->
    <script>
        window.authenticatedUserId = {{ Auth::user()->id }};
        window.reverbAppKey = '{{ env('REVERB_APP_KEY', 'local') }}';
    </script>
    
    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-white" id="imagePreviewTitle">Image Preview</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 d-flex align-items-center justify-content-center" style="min-height: 400px;">
                    <img id="previewImage" src="" alt="Preview" class="img-fluid d-none" style="max-height: 70vh; max-width: 100%;">
                    <div class="spinner-border text-light" id="imageLoadingSpinner" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-dark">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-light" id="downloadImageBtn">
                            <i class="fas fa-download me-2"></i>Download
                        </button>
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
