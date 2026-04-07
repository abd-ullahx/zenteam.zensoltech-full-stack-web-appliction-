<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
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
                                    <h5 class="fw-semibold mb-0">{{ $project->title }}</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: {{ $project->status === 'completed' ? '#D1FAE5' : ($project->status === 'in_progress' || $project->status === 'active' ? '#DBEAFE' : '#FEF3C7') }}; color: {{ $project->status === 'completed' ? '#059669' : ($project->status === 'in_progress' || $project->status === 'active' ? '#2563EB' : '#D97706') }}; font-size: 0.7rem;">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                                <span class="badge rounded-pill px-2 py-1" style="background: {{ $project->priority === 'high' ? '#FEE2E2' : ($project->priority === 'medium' ? '#FEF3C7' : '#DBEAFE') }}; color: {{ $project->priority === 'high' ? '#DC2626' : ($project->priority === 'medium' ? '#D97706' : '#2563EB') }}; font-size: 0.7rem;">{{ ucfirst($project->priority ?? 'Medium') }}</span>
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
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%; background: {{ $project->progress == 100 ? '#10B981' : '#2563EB' }};"></div>
                            </div>
                            <small class="fw-medium" style="color: {{ $project->progress == 100 ? '#10B981' : '#2563EB' }};">{{ $project->progress }}%</small>
                        </div>
                    </div>

                    <!-- Project Updates Modal - Dynamic for each project -->
                    <div class="modal fade" id="projectUpdatesModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                <!-- Modal Header with Gradient -->
                                <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #581845 0%, #900C3F 100%);">
                                    <div>
                                        <h5 class="modal-title fw-bold mb-1">{{ $project->title }}</h5>
                                        <small class="opacity-75">Team Updates & Progress</small>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                
                                <!-- Project Stats -->
                                <div class="px-4 py-3 border-bottom">
                                    <div class="row g-3 text-center">
                                        <div class="col-3">
                                            <small class="text-secondary d-block">Status</small>
                                            <span class="fw-medium">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                                        </div>
                                        <div class="col-3">
                                            <small class="text-secondary d-block">Progress</small>
                                            <span class="fw-medium">{{ $project->progress }}%</span>
                                        </div>
                                        <div class="col-3">
                                            <small class="text-secondary d-block">Team Size</small>
                                            <span class="fw-medium">{{ $project->teamMembers->count() }} members</span>
                                        </div>
                                        <div class="col-3">
                                            <small class="text-secondary d-block">Deadline</small>
                                            <span class="fw-medium">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : 'No deadline' }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Updates/Chat Section -->
                                <div class="modal-body p-4" style="max-height: 400px; overflow-y: auto;" id="chatContainer{{ $project->id }}">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-comments fa-2x mb-2"></i>
                                        <p>No updates yet. Start the conversation!</p>
                                    </div>
                                </div>
                                
                                <!-- Input Area -->
                                <div class="modal-footer border-top bg-light p-3">
                                    <div class="w-100">
                                        <div class="input-group">
                                            <input type="text" class="form-control chat-input" data-project-id="{{ $project->id }}" placeholder="Share your progress update for today..." style="border-radius: 20px 0 0 20px;">
                                            <button class="btn btn-primary send-btn" type="button" data-project-id="{{ $project->id }}" style="border-radius: 0 20px 20px 0;">
                                                <i class="fas fa-paper-plane me-1"></i> Send
                                            </button>
                                        </div>
                                        <small class="text-secondary mt-1 d-block">Press Enter to send, Shift+Enter for new line</small>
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
    <script>
        // Store polling intervals for each project
        const pollIntervals = {};

        // Load messages for a project
        async function loadMessages(projectId) {
            const chatContainer = document.getElementById(`chatContainer${projectId}`);
            
            try {
                const response = await fetch(`/employee/projects/${projectId}/updates`);
                const messages = await response.json();
                
                if (messages.length === 0) {
                    chatContainer.innerHTML = `
                        <div class="text-center text-muted">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <p>No updates yet. Start the conversation!</p>
                        </div>
                    `;
                    return;
                }
                
                chatContainer.innerHTML = messages.map(msg => `
                    <div class="d-flex gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: ${msg.user_color};">
                            <span class="text-white fw-semibold small">${msg.user_initials}</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="${msg.is_me ? 'bg-primary bg-opacity-10' : 'bg-light'} rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">${msg.user_name}</span>
                                    <small class="text-secondary">${msg.time}</small>
                                </div>
                                <p class="text-secondary small mb-0">${msg.message}</p>
                            </div>
                        </div>
                    </div>
                `).join('');
                
                // Scroll to bottom
                chatContainer.scrollTop = chatContainer.scrollHeight;
            } catch (error) {
                console.error('Failed to load messages:', error);
            }
        }

        // Send message
        async function sendMessage(projectId, message) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            
            try {
                const response = await fetch(`/employee/projects/${projectId}/updates`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message: message })
                });
                
                if (response.ok) {
                    // Reload messages to show the new one
                    loadMessages(projectId);
                }
            } catch (error) {
                console.error('Failed to send message:', error);
            }
        }

        // Start polling for a project
        function startPolling(projectId) {
            // Load immediately
            loadMessages(projectId);
            
            // Then poll every 3 seconds
            pollIntervals[projectId] = setInterval(() => {
                loadMessages(projectId);
            }, 3000);
        }

        // Stop polling for a project
        function stopPolling(projectId) {
            if (pollIntervals[projectId]) {
                clearInterval(pollIntervals[projectId]);
                delete pollIntervals[projectId];
            }
        }

        // Handle send buttons
        document.querySelectorAll('.send-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const projectId = this.getAttribute('data-project-id');
                const input = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
                const message = input.value.trim();
                
                if (message) {
                    sendMessage(projectId, message);
                    input.value = '';
                }
            });
        });

        // Handle Enter key
        document.querySelectorAll('.chat-input').forEach(input => {
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    const projectId = this.getAttribute('data-project-id');
                    const sendBtn = document.querySelector(`.send-btn[data-project-id="${projectId}"]`);
                    sendBtn.click();
                }
            });
        });

        // Handle modal open/close for polling
        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(btn => {
            btn.addEventListener('click', function() {
                const target = this.getAttribute('data-bs-target');
                const projectId = target.replace('#projectUpdatesModal', '');
                
                // Start polling when modal opens
                const modal = document.querySelector(target);
                modal.addEventListener('shown.bs.modal', () => {
                    startPolling(projectId);
                });
                
                modal.addEventListener('hidden.bs.modal', () => {
                    stopPolling(projectId);
                });
            });
        });

        // Stop all polling when leaving page
        window.addEventListener('beforeunload', () => {
            Object.keys(pollIntervals).forEach(projectId => {
                stopPolling(projectId);
            });
        });
    </script>
    <style>
        .project-card {
            transition: box-shadow 0.3s ease;
        }
        .project-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
</body>
</html>
