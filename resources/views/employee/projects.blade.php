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
    <script>
        // Store active project IDs
        const activeProjectIds = new Set();

        // Initialize Laravel Echo with Reverb
        window.Pusher = Pusher;
        try {
            // Use current hostname for WebSocket (works across different devices)
            const wsHost = window.location.hostname;
            const wsPort = 8080;
            
            console.log('Connecting to WebSocket at:', wsHost + ':' + wsPort);
            
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: '{{ env('VITE_REVERB_APP_KEY') }}',
                cluster: 'mt1',
                wsHost: wsHost,
                wsPort: wsPort,
                forceTLS: false,
                disableStats: true,
                enabledTransports: ['ws', 'wss']
            });
            
            // Check WebSocket connection
            window.Echo.connector.pusher.connection.bind('connected', () => {
                console.log('✅ WebSocket connected successfully');
            });
            
            window.Echo.connector.pusher.connection.bind('disconnected', () => {
                console.log('❌ WebSocket disconnected');
            });
            
            window.Echo.connector.pusher.connection.bind('error', (err) => {
                console.error('❌ WebSocket connection error:', err);
            });
            
            // Current user ID for comparison
            const currentUserId = {{ Auth::user()->id }};
            console.log('Current user ID:', currentUserId);
            
            // Listen for project updates on the 'projects' channel
            window.Echo.channel('projects')
                .listen('.project.updated', (e) => {
                    console.log('WebSocket received:', e);
                    
                    // Check if we have message data to append
                    if (e && e.message) {
                        // Handle message updates (edits)
                        if (e.message.edited) {
                            console.log('Updating message:', e.message.id);
                            // Update message in all active project chat containers
                            activeProjectIds.forEach(projectId => {
                                const messageElement = document.querySelector(`#chatContainer${projectId} [data-message-id="${e.message.id}"]`);
                                if (messageElement) {
                                    // Find the chat bubble and look for text message
                                    const chatBubble = messageElement.querySelector('.chat-bubble');
                                    if (chatBubble) {
                                        // Look for text message (not attachment)
                                        const textElement = chatBubble.querySelector('p');
                                        if (textElement) {
                                            textElement.textContent = e.message.message;
                                        }
                                    }
                                    
                                    // Add edited indicator
                                    const headerElement = messageElement.querySelector('.d-flex.justify-content-between');
                                    if (headerElement) {
                                        // Remove existing edited indicator if any
                                        const existingEdited = headerElement.querySelector('.text-muted');
                                        if (existingEdited) {
                                            existingEdited.remove();
                                        }
                                        
                                        // Add new edited indicator
                                        const editedIndicator = document.createElement('small');
                                        editedIndicator.className = 'text-muted ms-1';
                                        editedIndicator.style.fontSize = '0.6rem';
                                        editedIndicator.textContent = '(edited)';
                                        headerElement.appendChild(editedIndicator);
                                    }
                                    console.log('Message updated in project', projectId);
                                } else {
                                    console.log('Message not found for update in project', projectId);
                                }
                            });
                            return;
                        }
                        
                        // Handle message deletions
                        if (e.message.deleted) {
                            console.log('Deleting message:', e.message.id);
                            // Remove message from all active project chat containers
                            activeProjectIds.forEach(projectId => {
                                const messageElement = document.querySelector(`#chatContainer${projectId} [data-message-id="${e.message.id}"]`);
                                if (messageElement) {
                                    // Find the parent chat-message container and remove it completely
                                    const chatMessageContainer = messageElement.closest('.chat-message');
                                    if (chatMessageContainer) {
                                        chatMessageContainer.remove();
                                        console.log('Message removed from project', projectId);
                                    } else {
                                        // Fallback: remove the message element itself
                                        messageElement.remove();
                                        console.log('Message element removed from project', projectId);
                                    }
                                } else {
                                    console.log('Message not found in project', projectId);
                                }
                            });
                            return;
                        }
                        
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
                
                chatContainer.innerHTML = messages.map(msg => {
                    const messageTimestamp = msg.timestamp || Date.now();
                    const initialTimeText = getRelativeTime(messageTimestamp);
                    const isAttachment = msg.type === 'attachment';
                    
                    return `
                    <div class="chat-message ${msg.is_me ? 'chat-message-me' : 'chat-message-other'} mb-3" data-message-id="${msg.id}" data-timestamp="${messageTimestamp}">
                        <div class="d-flex gap-2 gap-md-3 ${msg.is_me ? 'flex-row-reverse' : ''}">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${msg.user_color};">
                                <span class="text-white fw-semibold" style="font-size: 0.75rem;">${msg.user_initials}</span>
                            </div>
                            <div class="flex-grow-1 ${msg.is_me ? 'text-end' : ''}" style="max-width: calc(100% - 56px);">
                                <div class="chat-bubble ${msg.is_me ? 'chat-bubble-me' : 'chat-bubble-other'} d-inline-block text-start position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                        <span class="fw-semibold" style="font-size: 0.8rem;">${msg.user_name}</span>
                                        <div class="d-flex align-items-center gap-2">
                                            <small class="message-time text-secondary" style="font-size: 0.65rem;">${initialTimeText}</small>
                                            ${msg.is_me ? `<i class="fas fa-check-double text-info ms-1" style="font-size: 0.7rem;"></i>` : ''}
                                            ${msg.edited ? '<small class="text-muted ms-1" style="font-size: 0.6rem;">(edited)</small>' : ''}
                                            ${msg.is_me ? `
                                                <div class="dropdown">
                                                    <button class="btn btn-sm p-0" type="button" data-bs-toggle="dropdown" style="background: none; border: none; font-size: 16px; width: 28px; height: 28px; color: rgba(255,255,255,0.8); opacity: 0.8; transition: all 0.2s;" onclick="event.stopPropagation(); setCurrentMessageData(${msg.id}, ${msg.is_me}, '${msg.message || ''}', '${msg.attachment?.original_filename || ''}', ${msg.attachment?.id || 'null'}, ${projectId});" onmouseover="this.style.opacity='1'; this.style.color='rgba(255,255,255,1)';" onmouseout="this.style.opacity='0.8'; this.style.color='rgba(255,255,255,0.8)';">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#" onclick="copyMessage(); return false;">
                                                            <i class="fas fa-copy me-2"></i>Copy
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="editMessage(); return false;">
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        </a></li>
                                                        <li><a class="dropdown-item text-danger" href="#" onclick="deleteMessage(); return false;">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            ` : ''}
                                        </div>
                                    </div>
                                    ${isAttachment ? `
                                        <div class="attachment-message">
                                            ${isImage(msg.attachment.mime_type) ? `
                                                <img src="/employee/projects/${projectId}/attachments/${msg.attachment.id}/download" class="img-fluid rounded" style="max-height: 200px; max-width: 100%; cursor: pointer;" alt="${msg.attachment.original_filename}" onclick="showImagePreview('${msg.attachment.original_filename}', '/employee/projects/${projectId}/attachments/${msg.attachment.id}/download', ${msg.attachment.id})">
                                            ` : `
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <i class="fas fa-${getFileIcon(msg.attachment.mime_type)}"></i>
                                                    <span>Shared a file</span>
                                                </div>
                                                <a href="#" class="text-decoration-none d-flex align-items-center gap-2 ${msg.is_me ? 'text-white' : 'text-primary'}" onclick="downloadInline('/employee/projects/${projectId}/attachments/${msg.attachment.id}/download', '${msg.attachment.original_filename}'); return false;">
                                                    <i class="fas fa-download"></i>
                                                    <span>${msg.attachment.original_filename}</span>
                                                    <small>(${formatFileSize(msg.attachment.file_size)})</small>
                                                </a>
                                            `}
                                        </div>
                                    ` : `
                                        <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap;">${msg.message}</p>
                                    `}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                }).join('');
                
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
            
            const messageTimestamp = msg.timestamp || Date.now();
            const initialTimeText = getRelativeTime(messageTimestamp);
            const isAttachment = msg.type === 'attachment';
            const messageHtml = `
                <div class="chat-message ${msg.is_me ? 'chat-message-me' : 'chat-message-other'} mb-3" data-message-id="${msg.id}" data-timestamp="${messageTimestamp}">
                    <div class="d-flex gap-2 gap-md-3 ${msg.is_me ? 'flex-row-reverse' : ''}">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${msg.user_color};">
                            <span class="text-white fw-semibold" style="font-size: 0.75rem;">${msg.user_initials}</span>
                        </div>
                        <div class="flex-grow-1 ${msg.is_me ? 'text-end' : ''}" style="max-width: calc(100% - 56px);">
                            <div class="chat-bubble ${msg.is_me ? 'chat-bubble-me' : 'chat-bubble-other'} d-inline-block text-start position-relative">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                    <span class="fw-semibold" style="font-size: 0.8rem;">${msg.user_name}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="message-time text-secondary" style="font-size: 0.65rem;">${initialTimeText}</small>
                                        ${msg.edited ? '<small class="text-muted ms-1" style="font-size: 0.6rem;">(edited)</small>' : ''}
                                        ${msg.is_me ? `
                                            <div class="dropdown">
                                                <button class="btn btn-sm p-0" type="button" data-bs-toggle="dropdown" style="background: none; border: none; font-size: 16px; width: 28px; height: 28px; color: rgba(255,255,255,0.8); opacity: 0.8; transition: all 0.2s;" onclick="event.stopPropagation(); setCurrentMessageData(${msg.id}, ${msg.is_me}, '${msg.message || ''}', '${msg.attachment?.original_filename || ''}', ${msg.attachment?.id || 'null'}, ${projectId});" onmouseover="this.style.opacity='1'; this.style.color='rgba(255,255,255,1)';" onmouseout="this.style.opacity='0.8'; this.style.color='rgba(255,255,255,0.8)';">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#" onclick="copyMessage(); return false;">
                                                        <i class="fas fa-copy me-2"></i>Copy
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="editMessage(); return false;">
                                                        <i class="fas fa-edit me-2"></i>Edit
                                                    </a></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteMessage(); return false;">
                                                        <i class="fas fa-trash me-2"></i>Delete
                                                    </a></li>
                                                </ul>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>
                                ${isAttachment ? `
                                    <div class="attachment-message">
                                        ${isImage(msg.attachment.mime_type) ? `
                                            <img src="/employee/projects/${msg.attachment.project_id || projectId}/attachments/${msg.attachment.id}/download" class="img-fluid rounded" style="max-height: 200px; max-width: 100%; cursor: pointer;" alt="${msg.attachment.original_filename}" onclick="showImagePreview('${msg.attachment.original_filename}', '/employee/projects/${msg.attachment.project_id || projectId}/attachments/${msg.attachment.id}/download', ${msg.attachment.id})">
                                        ` : `
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="fas fa-${getFileIcon(msg.attachment.mime_type)}"></i>
                                                <span>Shared a file</span>
                                            </div>
                                            <a href="#" class="text-decoration-none d-flex align-items-center gap-2 ${msg.is_me ? 'text-white' : 'text-primary'}" onclick="downloadInline('/employee/projects/${msg.attachment.project_id || projectId}/attachments/${msg.attachment.id}/download', '${msg.attachment.original_filename}'); return false;">
                                                <i class="fas fa-download"></i>
                                                <span>${msg.attachment.original_filename}</span>
                                                <small>(${formatFileSize(msg.attachment.file_size)})</small>
                                            </a>
                                        `}
                                    </div>
                                ` : `
                                    <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap;">${msg.message}</p>
                                `}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            chatContainer.insertAdjacentHTML('beforeend', messageHtml);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        // Upload attachments
        async function uploadAttachments(projectId, files) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const chatContainer = document.getElementById(`chatContainer${projectId}`);
            
            // Get current user info
            const currentUserName = '{{ Auth::user()->name }}';
            const currentUserId = {{ Auth::user()->id }};
            const currentUserInitials = currentUserName.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
            const currentUserColor = ['#1E40AF', '#9333EA', '#059669', '#DC2626', '#D97706', '#2563EB'][currentUserId % 6];
            const currentTimestamp = Date.now();
            
            // Show uploading message for each file
            files.forEach(file => {
                const uploadMessage = `
                    <div class="chat-message chat-message-me mb-3" data-timestamp="${currentTimestamp}">
                        <div class="d-flex gap-2 gap-md-3 flex-row-reverse">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${currentUserColor};">
                                <span class="text-white fw-semibold" style="font-size: 0.75rem;">${currentUserInitials}</span>
                            </div>
                            <div class="flex-grow-1 text-end" style="max-width: calc(100% - 56px);">
                                <div class="chat-bubble chat-bubble-me d-inline-block text-start position-relative" data-message-id="upload-temp-${Date.now()}">
                                    <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                        <span class="fw-semibold" style="font-size: 0.8rem;">${currentUserName}</span>
                                        <div class="d-flex align-items-center gap-2">
                                            <small class="message-time text-secondary" style="font-size: 0.65rem; color: rgba(255,255,255,0.7) !important;">Uploading...</small>
                                            <div class="dropdown">
                                                <button class="btn btn-sm p-0" type="button" data-bs-toggle="dropdown" style="background: none; border: none; font-size: 16px; width: 28px; height: 28px; color: rgba(255,255,255,0.8); opacity: 0.8; transition: all 0.2s;" onclick="event.stopPropagation(); setCurrentMessageData('upload-temp-${Date.now()}', true, '', '${file.name}', null, ${projectId});" onmouseover="this.style.opacity='1'; this.style.color='rgba(255,255,255,1)';" onmouseout="this.style.opacity='0.8'; this.style.color='rgba(255,255,255,0.8)';">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#" onclick="copyMessage(); return false;">
                                                        <i class="fas fa-copy me-2"></i>Copy
                                                    </a></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteMessage(); return false;">
                                                        <i class="fas fa-trash me-2"></i>Delete
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fas fa-file"></i>
                                        <span>${file.name}</span>
                                        <div class="spinner-border spinner-border-sm text-light" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                if (chatContainer.querySelector('.text-center')) {
                    chatContainer.innerHTML = uploadMessage;
                } else {
                    chatContainer.insertAdjacentHTML('beforeend', uploadMessage);
                }
                chatContainer.scrollTop = chatContainer.scrollHeight;
            });
            
            // Upload files
            const formData = new FormData();
            files.forEach((file, index) => {
                formData.append(`files[${index}]`, file);
            });
            
            try {
                const response = await fetch(`/employee/projects/${projectId}/attachments`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error('Upload failed');
                }
                
                const result = await response.json();
                
                // Update messages with download links
                if (result.attachments && result.attachments.length > 0) {
                    // Remove uploading messages
                    const uploadingMessages = chatContainer.querySelectorAll('.chat-message[data-timestamp="' + currentTimestamp + '"]');
                    uploadingMessages.forEach(msg => msg.remove());
                    
                    // Reload messages to get the properly formatted attachment messages
                    loadMessages(projectId, true);
                }
            } catch (error) {
                console.error('Upload failed:', error);
                // Show error message
                const errorMessage = `
                    <div class="chat-message chat-message-me mb-3 text-danger">
                        <div class="d-flex gap-2 gap-md-3 flex-row-reverse">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar bg-danger">
                                <span class="text-white fw-semibold" style="font-size: 0.75rem;">!</span>
                            </div>
                            <div class="flex-grow-1 text-end" style="max-width: calc(100% - 56px);">
                                <div class="chat-bubble bg-danger text-white d-inline-block text-start">
                                    <p class="mb-0">Failed to upload files</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Remove uploading messages
                const uploadingMessages = chatContainer.querySelectorAll('.chat-message[data-timestamp="' + currentTimestamp + '"]');
                uploadingMessages.forEach(msg => msg.remove());
                
                chatContainer.insertAdjacentHTML('beforeend', errorMessage);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        }

        // Helper function to get file icon based on mime type
        function getFileIcon(mimeType) {
            if (mimeType.startsWith('image/')) return 'file-image';
            if (mimeType.includes('pdf')) return 'file-pdf';
            if (mimeType.includes('word') || mimeType.includes('document')) return 'file-word';
            if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'file-excel';
            if (mimeType.includes('text')) return 'file-alt';
            if (mimeType.includes('zip') || mimeType.includes('rar')) return 'file-archive';
            return 'file';
        }

        // Helper function to check if attachment is an image
        function isImage(mimeType) {
            return mimeType && mimeType.startsWith('image/');
        }

        // Helper function to format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // WhatsApp-style helper functions
        function toggleProjectInfo(projectId) {
            const infoBar = document.getElementById(`projectInfoBar${projectId}`);
            infoBar?.classList.toggle('d-none');
        }

        function showTypingIndicator(projectId, userName) {
            const statusElement = document.getElementById(`onlineStatus${projectId}`);
            if (statusElement) {
                const typingText = statusElement.querySelector('.typing-indicator-text');
                const membersCount = statusElement.querySelector('.team-members-count');
                if (typingText && membersCount) {
                    typingText.textContent = `${userName} typing...`;
                    typingText.classList.remove('d-none');
                    membersCount.classList.add('d-none');
                    
                    // Hide typing indicator after 3 seconds
                    setTimeout(() => {
                        typingText.classList.add('d-none');
                        membersCount.classList.remove('d-none');
                    }, 3000);
                }
            }
        }

        function formatWhatsAppTime(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            
            if (diffMins < 1) return 'just now';
            if (diffMins < 60) return `${diffMins}m ago`;
            
            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours}h ago`;
            
            const diffDays = Math.floor(diffHours / 24);
            if (diffDays < 7) return `${diffDays}d ago`;
            
            return date.toLocaleDateString();
        }

        // Image Preview and Download Functions
        function showImagePreview(filename, imageUrl, attachmentId) {
            const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            const previewImage = document.getElementById('previewImage');
            const loadingSpinner = document.getElementById('imageLoadingSpinner');
            const titleElement = document.getElementById('imagePreviewTitle');
            const downloadBtn = document.getElementById('downloadImageBtn');
            
            // Set title
            titleElement.textContent = filename;
            
            // Show loading spinner
            previewImage.classList.add('d-none');
            loadingSpinner.classList.remove('d-none');
            
            // Set download button data
            downloadBtn.onclick = function() {
                downloadInline(imageUrl, filename);
            };
            
            // Show modal
            modal.show();
            
            // Load image
            previewImage.onload = function() {
                loadingSpinner.classList.add('d-none');
                previewImage.classList.remove('d-none');
            };
            
            previewImage.onerror = function() {
                loadingSpinner.classList.add('d-none');
                previewImage.classList.add('d-none');
                // Show error message
                const modalBody = document.querySelector('#imagePreviewModal .modal-body');
                modalBody.innerHTML = '<div class="text-center text-white p-4"><i class="fas fa-exclamation-triangle fa-3x mb-3"></i><p>Failed to load image</p></div>';
            };
            
            previewImage.src = imageUrl;
        }

        function downloadInline(url, filename) {
            // Create a temporary link element
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            link.style.display = 'none';
            
            // Add to document and click
            document.body.appendChild(link);
            link.click();
            
            // Remove from document
            document.body.removeChild(link);
        }

        // Context Menu and Message CRUD Functions
        let currentMessageData = {
            messageId: null,
            projectId: null,
            isOwnMessage: false,
            messageText: '',
            fileName: '',
            attachmentId: null
        };

        function setCurrentMessageData(messageId, isOwnMessage, messageText, fileName, attachmentId, projectId) {
            // Store current message data
            currentMessageData = {
                messageId,
                projectId,
                isOwnMessage,
                messageText,
                fileName,
                attachmentId
            };
        }

        function hideContextMenu() {
            const contextMenu = document.getElementById('contextMenu');
            if (contextMenu) {
                contextMenu.style.display = 'none';
            }
            document.removeEventListener('click', hideContextMenu);
        }

        function copyMessage() {
            const textToCopy = currentMessageData.fileName || currentMessageData.messageText;
            if (textToCopy) {
                try {
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        showNotification('Message copied to clipboard', 'success');
                    }).catch((err) => {
                        console.log('Clipboard API failed, using fallback:', err);
                        // Fallback for older browsers or when clipboard is blocked
                        const textArea = document.createElement('textarea');
                        textArea.value = textToCopy;
                        textArea.style.position = 'fixed';
                        textArea.style.opacity = '0';
                        document.body.appendChild(textArea);
                        textArea.select();
                        document.execCommand('copy');
                        document.body.removeChild(textArea);
                        showNotification('Message copied to clipboard', 'success');
                    });
                } catch (err) {
                    console.log('Clipboard access blocked:', err);
                    // Final fallback
                    const textArea = document.createElement('textarea');
                    textArea.value = textToCopy;
                    textArea.style.position = 'fixed';
                    textArea.style.opacity = '0';
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    showNotification('Message copied to clipboard', 'success');
                }
            }
            hideContextMenu();
        }

        function editMessage() {
            if (currentMessageData.messageId && currentMessageData.projectId) {
                // Start inline editing
                const messageElement = document.querySelector(`[data-message-id="${currentMessageData.messageId}"]`);
                if (messageElement) {
                    const chatBubble = messageElement.querySelector('.chat-bubble');
                    if (chatBubble) {
                        const textElement = chatBubble.querySelector('p');
                        if (textElement) {
                            // Store original text
                            const originalText = textElement.textContent;
                            
                            // Create editable textarea
                            const textarea = document.createElement('textarea');
                            textarea.className = 'form-control message-edit-textarea';
                            textarea.value = originalText;
                            textarea.style.minHeight = '40px';
                            textarea.style.maxHeight = '200px';
                            textarea.style.resize = 'none';
                            textarea.style.fontSize = '15px';
                            textarea.style.lineHeight = '20px';
                            textarea.style.whiteSpace = 'pre-wrap';
                            textarea.style.wordWrap = 'break-word';
                            textarea.style.border = 'none';
                            textarea.style.outline = 'none';
                            textarea.style.background = 'rgba(255,255,255,0.1)';
                            textarea.style.color = 'inherit';
                            textarea.style.padding = '0';
                            textarea.style.margin = '0';
                            textarea.style.width = '100%';
                            
                            // Replace text with textarea
                            textElement.replaceWith(textarea);
                            
                            // Focus and select text
                            textarea.focus();
                            textarea.select();
                            
                            // Add event listeners for save/cancel
                            const saveEdit = (e) => {
                                e.preventDefault();
                                const newText = textarea.value.trim();
                                
                                if (newText && newText !== originalText) {
                                    // Save to backend
                                    saveInlineEdit(currentMessageData.messageId, currentMessageData.projectId, newText);
                                } else {
                                    // Cancel edit - restore original text
                                    cancelInlineEdit(textarea, originalText);
                                }
                            };
                            
                            // Save on Enter or blur, allow Shift+Enter for new line
                            textarea.addEventListener('keydown', (e) => {
                                if (e.key === 'Enter' && !e.shiftKey) {
                                    e.preventDefault();
                                    saveEdit(e);
                                } else if (e.key === 'Escape') {
                                    cancelInlineEdit(textarea, originalText);
                                }
                                // Shift+Enter will naturally create a new line (default behavior)
                            });
                            
                            // Save on blur (clicking outside)
                            textarea.addEventListener('blur', () => {
                                setTimeout(() => {
                                    if (document.activeElement !== textarea) {
                                        const newText = textarea.value.trim();
                                        if (newText && newText !== originalText) {
                                            saveInlineEdit(currentMessageData.messageId, currentMessageData.projectId, newText);
                                        } else {
                                            cancelInlineEdit(textarea, originalText);
                                        }
                                    }
                                }, 200);
                            });
                        }
                    }
                }
            }
            hideContextMenu();
        }

        function saveInlineEdit(messageId, projectId, newText) {
            // Check if this is a temporary message ID
            const isTempMessage = messageId.toString().startsWith('temp-');
            
            // Update UI immediately for instant feedback
            updateMessageInUI(messageId, newText, true);
            
            // Only try to update backend if it's not a temporary message
            if (!isTempMessage) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                
                // Update in background
                fetch(`/employee/projects/${projectId}/updates/${messageId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        message: newText
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        console.error('Failed to update message:', data.error);
                    }
                })
                .catch(error => {
                    console.error('Error updating message:', error);
                });
            } else {
                console.log('Temporary message edited locally only');
            }
        }

        function cancelInlineEdit(textarea, originalText) {
            // Create new paragraph element
            const p = document.createElement('p');
            p.textContent = originalText;
            
            // Replace textarea with paragraph
            textarea.replaceWith(p);
        }

        function saveEditedMessage() {
            const newText = document.getElementById('editMessageText').value.trim();
            if (newText && currentMessageData.messageId && currentMessageData.projectId) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                
                // Update UI immediately for instant feedback
                updateMessageInUI(currentMessageData.messageId, newText, true);
                
                // Close modal immediately
                const modal = bootstrap.Modal.getInstance(document.getElementById('editMessageModal'));
                modal.hide();
                
                // Update in background
                fetch(`/employee/projects/${currentMessageData.projectId}/updates/${currentMessageData.messageId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        message: newText
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        console.error('Failed to update message:', data.error);
                        // Optionally revert the UI change if failed
                    }
                })
                .catch(error => {
                    console.error('Error updating message:', error);
                });
            }
        }

        function deleteMessage() {
            if (currentMessageData.messageId && currentMessageData.projectId) {
                // Check if this is a temporary message ID
                const isTempMessage = currentMessageData.messageId.toString().startsWith('temp-');
                
                // Remove from UI immediately for instant feedback
                removeMessageFromUI(currentMessageData.messageId);
                
                // Only try to delete from backend if it's not a temporary message
                if (!isTempMessage) {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    
                    // Delete in background
                    if (currentMessageData.attachmentId) {
                        // Delete attachment
                        fetch(`/employee/projects/${currentMessageData.projectId}/attachments/${currentMessageData.attachmentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                console.error('Failed to delete message:', data.error);
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting message:', error);
                        });
                    } else {
                        // Delete text message
                        fetch(`/employee/projects/${currentMessageData.projectId}/updates/${currentMessageData.messageId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                console.error('Failed to delete message:', data.error);
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting message:', error);
                        });
                    }
                } else {
                    console.log('Temporary message deleted locally only');
                }
            }
            hideContextMenu();
        }

        function deleteAttachment() {
            if (currentMessageData.attachmentId && currentMessageData.projectId) {
                // Instant deletion without confirmation
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                
                // Remove from UI immediately for instant feedback
                removeMessageFromUI(currentMessageData.messageId);
                
                // Delete in background
                fetch(`/employee/projects/${currentMessageData.projectId}/attachments/${currentMessageData.attachmentId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        // If failed, show error and restore message (optional)
                        console.error('Failed to delete attachment:', data.error);
                        showNotification('Failed to delete attachment', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error deleting attachment:', error);
                });
            }
            hideContextMenu();
        }

        function updateMessageInUI(messageId, newText, isEdited) {
            const messageElement = document.querySelector(`[data-message-id="${messageId}"]`);
            if (messageElement) {
                // Find the chat bubble and look for text message
                const chatBubble = messageElement.querySelector('.chat-bubble');
                if (chatBubble) {
                    // Look for text message (not attachment)
                    const textElement = chatBubble.querySelector('p');
                    if (textElement) {
                        textElement.textContent = newText;
                    }
                }
                
                // Always add edited indicator if message is edited
                const headerElement = messageElement.querySelector('.d-flex.justify-content-between');
                if (headerElement && isEdited) {
                    // Remove existing edited indicator if any
                    const existingEdited = headerElement.querySelector('.text-muted');
                    if (existingEdited) {
                        existingEdited.remove();
                    }
                    
                    // Add new edited indicator
                    const editedIndicator = document.createElement('small');
                    editedIndicator.className = 'text-muted ms-1';
                    editedIndicator.style.fontSize = '0.6rem';
                    editedIndicator.textContent = '(edited)';
                    headerElement.appendChild(editedIndicator);
                }
            }
        }

        function removeMessageFromUI(messageId) {
            console.log('Looking for message with ID:', messageId);
            const messageElement = document.querySelector(`[data-message-id="${messageId}"]`);
            console.log('Found message element:', messageElement);
            if (messageElement) {
                // Find the parent chat-message container and remove it completely
                const chatMessageContainer = messageElement.closest('.chat-message');
                console.log('Found chat message container:', chatMessageContainer);
                if (chatMessageContainer) {
                    chatMessageContainer.remove();
                    console.log('Message removed successfully');
                } else {
                    // Fallback: remove the message element itself
                    messageElement.remove();
                    console.log('Message element removed (fallback)');
                }
            } else {
                console.log('Message element not found for ID:', messageId);
            }
        }

        function instantDeleteAttachment(attachmentId, projectId, messageId) {
            // Instant deletion without any confirmation
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            
            // Remove from UI immediately for instant feedback
            removeMessageFromUI(messageId);
            
            // Delete in background
            fetch(`/employee/projects/${projectId}/attachments/${attachmentId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    // If failed, show error (optional - could be silent)
                    console.error('Failed to delete attachment:', data.error);
                }
            })
            .catch(error => {
                console.error('Error deleting attachment:', error);
            });
        }

        function showNotification(message, type = 'info') {
            // Create a simple notification
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} position-fixed top-0 start-50 translate-middle-x mt-3`;
            notification.style.zIndex = '9999';
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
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
            const currentTimestamp = Date.now();
            
            // Create optimistic message HTML with new styling
            const messageText = message.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>');
            const optimisticMsg = `
                <div class="chat-message chat-message-me mb-3" data-timestamp="${currentTimestamp}">
                    <div class="d-flex gap-2 gap-md-3 flex-row-reverse">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 chat-avatar" style="background: ${currentUserColor};">
                            <span class="text-white fw-semibold" style="font-size: 0.75rem;">${currentUserInitials}</span>
                        </div>
                        <div class="flex-grow-1 text-end" style="max-width: calc(100% - 56px);">
                            <div class="chat-bubble chat-bubble-me d-inline-block text-start position-relative" data-message-id="temp-${Date.now()}">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                    <span class="fw-semibold" style="font-size: 0.8rem;">${currentUserName}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="message-time text-secondary" style="font-size: 0.65rem; color: rgba(255,255,255,0.7) !important;">Just now</small>
                                        <div class="dropdown">
                                            <button class="btn btn-sm p-0" type="button" data-bs-toggle="dropdown" style="background: none; border: none; font-size: 16px; width: 28px; height: 28px; color: rgba(255,255,255,0.8); opacity: 0.8; transition: all 0.2s;" onclick="event.stopPropagation(); setCurrentMessageData('temp-${Date.now()}', true, '${messageText}', '', null, ${projectId});" onmouseover="this.style.opacity='1'; this.style.color='rgba(255,255,255,1)';" onmouseout="this.style.opacity='0.8'; this.style.color='rgba(255,255,255,0.8)';">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="copyMessage(); return false;">
                                                    <i class="fas fa-copy me-2"></i>Copy
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="editMessage(); return false;">
                                                    <i class="fas fa-edit me-2"></i>Edit
                                                </a></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteMessage(); return false;">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </a></li>
                                            </ul>
                                        </div>
                                    </div>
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
            
            // Update timestamps immediately after adding optimistic message
            updateTimestamps();
            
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

        // Handle attachment buttons
        document.querySelectorAll('.attachment-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const projectId = this.getAttribute('data-project-id');
                const fileInput = document.querySelector(`.attachment-input[data-project-id="${projectId}"]`);
                if (fileInput) {
                    fileInput.click();
                }
            });
        });

        // Handle file selection
        document.querySelectorAll('.attachment-input').forEach(input => {
            input.addEventListener('change', function(e) {
                const projectId = this.getAttribute('data-project-id');
                const files = Array.from(this.files);
                
                if (files.length > 0) {
                    uploadAttachments(projectId, files);
                    this.value = ''; // Clear input for future uploads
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
            modal.addEventListener('hidden.bs.modal', function editMessage() {
                if (currentMessageData.messageId && currentMessageData.projectId) {
                    // Start inline editing
                    const messageElement = document.querySelector(`[data-message-id="${currentMessageData.messageId}"]`);
                    if (messageElement) {
                        const chatBubble = messageElement.querySelector('.chat-bubble');
                        if (chatBubble) {
                            const textElement = chatBubble.querySelector('p');
                            if (textElement) {
                                // Store original text
                                const originalText = textElement.textContent;
                                
                                // Create editable textarea
                                const textarea = document.createElement('textarea');
                                textarea.className = 'form-control message-edit-textarea';
                                textarea.value = originalText;
                                textarea.style.minHeight = '40px';
                                textarea.style.maxHeight = '200px';
                                textarea.style.resize = 'none';
                                textarea.style.fontSize = '15px';
                                textarea.style.lineHeight = '20px';
                                textarea.style.whiteSpace = 'pre-wrap';
                                textarea.style.wordWrap = 'break-word';
                                textarea.style.border = 'none';
                                textarea.style.outline = 'none';
                                textarea.style.background = 'rgba(255,255,255,0.1)';
                                textarea.style.color = 'inherit';
                                textarea.style.padding = '0';
                                textarea.style.margin = '0';
                                textarea.style.width = '100%';
                                
                                // Replace text with textarea
                                textElement.replaceWith(textarea);
                                
                                // Focus and select text
                                textarea.focus();
                                textarea.select();
                                
                                // Add event listeners for save/cancel
                                const saveEdit = (e) => {
                                    e.preventDefault();
                                    const newText = textarea.value.trim();
                                    
                                    if (newText && newText !== originalText) {
                                        // Save to backend
                                        saveInlineEdit(currentMessageData.messageId, currentMessageData.projectId, newText);
                                    } else {
                                        // Cancel edit - restore original text
                                        cancelInlineEdit(textarea, originalText);
                                    }
                                };
                                
                                const cancelEdit = (e) => {
                                    if (e.key === 'Escape') {
                                        cancelInlineEdit(textarea, originalText);
                                    }
                                };
                                
                                // Save on Ctrl+Enter or blur
                                textarea.addEventListener('keydown', (e) => {
                                    if (e.key === 'Enter' && e.ctrlKey) {
                                        saveEdit(e);
                                    } else if (e.key === 'Escape') {
                                        cancelEdit(e);
                                    }
                                });
                                
                                // Save on blur (clicking outside)
                                textarea.addEventListener('blur', () => {
                                    setTimeout(() => {
                                        if (document.activeElement !== textarea) {
                                            const newText = textarea.value.trim();
                                            if (newText && newText !== originalText) {
                                                saveInlineEdit(currentMessageData.messageId, currentMessageData.projectId, newText);
                                            } else {
                                                cancelInlineEdit(textarea, originalText);
                                            }
                                        }
                                    }, 200);
                                });
                            }
                        }
                    }
                }
                hideContextMenu();
            });
        });

        // Clear all tracked projects when leaving page
        window.addEventListener('beforeunload', () => {
            activeProjectIds.clear();
        });
        
        // Get relative time text for a timestamp
        function getRelativeTime(timestamp) {
            const now = new Date();
            const messageTime = new Date(timestamp);
            const timeDiff = now - messageTime;
            
            let timeText;
            if (timeDiff < 60000) { // Less than 1 minute
                timeText = 'Just now';
            } else if (timeDiff < 3600000) { // Less than 1 hour
                const minutes = Math.floor(timeDiff / 60000);
                timeText = minutes === 1 ? '1 min ago' : `${minutes} mins ago`;
            } else if (timeDiff < 86400000) { // Less than 24 hours
                const hours = Math.floor(timeDiff / 3600000);
                timeText = hours === 1 ? '1 hour ago' : `${hours} hours ago`;
            } else {
                // Show actual date/time for older messages
                timeText = messageTime.toLocaleString('en-US', { 
                    month: 'short', 
                    day: 'numeric', 
                    year: 'numeric', 
                    hour: 'numeric', 
                    minute: '2-digit' 
                });
            }
            
            return timeText;
        }

        // Real-time timestamp update functionality
        function updateTimestamps() {
            document.querySelectorAll('.chat-message[data-timestamp]').forEach(message => {
                const timestamp = parseInt(message.dataset.timestamp);
                const timeText = getRelativeTime(timestamp);
                
                const timeElement = message.querySelector('.message-time');
                if (timeElement) {
                    timeElement.textContent = timeText;
                }
            });
        }
        
        // Update timestamps every 10 seconds for better consistency
        setInterval(updateTimestamps, 10000);
        
        // Update timestamps immediately when page loads
        document.addEventListener('DOMContentLoaded', updateTimestamps);
        
        // Also update timestamps when modals are opened
        document.querySelectorAll('.project-chat-modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', updateTimestamps);
        });

        // Dynamic chat screen adjustment
        function adjustChatForScreen() {
            const vh = window.innerHeight;
            const vw = window.innerWidth;
            
            // Adjust modal height based on screen size
            document.querySelectorAll('.project-chat-modal .modal-content').forEach(modal => {
                if (vw <= 576) { // Mobile
                    modal.style.height = '100vh';
                    modal.style.maxHeight = '100vh';
                } else if (vw <= 768) { // Tablet
                    modal.style.height = '90vh';
                    modal.style.maxHeight = '90vh';
                } else if (vw <= 1024) { // iPad
                    modal.style.height = '80vh';
                    modal.style.maxHeight = '80vh';
                } else { // Desktop
                    modal.style.height = '75vh';
                    modal.style.maxHeight = '75vh';
                }
            });
            
            // Adjust chat container height
            document.querySelectorAll('.chat-container').forEach(container => {
                const modalContent = container.closest('.modal-content');
                if (modalContent) {
                    const headerHeight = modalContent.querySelector('.modal-header')?.offsetHeight || 60;
                    const footerHeight = modalContent.querySelector('.modal-footer')?.offsetHeight || 80;
                    const statsHeight = modalContent.querySelector('.border-bottom')?.offsetHeight || 0;
                    
                    const availableHeight = vh - headerHeight - footerHeight - statsHeight - 40;
                    container.style.maxHeight = `${Math.max(200, availableHeight)}px`;
                }
            });
            
            // Adjust font sizes for very small screens
            if (vw <= 380) {
                document.querySelectorAll('.chat-bubble').forEach(bubble => {
                    bubble.style.fontSize = '0.8rem';
                    bubble.style.padding = '5px 8px';
                });
                document.querySelectorAll('.chat-avatar').forEach(avatar => {
                    avatar.style.width = '24px';
                    avatar.style.height = '24px';
                });
            }
        }
        
        // Initialize screen adjustment
        adjustChatForScreen();
        
        // Adjust on screen resize
        window.addEventListener('resize', adjustChatForScreen);
        
        // Adjust on orientation change
        window.addEventListener('orientationchange', () => {
            setTimeout(adjustChatForScreen, 100);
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
                    
                    // Adjust chat for screen after modal opens
                    setTimeout(adjustChatForScreen, 200);
                    
                    // Clear hash from URL without scrolling
                    history.replaceState(null, null, window.location.pathname);
                }
            }
        });
        
        // Adjust chat when modals are shown
        document.querySelectorAll('.project-chat-modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', () => {
                setTimeout(adjustChatForScreen, 100);
            });
            
            modal.addEventListener('hidden.bs.modal', () => {
                // Reset any custom adjustments
                document.querySelectorAll('.chat-bubble').forEach(bubble => {
                    bubble.style.fontSize = '';
                    bubble.style.padding = '';
                });
                document.querySelectorAll('.chat-avatar').forEach(avatar => {
                    avatar.style.width = '';
                    avatar.style.height = '';
                });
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
        
        /* Mobile Project Cards */
        @media (max-width: 576px) {
            .project-card {
                padding: 12px !important;
            }
            
            .project-card .d-flex {
                flex-direction: column !important;
                align-items: flex-start !important;
            }
            
            .project-card button {
                margin-top: 8px;
                align-self: stretch !important;
            }
            
            .project-card h5 {
                font-size: 0.95rem !important;
            }
            
            .project-card p {
                font-size: 0.85rem !important;
            }
            
            .project-card .small {
                font-size: 0.75rem !important;
            }
            
            .project-card .badge {
                font-size: 0.65rem !important;
                padding: 2px 6px !important;
            }
        }
        
        /* Tablet Project Cards */
        @media (min-width: 577px) and (max-width: 768px) {
            .project-card {
                padding: 16px !important;
            }
            
            .project-card h5 {
                font-size: 1rem !important;
            }
            
            .project-card p {
                font-size: 0.9rem !important;
            }
            
            .project-card .small {
                font-size: 0.8rem !important;
            }
        }
        
        /* iPad Project Cards */
        @media (min-width: 769px) and (max-width: 1024px) {
            .project-card {
                padding: 20px !important;
            }
            
            .project-card h5 {
                font-size: 1.1rem !important;
            }
            
            .project-card p {
                font-size: 0.95rem !important;
            }
        }
        
        /* WhatsApp Chat Styles */
        .whatsapp-chat-modal .modal-dialog {
            max-width: 800px;
            margin: 20px auto;
        }

        .whatsapp-chat-modal .modal-content {
            height: 90vh;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }

        .whatsapp-chat-modal .modal-header {
            border-radius: 0 !important;
        }

        .whatsapp-chat-modal .modal-body {
            flex: 1;
            padding: 0;
            overflow: hidden;
        }

        .whatsapp-chat-modal .modal-footer {
            border-radius: 0 !important;
        }

        /* WhatsApp Message Bubbles */
        .whatsapp-message {
            max-width: 75%;
        }

        .whatsapp-message.received {
            margin-right: auto;
        }

        .whatsapp-message.sent {
            margin-left: auto;
        }

        .message-bubble {
            position: relative;
            padding: 8px 12px;
            border-radius: 7.5px;
            max-width: 100%;
            word-wrap: break-word;
        }

        .whatsapp-message.received .message-bubble {
            background: #FFFFFF;
            color: #111B21;
            border-bottom-left-radius: 2px;
        }

        .whatsapp-message.sent .message-bubble {
            background: #DCF8C6;
            color: #111B21;
            border-bottom-right-radius: 2px;
        }

        .message-text {
            font-size: 15px;
            line-height: 20px;
            white-space: pre-wrap;
        }

        .message-time {
            font-size: 11px;
            color: #667781;
            margin-top: 4px;
            text-align: right;
        }

        .whatsapp-message.sent .message-time {
            color: #4FC3F7;
        }

        /* WhatsApp Attachments */
        .attachment-content {
            margin-bottom: 4px;
        }

        .attachment-image {
            display: block;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .attachment-image:hover {
            opacity: 0.9;
        }

        .file-preview {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 4px;
            min-width: 200px;
        }

        .whatsapp-message.sent .file-preview {
            background: rgba(255, 255, 255, 0.2);
        }

        /* WhatsApp Input Area */
        .whatsapp-input {
            border: 1px solid #E0E0E0 !important;
            transition: border-color 0.2s;
        }

        .whatsapp-input:focus {
            border-color: #008069 !important;
            box-shadow: none !important;
        }

        .whatsapp-input:not(:placeholder-shown) ~ .voice-record-btn {
            display: none !important;
        }

        .whatsapp-input:not(:placeholder-shown) ~ .send-btn {
            display: inline-block !important;
        }

        .whatsapp-input:placeholder-shown ~ .send-btn {
            display: none !important;
        }

        .whatsapp-input:placeholder-shown ~ .voice-record-btn {
            display: inline-block !important;
        }

        /* WhatsApp Header */
        .modal-header {
            border-bottom: 1px solid #00695C;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .whatsapp-chat-modal .modal-dialog {
                max-width: 100%;
                margin: 0;
                height: 100vh;
            }
            
            .whatsapp-chat-modal .modal-content {
                height: 100vh;
                max-height: 100vh;
                border-radius: 0 !important;
            }
            
            .whatsapp-message {
                max-width: 85%;
            }
        }

        /* Chat Modal Styles - Dynamic Height */
        .project-chat-modal .modal-dialog {
            max-width: 700px;
            margin: 20px auto;
        }
        
        /* Ensure loader is visible and container is hidden by default */
        .chat-loader {
            display: flex !important;
            align-items: center;
            justify-content: center;
            min-height: 300px;
        }
        
        .chat-loader.d-none {
            display: none !important;
        }
        
        .chat-container.d-none {
            display: none !important;
        }
        
        .project-chat-modal .modal-content {
            height: 600px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        /* Dynamic chat container */
        .chat-container {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            min-height: 300px;
            max-height: calc(85vh - 200px);
            background: #fafafa;
            position: relative;
        }
        
        /* Responsive chat adjustments */
        @media (max-height: 700px) {
            .project-chat-modal .modal-content {
                height: 90vh;
                max-height: 90vh;
            }
            .chat-container {
                max-height: calc(90vh - 180px);
            }
        }
        
        @media (max-height: 600px) {
            .project-chat-modal .modal-content {
                height: 95vh;
                max-height: 95vh;
            }
            .chat-container {
                max-height: calc(95vh - 160px);
            }
        }
        
        @media (max-height: 500px) {
            .project-chat-modal .modal-content {
                height: 98vh;
                max-height: 98vh;
            }
            .chat-container {
                max-height: calc(98vh - 140px);
            }
        }
        
        /* Mobile Styles (up to 576px) */
        @media (max-width: 576px) {
            .project-chat-modal .modal-dialog {
                max-width: 100%;
                margin: 0;
                height: 100vh;
                overflow: hidden;
            }
            .project-chat-modal .modal-content {
                height: 100vh;
                max-height: 100vh;
                border-radius: 0 !important;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            
            .modal-header {
                padding: 10px 12px !important;
                flex-shrink: 0;
                overflow: hidden;
                min-height: 60px;
            }
            
            .modal-header h5 {
                font-size: 0.95rem !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                line-height: 1.2;
            }
            
            .modal-header small {
                font-size: 0.7rem !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            .modal-body {
                padding: 8px 12px !important;
                flex: 1;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                min-height: 0;
            }
            
            .modal-footer {
                padding: 8px 12px !important;
                flex-shrink: 0;
                overflow: hidden;
                min-height: 60px;
            }
            
            .chat-container {
                flex: 1;
                overflow-y: auto;
                overflow-x: hidden;
                max-width: 100%;
                word-wrap: break-word;
                min-height: 200px;
                max-height: calc(100vh - 160px);
                padding: 4px 0;
            }
            
            .chat-message {
                max-width: 100%;
                overflow: hidden;
                margin-bottom: 8px !important;
            }
            
            .chat-message .d-flex {
                max-width: 100%;
                overflow: hidden;
                gap: 8px !important;
            }
            
            .chat-bubble {
                padding: 6px 10px !important;
                font-size: 0.85rem !important;
                max-width: calc(100% - 44px);
                word-wrap: break-word;
                overflow-wrap: break-word;
                line-height: 1.3;
            }
            
            .chat-avatar {
                width: 28px !important;
                height: 28px !important;
                flex-shrink: 0;
            }
            
            .chat-avatar span {
                font-size: 0.65rem !important;
            }
            
            .message-time {
                font-size: 0.55rem !important;
                white-space: nowrap;
            }
            
            .chat-input {
                font-size: 0.85rem !important;
                padding: 6px 10px !important;
                max-width: 100%;
                box-sizing: border-box;
                min-height: 36px;
                border-radius: 18px !important;
            }
            
            .send-btn {
                padding: 6px 10px !important;
                flex-shrink: 0;
                min-height: 36px;
                border-radius: 18px !important;
            }
            
            .input-group {
                max-width: 100%;
                overflow: hidden;
                min-height: 36px;
            }
            
            /* Mobile chat optimizations */
            .chat-container::-webkit-scrollbar {
                width: 4px;
            }
            
            .chat-container::-webkit-scrollbar-thumb {
                background: #d1d5db;
                border-radius: 2px;
            }
        }
        
        /* Tablet Styles (577px to 768px) */
        @media (min-width: 577px) and (max-width: 768px) {
            .project-chat-modal .modal-dialog {
                max-width: 95%;
                margin: 20px auto;
                overflow: hidden;
            }
            .project-chat-modal .modal-content {
                height: 85vh;
                max-height: 85vh;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            
            .modal-header {
                padding: 16px 20px !important;
                flex-shrink: 0;
                overflow: hidden;
            }
            
            .modal-body {
                padding: 16px 20px !important;
                flex: 1;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            
            .modal-footer {
                padding: 16px 20px !important;
                flex-shrink: 0;
                overflow: hidden;
            }
            
            .chat-container {
                flex: 1;
                overflow-y: auto;
                overflow-x: hidden;
                max-width: 100%;
                word-wrap: break-word;
            }
            
            .chat-message {
                max-width: 100%;
                overflow: hidden;
            }
            
            .chat-bubble {
                padding: 10px 14px !important;
                font-size: 0.95rem !important;
                max-width: calc(100% - 52px);
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            
            .chat-avatar {
                width: 36px !important;
                height: 36px !important;
                flex-shrink: 0;
            }
            
            .chat-input {
                font-size: 0.95rem !important;
                padding: 10px 14px !important;
                max-width: 100%;
                box-sizing: border-box;
            }
        }
        
        /* iPad Styles (769px to 1024px) */
        @media (min-width: 769px) and (max-width: 1024px) {
            .project-chat-modal .modal-dialog {
                max-width: 90%;
                margin: 30px auto;
                overflow: hidden;
            }
            .project-chat-modal .modal-content {
                height: 80vh;
                max-height: 80vh;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            
            .modal-header {
                padding: 20px 24px !important;
                flex-shrink: 0;
                overflow: hidden;
            }
            
            .modal-body {
                padding: 20px 24px !important;
                flex: 1;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            
            .modal-footer {
                padding: 20px 24px !important;
                flex-shrink: 0;
                overflow: hidden;
            }
            
            .chat-container {
                flex: 1;
                overflow-y: auto;
                overflow-x: hidden;
                max-width: 100%;
                word-wrap: break-word;
            }
            
            .chat-message {
                max-width: 100%;
                overflow: hidden;
            }
            
            .chat-bubble {
                padding: 12px 16px !important;
                font-size: 1rem !important;
                max-width: calc(100% - 56px);
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            
            .chat-avatar {
                width: 40px !important;
                height: 40px !important;
                flex-shrink: 0;
            }
            
            .chat-input {
                font-size: 1rem !important;
                padding: 12px 16px !important;
                max-width: 100%;
                box-sizing: border-box;
            }
        }
        
        /* Large Desktop Styles (1025px and up) */
        @media (min-width: 1025px) {
            .project-chat-modal .modal-dialog {
                max-width: 800px;
                margin: 40px auto;
            }
            .project-chat-modal .modal-content {
                height: 75vh;
                max-height: 75vh;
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
        
        /* Remove background from chat images */
        .attachment-message img {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            outline: none !important;
        }
        
        .chat-bubble img {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            outline: none !important;
        }
        
        /* Target all images in chat containers */
        .chat-container img,
        .chat-message img,
        .modal-body img {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            outline: none !important;
        }
        
        /* Remove any background from image containers */
        .attachment-message {
            background: transparent !important;
        }
    </style>
    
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
    
        
    <!-- Edit Message Modal -->
    <div class="modal fade" id="editMessageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea id="editMessageText" class="form-control" rows="3" placeholder="Edit your message..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveEditedMessage()">Save</button>
                </div>
            </div>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
