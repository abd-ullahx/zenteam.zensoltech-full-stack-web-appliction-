<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Projects | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://js.pusher.com https://unpkg.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https:; connect-src 'self' * ws://* wss://* http://* https://*;">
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
                    <div class="modal fade" id="projectUpdatesModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                <!-- Modal Header with Gradient -->
                                <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #581845 0%, #900C3F 100%);">
                                    <div>
                                        <h5 class="modal-title fw-bold mb-1">{{ $project->name }}</h5>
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
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://unpkg.com/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script>
        console.log('Projects JS loading...');
        
        // Store active project IDs
        const activeProjectIds = new Set();

        // Initialize Laravel Echo with Reverb
        window.Pusher = Pusher;
        try {
            // Use current hostname for WebSocket (works across different devices)
            const wsHost = window.location.hostname;
            const wsPort = 8080;
            
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: '{{ env('VITE_REVERB_APP_KEY') }}',
                cluster: 'mt1',
                wsHost: wsHost,
                wsPort: wsPort,
                wssPort: wsPort,
                forceTLS: false,
                enabledTransports: ['ws', 'wss'],
            });
            
            // Log connection state
            window.Echo.connector.pusher.connection.bind('connected', () => {
                console.log('WebSocket CONNECTED to:', wsHost + ':' + wsPort);
            });
            window.Echo.connector.pusher.connection.bind('disconnected', () => {
                console.log('WebSocket DISCONNECTED');
            });
            window.Echo.connector.pusher.connection.bind('error', (err) => {
                console.error('WebSocket ERROR:', err);
            });

            console.log('Echo initialized successfully with host:', wsHost);

            // Listen for project updates on the 'projects' channel
            window.Echo.channel('projects')
                .listen('.project.updated', (e) => {
                    console.log('Received project update:', e);
                    console.log('Active projects:', Array.from(activeProjectIds));
                    // Reload messages for all active projects when an update comes in
                    activeProjectIds.forEach(projectId => {
                        console.log('Reloading messages for project:', projectId);
                        loadMessages(projectId);
                    });
                });
        } catch (e) {
            console.error('Echo initialization failed:', e);
        }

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
            const chatContainer = document.getElementById(`chatContainer${projectId}`);
            
            // Get current user info from the page (we'll add this as data attributes)
            const currentUserName = '{{ Auth::user()->name }}';
            const currentUserId = {{ Auth::user()->id }};
            const currentUserInitials = currentUserName.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
            const currentUserColor = ['#1E40AF', '#9333EA', '#059669', '#DC2626', '#D97706', '#2563EB'][currentUserId % 6];
            const currentTime = new Date().toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit' });
            
            // Create optimistic message HTML
            const optimisticMsg = `
                <div class="d-flex gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: ${currentUserColor};">
                        <span class="text-white fw-semibold small">${currentUserInitials}</span>
                    </div>
                    <div class="flex-grow-1">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold">${currentUserName}</span>
                                <small class="text-secondary">${currentTime}</small>
                            </div>
                            <p class="text-secondary small mb-0">${message}</p>
                        </div>
                    </div>
                </div>
            `;
            
            // Add message to UI immediately (optimistic update)
            if (chatContainer.querySelector('.text-center')) {
                chatContainer.innerHTML = optimisticMsg;
            } else {
                chatContainer.insertAdjacentHTML('beforeend', optimisticMsg);
            }
            chatContainer.scrollTop = chatContainer.scrollHeight;
            
            // Send to server in background
            try {
                const response = await fetch(`/employee/projects/${projectId}/updates`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message: message })
                });
                
                if (!response.ok) {
                    console.error('Failed to send message');
                }
                // No need to reload messages - WebSocket will update other users
            } catch (error) {
                console.error('Failed to send message:', error);
            }
        }

        // Start tracking a project for updates
        function startTracking(projectId) {
            console.log('Starting tracking for project:', projectId);
            activeProjectIds.add(projectId);
            console.log('Active projects after adding:', Array.from(activeProjectIds));
            // Load immediately
            loadMessages(projectId);
        }

        // Stop tracking a project
        function stopTracking(projectId) {
            console.log('Stopping tracking for project:', projectId);
            activeProjectIds.delete(projectId);
            console.log('Active projects after removing:', Array.from(activeProjectIds));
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

        // Handle modal open/close for WebSocket tracking
        document.querySelectorAll('.modal').forEach(modal => {
            const modalId = modal.getAttribute('id');
            if (modalId && modalId.startsWith('projectUpdatesModal')) {
                const projectId = modalId.replace('projectUpdatesModal', '');
                
                // Use Bootstrap's modal events
                modal.addEventListener('shown.bs.modal', () => {
                    console.log('Modal shown for project:', projectId);
                    startTracking(projectId);
                });
                
                modal.addEventListener('hidden.bs.modal', () => {
                    console.log('Modal hidden for project:', projectId);
                    stopTracking(projectId);
                });
            }
        });

        // Clear all tracked projects when leaving page
        window.addEventListener('beforeunload', () => {
            activeProjectIds.clear();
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
