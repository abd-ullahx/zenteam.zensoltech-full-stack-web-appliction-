<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                                <div class="modal-body p-3 p-md-4 chat-container d-none" id="chatContainer{{ $project->id }}">
                                </div>
                                
                                <!-- Input Area -->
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
                                                <button class="btn btn-primary send-btn px-4" type="submit" data-project-id="{{ $project->id }}" style="border-radius: 0;">
                                                    <i class="fas fa-paper-plane"></i>
                                                </button>
                                            </div>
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
    <script>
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

            // Current user ID for comparison
            const currentUserId = {{ Auth::user()->id }};
            
            // Listen for project updates on the 'projects' channel
            window.Echo.channel('projects')
                .listen('.project.updated', (e) => {
                    console.log('WebSocket received:', e);
                    
                    // Check if we have message data to append
                    if (e && e.message) {
                        // Skip messages from current user (already shown via optimistic update)
                        if (e.message.user_id == currentUserId) {
                            console.log('Skipping own message (already shown)');
                            return;
                        }
                        
                        // Mark as not from current user
                        e.message.is_me = false;
                        
                        // Append single message to all active modals
                        activeProjectIds.forEach(projectId => {
                            const chatContainer = document.getElementById(`chatContainer${projectId}`);
                            const chatLoader = document.getElementById(`chatLoader${projectId}`);
                            
                            if (chatContainer) {
                                // Hide loader if visible
                                if (chatLoader && !chatLoader.classList.contains('d-none')) {
                                    chatLoader.classList.add('d-none');
                                }
                                // Show container if hidden
                                if (chatContainer.classList.contains('d-none')) {
                                    chatContainer.classList.remove('d-none');
                                }
                                // Append the message
                                appendMessageToChat(chatContainer, e.message);
                            }
                        });
                    } else {
                        // Fallback: reload all messages
                        activeProjectIds.forEach(projectId => {
                            loadMessages(projectId, true);
                        });
                    }
                });
        } catch (e) {
            console.error('Echo initialization failed:', e);
        }

        // Load messages for a project
        // silentMode = true when called from WebSocket (no loader, no scroll jump)
        async function loadMessages(projectId, silentMode = false) {
            const chatContainer = document.getElementById(`chatContainer${projectId}`);
            const chatLoader = document.getElementById(`chatLoader${projectId}`);
            
            // Show loading spinner only on initial load (not silent mode)
            if (!silentMode) {
                if (chatLoader) chatLoader.classList.remove('d-none');
                if (chatContainer) chatContainer.classList.add('d-none');
            }
            
            try {
                const response = await fetch(`/employee/projects/${projectId}/updates`);
                const messages = await response.json();
                
                // Hide loading spinner
                if (!silentMode) {
                    if (chatLoader) chatLoader.classList.add('d-none');
                    if (chatContainer) chatContainer.classList.remove('d-none');
                }
                
                if (messages.length === 0) {
                    chatContainer.innerHTML = `
                        <div class="text-center text-muted py-5">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px; background: #f3f4f6;">
                                <i class="fas fa-comments text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                            <p class="mb-0">No messages yet</p>
                            <small class="text-secondary">Start the conversation below</small>
                        </div>
                    `;
                    return;
                }
                
                chatContainer.innerHTML = messages.map(msg => `
                    <div class="chat-message ${msg.is_me ? 'chat-message-me' : 'chat-message-other'} mb-3">
                        <div class="d-flex gap-2 gap-md-3 ${msg.is_me ? 'flex-row-reverse' : ''}">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${msg.user_color};">
                                <span class="text-white fw-semibold" style="font-size: 0.75rem;">${msg.user_initials}</span>
                            </div>
                            <div class="flex-grow-1 ${msg.is_me ? 'text-end' : ''}" style="max-width: calc(100% - 56px);">
                                <div class="chat-bubble ${msg.is_me ? 'chat-bubble-me' : 'chat-bubble-other'} d-inline-block text-start">
                                    <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                        <span class="fw-semibold" style="font-size: 0.8rem;">${msg.user_name}</span>
                                        <small class="text-secondary" style="font-size: 0.65rem;">${msg.time}</small>
                                    </div>
                                    <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap;">${msg.message}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
                
                // Scroll to bottom only on initial load (not silent mode)
                if (!silentMode) {
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }
            } catch (error) {
                console.error('Failed to load messages:', error);
                if (!silentMode) {
                    if (chatLoader) chatLoader.classList.add('d-none');
                    if (chatContainer) chatContainer.classList.remove('d-none');
                }
                chatContainer.innerHTML = `
                    <div class="text-center text-danger py-5">
                        <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                        <p>Failed to load messages</p>
                        <button class="btn btn-sm btn-outline-primary" onclick="loadMessages(${projectId})">
                            <i class="fas fa-sync-alt me-1"></i> Retry
                        </button>
                    </div>
                `;
            }
        }

        // Append a single message to chat container (for real-time updates)
        function appendMessageToChat(chatContainer, msg) {
            // Check if message already exists (prevent duplicates)
            const existingMsg = chatContainer.querySelector(`[data-message-id="${msg.id}"]`);
            if (existingMsg) {
                return; // Message already exists, skip
            }
            
            // Remove "no messages" placeholder if exists
            const placeholder = chatContainer.querySelector('.text-center');
            if (placeholder) {
                placeholder.remove();
            }
            
            const messageHtml = `
                <div class="chat-message ${msg.is_me ? 'chat-message-me' : 'chat-message-other'} mb-3" data-message-id="${msg.id}">
                    <div class="d-flex gap-2 gap-md-3 ${msg.is_me ? 'flex-row-reverse' : ''}">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${msg.user_color};">
                            <span class="text-white fw-semibold" style="font-size: 0.75rem;">${msg.user_initials}</span>
                        </div>
                        <div class="flex-grow-1 ${msg.is_me ? 'text-end' : ''}" style="max-width: calc(100% - 56px);">
                            <div class="chat-bubble ${msg.is_me ? 'chat-bubble-me' : 'chat-bubble-other'} d-inline-block text-start">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                    <span class="fw-semibold" style="font-size: 0.8rem;">${msg.user_name}</span>
                                    <small class="text-secondary" style="font-size: 0.65rem;">${msg.time}</small>
                                </div>
                                <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap;">${msg.message}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            chatContainer.insertAdjacentHTML('beforeend', messageHtml);
            chatContainer.scrollTop = chatContainer.scrollHeight;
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
            
            // Create optimistic message HTML with new styling
            const messageText = message.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>');
            const optimisticMsg = `
                <div class="chat-message chat-message-me mb-3">
                    <div class="d-flex gap-2 gap-md-3 flex-row-reverse">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${currentUserColor};">
                            <span class="text-white fw-semibold" style="font-size: 0.75rem;">${currentUserInitials}</span>
                        </div>
                        <div class="flex-grow-1 text-end" style="max-width: calc(100% - 56px);">
                            <div class="chat-bubble chat-bubble-me d-inline-block text-start">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                    <span class="fw-semibold" style="font-size: 0.8rem;">${currentUserName}</span>
                                    <small class="text-secondary" style="font-size: 0.65rem; color: rgba(255,255,255,0.7) !important;">${currentTime}</small>
                                </div>
                                <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap;">${messageText}</p>
                            </div>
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
            activeProjectIds.add(projectId);
            // Load immediately
            loadMessages(projectId);
        }

        // Stop tracking a project
        function stopTracking(projectId) {
            activeProjectIds.delete(projectId);
        }
        
        // Handle send buttons
        document.querySelectorAll('.send-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const projectId = this.getAttribute('data-project-id');
                const input = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
                const message = input.value.trim();
                
                if (message) {
                    sendMessage(projectId, message);
                    input.value = '';
                    input.style.height = 'auto';
                }
            });
        });

        // Handle Enter key and auto-resize
        document.querySelectorAll('.chat-input').forEach(input => {
            // Auto-resize textarea
            input.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });
            
            // Handle Enter key
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    const projectId = this.getAttribute('data-project-id');
                    const sendBtn = document.querySelector(`.send-btn[data-project-id="${projectId}"]`);
                    const message = this.value.trim();
                    if (message) {
                        sendBtn.click();
                    }
                }
            });
        });
        
        // Handle modal open - clear old content, show loader, then load
        document.querySelectorAll('.project-chat-modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                const projectId = this.getAttribute('data-project-id');
                const chatContainer = document.getElementById(`chatContainer${projectId}`);
                const chatLoader = document.getElementById(`chatLoader${projectId}`);
                const input = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
                
                // Add to active projects for WebSocket tracking
                activeProjectIds.add(projectId);
                
                // Set global notification context (mark project notifications as read automatically)
                window.notificationContext = { type: 'project', id: projectId, active: true };
                
                // Immediately clear old content and show loader
                if (chatContainer) {
                    chatContainer.innerHTML = '';
                    chatContainer.classList.add('d-none');
                }
                if (chatLoader) {
                    chatLoader.classList.remove('d-none');
                }
                
                // Then load messages
                loadMessages(projectId);
                
                // Focus input after a delay
                if (input) {
                    setTimeout(() => input.focus(), 200);
                }
            });
            
            // Clear content and stop tracking when modal closes
            modal.addEventListener('hidden.bs.modal', function() {
                const projectId = this.getAttribute('data-project-id');
                const chatContainer = document.getElementById(`chatContainer${projectId}`);
                const chatLoader = document.getElementById(`chatLoader${projectId}`);
                
                // Stop tracking
                activeProjectIds.delete(projectId);
                
                // Clear notification context
                window.notificationContext = { type: null, id: null, active: false };
                
                // Clear content
                if (chatContainer) {
                    chatContainer.innerHTML = '';
                    chatContainer.classList.add('d-none');
                }
                if (chatLoader) {
                    chatLoader.classList.remove('d-none');
                }
            });
        });

        // Clear all tracked projects when leaving page
        window.addEventListener('beforeunload', () => {
            activeProjectIds.clear();
        });
        
        // Check for URL hash and auto-open project modal
        document.addEventListener('DOMContentLoaded', function() {
            const hash = window.location.hash;
            if (hash && hash.startsWith('#project-')) {
                const projectId = hash.replace('#project-', '');
                const modal = document.getElementById(`projectUpdatesModal${projectId}`);
                if (modal) {
                    // Open the modal
                    const bsModal = new bootstrap.Modal(modal);
                    bsModal.show();
                    
                    // Clear hash from URL without scrolling
                    history.replaceState(null, null, window.location.pathname);
                }
            }
        });
    </script>
    <style>
        .project-card {
            transition: box-shadow 0.3s ease;
        }
        .project-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        /* Chat Modal Styles - Fixed Height */
        .project-chat-modal .modal-dialog {
            max-width: 700px;
        }
        
        /* Ensure loader is visible and container is hidden by default */
        .chat-loader {
            display: flex !important;
        }
        
        .chat-loader.d-none {
            display: none !important;
        }
        
        .chat-container.d-none {
            display: none !important;
        }
        
        .project-chat-modal .modal-content {
            height: 600px;
            max-height: 80vh;
            display: flex;
            flex-direction: column;
        }
        
        @media (max-width: 576px) {
            .project-chat-modal .modal-dialog {
                max-width: 100%;
                margin: 0;
            }
            .project-chat-modal .modal-content {
                height: 100vh;
                max-height: 100vh;
                border-radius: 0 !important;
            }
        }
        
        .chat-container {
            flex: 1;
            overflow-y: auto;
            height: 100%;
            min-height: 350px;
            max-height: none;
            background: #fafafa;
        }
        
        .chat-loader {
            flex: 1;
            align-items: center;
            justify-content: center;
            height: 350px;
            background: #fafafa;
        }
        
        .spinner-container {
            text-align: center;
        }
        
        /* Chat Message Styles */
        .chat-message {
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .chat-avatar {
            width: 36px;
            height: 36px;
        }
        
        @media (min-width: 768px) {
            .chat-avatar {
                width: 40px;
                height: 40px;
            }
        }
        
        .chat-bubble {
            padding: 10px 14px;
            border-radius: 16px;
            max-width: 100%;
            word-wrap: break-word;
        }
        
        .chat-bubble-me {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .chat-bubble-me .text-secondary {
            color: rgba(255,255,255,0.7) !important;
        }
        
        .chat-bubble-other {
            background: white;
            color: #1f2937;
            border: 1px solid #e5e7eb;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        /* Custom Scrollbar */
        .chat-container::-webkit-scrollbar {
            width: 6px;
        }
        
        .chat-container::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .chat-container::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }
        
        .chat-container::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
        
        /* Textarea Styles */
        .chat-input {
            transition: height 0.2s ease;
        }
        
        .chat-input:focus {
            outline: none;
            box-shadow: none;
        }
        
        /* Typing Indicator Animation */
        @keyframes pulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 1; }
        }
        
        .typing-indicator.visible {
            opacity: 1 !important;
            animation: pulse 1.5s infinite;
        }
    </style>
    @stack('scripts')
</body>
</html>
