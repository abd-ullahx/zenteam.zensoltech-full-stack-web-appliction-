/**
 * Employee Panel JavaScript
 * All employee-specific functionality consolidated
 */

// Global helper: Hide context menu
function hideContextMenu() {
    const contextMenu = document.getElementById('messageContextMenu');
    if (contextMenu) {
        contextMenu.classList.add('d-none');
        contextMenu.style.display = 'none';
    }
    document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
        menu.classList.remove('show');
    });
}
window.hideContextMenu = hideContextMenu;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all employee components
    initProjects();
    initProfileEdit();
    initChatSystem();
    initSearch();
    
    // Initialize Dashboard Charts (if chart data exists)
    initDashboardCharts();
    
    // Initialize Notifications for Employee Panel
    if (document.getElementById('notificationDropdown')) {
        const employeeNotificationRoutes = {
            'leave': '/employee/my-leaves',
            'attendance': '/employee/attendance-summary',
            'manual_attendance': '/employee/manual-attendance',
            'interview': '/employee/view-tracking',
            'application': '/employee/view-tracking',
            'candidate': '/employee/view-tracking',
            'task': '/employee/my-tasks',
            'offer': '/employee/offer-letter',
            'default': '/employee/notifications/view'
        };
        
        const employeeApiEndpoints = {
            list: '/employee/notifications/all',
            markAsRead: '/employee/notifications/{notification}/mark-as-read',
            markAllAsRead: '/employee/notifications/mark-all-as-read'
        };
        
        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: employeeNotificationRoutes,
            apiEndpoints: employeeApiEndpoints
        });
    }
});

/* ============================================
   PROJECTS PAGE
   ============================================ */
function initProjects() {
    // Chat functionality for projects
    document.querySelectorAll('.chat-input').forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                const projectId = this.dataset.projectId;
                sendChatMessage(projectId, this.value);
            }
        });
    });
}

function sendChatMessage(projectId, message) {
    if (!message.trim()) return;
    
    // Add message to UI
    const chatBody = document.getElementById(`chatBody${projectId}`);
    if (chatBody) {
        const messageHtml = `
            <div class="chat-message sent">
                <div class="message-content">
                    <p>${escapeHtml(message)}</p>
                    <small class="text-muted">Just now</small>
                </div>
            </div>
        `;
        chatBody.insertAdjacentHTML('beforeend', messageHtml);
        chatBody.scrollTop = chatBody.scrollHeight;
    }
    
    // Clear input
    const input = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
    if (input) input.value = '';
}

/* ============================================
   PROFILE EDIT (VIEW DETAILS PAGE)
   ============================================ */
function initProfileEdit() {
    const editBtn = document.getElementById('editProfileBtn');
    const cancelBtn = document.getElementById('cancelEditBtn');
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    
    if (editBtn && viewMode && editMode) {
        editBtn.addEventListener('click', function() {
            viewMode.style.display = 'none';
            editMode.style.display = 'block';
        });
    }
    
    if (cancelBtn && viewMode && editMode) {
        cancelBtn.addEventListener('click', function() {
            editMode.style.display = 'none';
            viewMode.style.display = 'block';
        });
    }
    
    // AJAX form submission
    const profileForm = document.getElementById('profileEditForm');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileSubmit);
    }
}

async function handleProfileSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showSuccessMessage('Profile updated successfully!');
            // Switch back to view mode
            document.getElementById('editMode').style.display = 'none';
            document.getElementById('viewMode').style.display = 'block';
            // Reload to show updated data
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showErrorMessage(result.message || 'Failed to update profile');
        }
    } catch (error) {
        showErrorMessage('An error occurred. Please try again.');
    }
}

/* ============================================
   NOTIFICATIONS
   ============================================ */
function initNotifications() {
    // Mark as read functionality
    document.querySelectorAll('.mark-as-read').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const notificationId = this.dataset.notificationId;
            markNotificationAsRead(notificationId);
        });
    });
}

async function markNotificationAsRead(notificationId) {
    try {
        const response = await fetch(`/notifications/${notificationId}/mark-as-read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            }
        });
        
        if (response.ok) {
            const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notification) {
                notification.classList.remove('unread');
                notification.classList.add('read');
            }
        }
    } catch (error) {
        // Error marking notification as read
    }
}

/* ============================================
   CHAT SYSTEM
   ============================================ */
function initChatSystem() {
    // Auto-resize textareas
    document.querySelectorAll('textarea.auto-resize').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
    
    // Mobile keyboard handling - scroll to bottom when focusing input
    document.querySelectorAll('.chat-input').forEach(input => {
        input.addEventListener('focus', function() {
            handleKeyboardOpen(this);
        });
        
        // Handle keyboard close on blur
        input.addEventListener('blur', function() {
            // Small delay to let keyboard close
            setTimeout(() => {
                handleKeyboardClose();
            }, 100);
        });
    });
    
    // Android keyboard handling via visualViewport
    if ('visualViewport' in window) {
        window.visualViewport.addEventListener('resize', function() {
            const activeModal = document.querySelector('.project-chat-modal.show');
            if (activeModal) {
                const modalContent = activeModal.querySelector('.modal-content');
                const chatContainer = activeModal.querySelector('.chat-container');
                const focusedInput = activeModal.querySelector('.chat-input:focus');
                const modalDialog = activeModal.querySelector('.modal-dialog');
                
                // Adjust modal height to match visible viewport (excluding keyboard)
                if (modalContent && window.visualViewport) {
                    const vh = window.visualViewport.height;
                    modalContent.style.height = vh + 'px';
                    modalContent.style.maxHeight = vh + 'px';
                }

                // Keep the whole modal aligned with the visual viewport (iOS/Android address bar + keyboard)
                if (window.visualViewport) {
                    const vv = window.visualViewport;
                    const topOffset = Math.max(0, vv.offsetTop || 0);

                    activeModal.style.top = topOffset + 'px';
                    activeModal.style.height = vv.height + 'px';
                    if (modalDialog) {
                        modalDialog.style.top = '0px';
                        modalDialog.style.height = '100%';
                    }
                }
                
                // Scroll chat to bottom when keyboard resizes viewport
                if (chatContainer && focusedInput) {
                    setTimeout(() => {
                        chatContainer.scrollTop = chatContainer.scrollHeight;
                    }, 100);
                }
            }
        });
        
        // Also handle on initial keyboard show
        window.addEventListener('resize', function() {
            const activeModal = document.querySelector('.project-chat-modal.show');
            const chatContainer = activeModal?.querySelector('.chat-container');
            const focusedInput = activeModal?.querySelector('.chat-input:focus');
            if (activeModal && chatContainer && focusedInput) {
                setTimeout(() => {
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }, 100);
            }
        });
    }
}

function handleKeyboardOpen(input) {
    const projectId = input.dataset.projectId;
    const chatContainer = document.getElementById(`chatContainer${projectId}`);
    const modalContent = input.closest('.modal-content');
    const activeModal = input.closest('.project-chat-modal');
    
    // iOS keyboard handling - shrink modal to visible area
    if (modalContent && window.visualViewport) {
        const vv = window.visualViewport;
        const visibleHeight = vv.height;
        modalContent.style.height = visibleHeight + 'px';
        modalContent.style.maxHeight = visibleHeight + 'px';
    }

    if (activeModal && window.visualViewport) {
        const vv = window.visualViewport;
        const topOffset = Math.max(0, vv.offsetTop || 0);

        activeModal.style.top = topOffset + 'px';
        activeModal.style.height = vv.height + 'px';
    }
    
    // Small delay to let keyboard open
    setTimeout(() => {
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    }, 300);
}

// Handle keyboard close - restore full height
function handleKeyboardClose() {
    const activeModal = document.querySelector('.project-chat-modal.show');
    if (activeModal) {
        const modalContent = activeModal.querySelector('.modal-content');
        if (modalContent) {
            // Restore full height
            modalContent.style.height = '';
            modalContent.style.maxHeight = '';
        }

        // Restore modal positioning/height so it doesn't stay half-cut after keyboard closes
        activeModal.style.top = '';
        activeModal.style.height = '';
    }
}

/* ============================================
   SEARCH
   ============================================ */
function initSearch() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.closest('form')?.submit();
            }
        });
    }
}

/* ============================================
   DASHBOARD CHARTS
   ============================================ */
function initDashboardCharts() {
    // Check if chart data exists (passed from PHP)
    if (!window.employeeAttendanceLabels) return;
    
    // 1. Attendance Chart (Bar)
    const attendanceCtx = document.getElementById('attendanceChart');
    if (attendanceCtx) {
        new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: window.employeeAttendanceLabels,
                datasets: [
                    {
                        label: 'Present Days',
                        data: window.employeeAttendancePresent,
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Absent Days',
                        data: window.employeeAttendanceAbsent,
                        backgroundColor: 'rgba(239, 68, 68, 0.8)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }
    
    // 2. Task Distribution Chart (Doughnut)
    const taskCtx = document.getElementById('taskChart');
    if (taskCtx && window.employeeTasksData) {
        new Chart(taskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Pending'],
                datasets: [{
                    data: window.employeeTasksData,
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(245, 158, 11, 0.8)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                cutout: '60%'
            }
        });
    }
    
    // 3. Leave Balance Chart (Bar)
    const leaveCtx = document.getElementById('leaveChart');
    if (leaveCtx && window.employeeLeaveLabels) {
        new Chart(leaveCtx, {
            type: 'bar',
            data: {
                labels: window.employeeLeaveLabels,
                datasets: [
                    {
                        label: 'Available',
                        data: window.employeeLeaveAvailable,
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderRadius: 4
                    },
                    {
                        label: 'Used',
                        data: window.employeeLeaveUsed,
                        backgroundColor: 'rgba(239, 68, 68, 0.8)',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
    
    // 4. Weekly Hours Chart (Bar)
    const hoursCtx = document.getElementById('hoursChart');
    if (hoursCtx && window.employeeWeeklyHoursLabels) {
        new Chart(hoursCtx, {
            type: 'bar',
            data: {
                labels: window.employeeWeeklyHoursLabels,
                datasets: [{
                    label: 'Hours Worked',
                    data: window.employeeWeeklyHoursData,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, max: 12 }
                }
            }
        });
    }
}

/* ============================================
   UTILITY FUNCTIONS
   ============================================ */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showSuccessMessage(message) {
    showToast(message, 'success');
}

function showErrorMessage(message) {
    showToast(message, 'error');
}

function showToast(message, type = 'info') {
    // Check if global uiManager exists
    if (window.uiManager && window.uiManager.showToast) {
        window.uiManager.showToast(message, type);
        return;
    }
    
    // Create custom toast
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Global function for onclick handlers
window.openCandidateModal = function(index) {
    const modal = new bootstrap.Modal(document.getElementById('candidateModal'));
    modal.show();
};

window.updateStatus = function(currentStatus, newStatus) {
    showToast(`Candidate has been ${newStatus === 'shortlisted' ? 'shortlisted' : 'rejected'} successfully!`, 'success');
};

window.viewDocument = function(type, candidateName) {
    showToast(`Viewing ${type} for ${candidateName}`, 'info');
};

window.downloadDocument = function(type) {
    showToast(`Downloading ${type}...`, 'info');
};

window.viewCoverLetter = function(candidateName) {
    showToast(`Viewing cover letter for ${candidateName}`, 'info');
};

window.scheduleInterview = function() {
    showToast('Interview scheduling feature coming soon!', 'info');
};

window.sendEmail = function() {
    showToast('Email feature coming soon!', 'info');
};

window.updateStatusFromSelect = function(value) {
    // Status selection handled by the calling component
};

window.saveStatus = function() {
    showToast('Status updated successfully!', 'success');
};

/* ============================================
   PROJECTS CHAT SYSTEM (Real-time with Laravel Reverb)
   ============================================ */

// Store active project IDs for WebSocket tracking (global singleton)
if (typeof window.activeProjectIds === 'undefined') {
    window.activeProjectIds = new Set();
}

// Current user ID (set from blade template)
if (typeof window.currentUserId === 'undefined') {
    window.currentUserId = null;
}

// Initialize Laravel Echo with Reverb
function initProjectChat() {
    if (typeof window.authenticatedUserId !== 'undefined') {
        window.currentUserId = window.authenticatedUserId;
    }
    
    // Check if required libraries are loaded
    if (typeof Pusher === 'undefined') {
        return;
    }
    
    // Check if Echo is already initialized (has connector property)
    if (typeof window.Echo !== 'undefined' && window.Echo.connector) {
        return;
    }
    
    // The Echo library from CDN exposes itself as window.Echo or global Echo
    let EchoClass = null;
    if (typeof Echo !== 'undefined' && typeof Echo === 'function') {
        EchoClass = Echo;
    } else if (typeof window.Echo !== 'undefined' && typeof window.Echo === 'function') {
        EchoClass = window.Echo;
    } else {
        return;
    }
    
    window.Pusher = Pusher;
    try {
        const wsHost = window.location.hostname;
        const wsPort = 8080;
        
        window.Echo = new EchoClass({
            broadcaster: 'pusher',
            key: window.reverbAppKey || 'local',
            cluster: 'mt1',
            wsHost: wsHost,
            wsPort: wsPort,
            wssPort: wsPort,
            forceTLS: false,
            disableStats: true,
            enabledTransports: ['ws', 'wss']
        });
        
        window.Echo.connector.pusher.connection.bind('connected', () => {
            // WebSocket connected
        });
        
        window.Echo.connector.pusher.connection.bind('disconnected', () => {
            // WebSocket disconnected
        });
        
        window.Echo.connector.pusher.connection.bind('error', (err) => {
            // WebSocket connection error
        });
        
        // Listen for project updates on the 'projects' channel
        window.Echo.channel('projects')
            .listen('.project.updated', (e) => {
                handleWebSocketMessage(e);
            });
    } catch (e) {
        // Echo initialization failed
    }
}

function handleWebSocketMessage(e) {
    if (!e || !e.message) {
        window.activeProjectIds.forEach(projectId => loadMessages(projectId, true));
        return;
    }
    
    // Normalize attachment ID for edits too
    if (e.message.type === 'attachment' && !String(e.message.id).startsWith('att-')) {
        e.message.id = 'att-' + e.message.id;
    }
    
    // Handle message edits
    if (e.message.edited) {
        window.activeProjectIds.forEach(projectId => {
            const messageElement = document.querySelector(`#chatContainer${projectId} [data-message-id="${e.message.id}"]`);
            if (messageElement) {
                const textElement = messageElement.querySelector('.chat-bubble p');
                if (textElement) textElement.textContent = e.message.message;
                
                const headerElement = messageElement.querySelector('.d-flex.justify-content-between');
                if (headerElement) {
                    const existingEdited = headerElement.querySelector('.text-muted');
                    if (existingEdited) existingEdited.remove();
                    
                    const editedIndicator = document.createElement('small');
                    editedIndicator.className = 'text-muted ms-1';
                    editedIndicator.style.fontSize = '0.6rem';
                    editedIndicator.textContent = '(edited)';
                    headerElement.appendChild(editedIndicator);
                }
            }
        });
        return;
    }
    
    // Normalize attachment ID for deletions too
    if (e.message.type === 'attachment' && !String(e.message.id).startsWith('att-')) {
        e.message.id = 'att-' + e.message.id;
    }
    
    // Handle message deletions - search ALL chat containers
    if (e.message.deleted) {
        // Search in ALL chat containers, not just active ones
        document.querySelectorAll('.chat-container').forEach(chatContainer => {
            const messageElement = chatContainer.querySelector(`[data-message-id="${e.message.id}"]`);
            if (messageElement) {
                const chatMessageContainer = messageElement.closest('.chat-message');
                if (chatMessageContainer) {
                    chatMessageContainer.remove();
                } else {
                    messageElement.remove();
                }
            }
        });
        return;
    }
    
    // Normalize attachment ID with prefix to avoid collision with message IDs
    if (e.message.type === 'attachment' && !String(e.message.id).startsWith('att-')) {
        e.message.id = 'att-' + e.message.id;
    }
    
    // Check if message already exists (avoid duplicates from optimistic update)
    const existingMsg = document.querySelector(`[data-message-id="${e.message.id}"]`);
    if (existingMsg) {
        return; // Already displayed, skip
    }
    
    // For attachments from other users, show them normally
    if (e.message.type === 'attachment' && e.message.user_id != window.currentUserId) {
        
        // Ensure project_id is set on the message for proper URL generation
        if (e.message.attachment && !e.message.attachment.project_id && e.message.project_id) {
            e.message.attachment.project_id = e.message.project_id;
        }
        
        window.activeProjectIds.forEach(projectId => {
            const chatContainer = document.getElementById(`chatContainer${projectId}`);
            const chatLoader = document.getElementById(`chatLoader${projectId}`);
            
            if (chatContainer) {
                if (chatLoader) chatLoader.classList.add('d-none');
                chatContainer.classList.remove('d-none');
                appendMessageToChat(chatContainer, e.message);
            }
        });
        return;
    }
    
    // Handle messages from current user (update optimistic updates with real IDs)
    if (e.message.user_id == window.currentUserId) {
        // For attachments: find the optimistic attachment and replace with real one
        if (e.message.type === 'attachment') {
            // Find any uploading attachment messages from current user
            const uploadingMsgs = document.querySelectorAll('.chat-message-me .attachment-message.uploading');
            if (uploadingMsgs.length > 0) {
                // Remove the uploading message and add the real one
                for (const uploadingMsg of uploadingMsgs) {
                    const chatMessageContainer = uploadingMsg.closest('.chat-message');
                    if (chatMessageContainer) {
                        chatMessageContainer.remove();
                    }
                }
                // Don't return here - let it fall through to add the real attachment
            } else {
                // Check if already exists (from loadMessages)
                const existing = document.querySelector(`[data-message-id="${e.message.id}"]`);
                if (existing) {
                    return;
                }
            }
            // Mark as own message so it shows on right side
            e.message.is_me = true;
            // Ensure project_id is set on attachment for download URL
            if (e.message.attachment && !e.message.attachment.project_id) {
                e.message.attachment.project_id = e.message.project_id;
            }
        } else {
            // For text messages, check if we recently sent a message with same content
            const recentMsgs = document.querySelectorAll('.chat-message-me');
            for (const msg of recentMsgs) {
                const timeElement = msg.querySelector('.message-time');
                const textElement = msg.querySelector('.chat-bubble p');
                if (textElement && textElement.textContent.trim() === e.message.message?.trim()) {
                    // Same content, probably duplicate - update ID and skip
                    msg.setAttribute('data-message-id', e.message.id);
                    return;
                }
            }
            return; // Skip own text messages
        }
    }
    
    // Final fallback - add message if not handled above
    // Only set is_me to false if not already set (for other users' messages)
    if (e.message.is_me === undefined) {
        e.message.is_me = false;
    }
    
    window.activeProjectIds.forEach(projectId => {
        const chatContainer = document.getElementById(`chatContainer${projectId}`);
        const chatLoader = document.getElementById(`chatLoader${projectId}`);
        
        if (chatContainer) {
            if (chatLoader) chatLoader.classList.add('d-none');
            chatContainer.classList.remove('d-none');
            appendMessageToChat(chatContainer, e.message);
        }
    });
}

// Load messages for a project
async function loadMessages(projectId, silentMode = false) {
    const chatContainer = document.getElementById(`chatContainer${projectId}`);
    const chatLoader = document.getElementById(`chatLoader${projectId}`);
    
    if (!silentMode) {
        if (chatLoader) chatLoader.classList.remove('d-none');
        if (chatContainer) chatContainer.classList.add('d-none');
    }
    
    try {
        const response = await fetch(`/employee/projects/${projectId}/updates`);
        if (!response.ok) throw new Error(`HTTP ${response.status}: Failed to load messages`);
        
        const messages = await response.json();
        
        if (!silentMode) {
            if (chatLoader) chatLoader.classList.add('d-none');
            if (chatContainer) chatContainer.classList.remove('d-none');
        }
        
        if (!messages || messages.length === 0) {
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
        
        chatContainer.innerHTML = '';
        messages.forEach(msg => {
            if (msg.type === 'attachment') {
                // Attachment from server
            }
            appendMessageToChat(chatContainer, msg);
        });
        
        if (!silentMode) chatContainer.scrollTop = chatContainer.scrollHeight;
        
    } catch (error) {
        // Failed to load messages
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

// Append a single message to chat container
function appendMessageToChat(chatContainer, msg) {
    const existingMsg = chatContainer.querySelector(`[data-message-id="${msg.id}"]`);
    if (existingMsg) {
        return;
    }
    
    // Extract projectId from chatContainer ID (chatContainer${projectId})
    const projectId = chatContainer.id.replace('chatContainer', '');
    msg.project_id = msg.project_id || projectId;
    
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
                                ${msg.is_me ? getMessageActionsHtml(msg) : ''}
                            </div>
                        </div>
                        ${isAttachment ? getAttachmentHtml(msg) : `<p class="mb-0" style="font-size: 0.9rem; line-height: 1.5; white-space: pre-wrap;">${msg.message}</p>`}
                    </div>
                </div>
            </div>
        </div>
    `;
    
    chatContainer.insertAdjacentHTML('beforeend', messageHtml);
    
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

function getMessageActionsHtml(msg) {
    // Simple 3-dots icon without any actions
    return '';
}

function getAttachmentHtml(msg) {
    // Validate attachment data exists
    if (!msg.attachment) {
        return `<div class="attachment-message"><span class="text-danger">Error: Attachment data missing</span></div>`;
    }
    
    // Get project_id from attachment or fall back to msg.project_id
    const projectId = msg.attachment.project_id || msg.project_id;
    if (!projectId) {
        return `<div class="attachment-message"><span class="text-danger">Error: Project ID missing</span></div>`;
    }
    
    // Validate attachment ID
    if (!msg.attachment.id || msg.attachment.id === 'undefined' || msg.attachment.id === 'null') {
        return `<div class="attachment-message"><span class="text-danger">Error: Invalid attachment ID</span></div>`;
    }
    
    // Handle uploading state
    if (msg.uploading) {
        return `
            <div class="attachment-message uploading">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="spinner-border spinner-border-sm" role="status">
                        <span class="visually-hidden">Uploading...</span>
                    </div>
                    <span>Uploading ${msg.attachment.original_filename || 'file'}...</span>
                </div>
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
        `;
    }
    
    const downloadUrl = `/employee/projects/${projectId}/attachments/${msg.attachment.id}/download`;
    const fileName = msg.attachment.original_filename || 'unknown_file';
    const mimeType = msg.attachment.mime_type || 'application/octet-stream';
    
    // For images, try to load with error handling
    if (isImage(mimeType)) {
        return `
            <div class="attachment-message">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-${getFileIcon(mimeType)}"></i>
                    <span>Shared a file</span>
                </div>
                <div style="position: relative;">
                    <img src="${downloadUrl}" class="img-fluid rounded" style="max-height: 200px; max-width: 100%; cursor: pointer;" alt="${fileName}" onerror="this.onerror=null; this.style.display='none'; this.parentElement.querySelector('.image-placeholder').style.display='block';" onclick="showImagePreview('${fileName}', '${downloadUrl}', ${msg.attachment.id})">
                    <div class="image-placeholder" style="display: none; padding: 20px; border: 2px dashed #ccc; border-radius: 8px; text-align: center; background: #f8f9fa;">
                        <i class="fas fa-image text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mb-2 mt-2">Image not available</p>
                        <small class="text-muted">${fileName}</small>
                    </div>
                </div>
                <div class="mt-2">
                    <a href="#" class="text-decoration-none d-flex align-items-center gap-2 ${msg.is_me ? 'text-white' : 'text-primary'}" onclick="downloadInline('${downloadUrl}', '${fileName}'); return false;">
                        <i class="fas fa-download"></i>
                        <span>${fileName}</span>
                        <small>(${formatFileSize(msg.attachment.file_size || 0)})</small>
                    </a>
                </div>
            </div>
        `;
    }
    
    // For non-image files
    return `
        <div class="attachment-message">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fas fa-${getFileIcon(mimeType)}"></i>
                <span>Shared a file</span>
            </div>
            <a href="#" class="text-decoration-none d-flex align-items-center gap-2 ${msg.is_me ? 'text-white' : 'text-primary'}" onclick="downloadInline('${downloadUrl}', '${fileName}'); return false;">
                <i class="fas fa-download"></i>
                <span>${fileName}</span>
                <small>(${formatFileSize(msg.attachment.file_size || 0)})</small>
            </a>
        </div>
    `;
}

// Message actions removed - simplified chat interface

// Send message
async function sendMessage(projectId, message) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const chatContainer = document.getElementById(`chatContainer${projectId}`);
    
    // Get current user info for optimistic update
    const currentUserName = document.querySelector('.user-name')?.textContent || 'You';
    const currentUserInitials = currentUserName.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
    const currentUserColor = ['#1E40AF', '#9333EA', '#059669', '#DC2626', '#D97706', '#2563EB'][window.currentUserId % 6];
    const tempMessageId = 'temp-' + Date.now();
    const currentTimestamp = Date.now();
    
    // Create optimistic message object
    const optimisticMessage = {
        id: tempMessageId,
        message: message,
        user_id: window.currentUserId,
        user_name: currentUserName,
        user_initials: currentUserInitials,
        user_color: currentUserColor,
        is_me: true,
        timestamp: currentTimestamp,
        edited: false,
        type: 'text'
    };
    
    // Add message to UI immediately (optimistic update)
    if (chatContainer) {
        // Remove "no messages" placeholder if exists
        const placeholder = chatContainer.querySelector('.text-center.text-muted');
        if (placeholder) placeholder.remove();
        
        appendMessageToChat(chatContainer, optimisticMessage);
    }
    
    const messageData = { message: message, project_id: projectId };
    
    fetch(`/employee/projects/${projectId}/updates`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(messageData)
    })
    .then(response => response.json())
    .then(data => {
        // Server returns 'update' not 'message'
        const messageData = data.update || data.message;
        if (data.success && messageData) {
            // Replace temp message with real message from server
            const tempElement = chatContainer?.querySelector(`[data-message-id="${tempMessageId}"]`);
            if (tempElement) {
                tempElement.setAttribute('data-message-id', messageData.id);
                
                // Update data-msg attributes on all dropdown items with new ID
                const newDataMsg = encodeURIComponent(JSON.stringify({
                    messageId: messageData.id,
                    projectId: projectId,
                    isOwnMessage: true,
                    attachmentId: null
                }));
                tempElement.querySelectorAll('.dropdown-menu a[data-msg]').forEach(link => {
                    link.setAttribute('data-msg', newDataMsg);
                });
            }
        } else {
            showToast('Failed to send message', 'error');
            // Remove temp message on failure
            const tempElement = chatContainer?.querySelector(`[data-message-id="${tempMessageId}"]`);
            if (tempElement) tempElement.remove();
        }
    })
    .catch(error => {
        showToast('Error sending message', 'error');
        // Remove temp message on error
        const tempElement = chatContainer?.querySelector(`[data-message-id="${tempMessageId}"]`);
        if (tempElement) tempElement.remove();
    });
    
    // Clear input and keep focus for mobile keyboard
    const inputField = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
    if (inputField) {
        inputField.value = '';
        inputField.style.height = 'auto';
        
        // Keep focus on mobile to prevent keyboard from hiding
        if (window.innerWidth <= 768) {
            setTimeout(() => {
                inputField.focus();
            }, 100);
        }
    }
}

// Upload attachments
async function uploadAttachments(projectId, files) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const chatContainer = document.getElementById(`chatContainer${projectId}`);
    
    // Get current user info for optimistic update
    const currentUserName = document.querySelector('.user-name')?.textContent || 'You';
    const currentUserInitials = currentUserName.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
    const currentUserColor = ['#1E40AF', '#9333EA', '#059669', '#DC2626', '#D97706', '#2563EB'][window.currentUserId % 6];
    const currentTimestamp = Date.now();
    
    // Convert FileList to Array for compatibility
    const filesArray = Array.from(files);
    const tempAttachmentIds = [];
    
    // Create optimistic attachment messages for each file
    filesArray.forEach((file, index) => {
        const tempId = 'temp-attachment-' + Date.now() + '-' + index;
        tempAttachmentIds.push(tempId);
        
        const optimisticAttachment = {
            id: tempId,
            type: 'attachment',
            user_id: window.currentUserId,
            message: `Sharing ${file.name}...`,
            attachment: {
                id: tempId,
                original_filename: file.name,
                file_size: file.size,
                mime_type: file.type,
                project_id: projectId
            },
            user_name: currentUserName,
            user_initials: currentUserInitials,
            user_color: currentUserColor,
            is_me: true,
            timestamp: currentTimestamp + index, // Slightly different timestamps for ordering
            uploading: true // Flag to show uploading state
        };
        
        // Add optimistic attachment to UI immediately
        if (chatContainer) {
            const placeholder = chatContainer.querySelector('.text-center.text-muted');
            if (placeholder) placeholder.remove();
            
            appendMessageToChat(chatContainer, optimisticAttachment);
        }
    });
    
    const formData = new FormData();
    filesArray.forEach((file, index) => formData.append(`files[${index}]`, file));
    
    try {
        const response = await fetch(`/employee/projects/${projectId}/attachments`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        });
        
        // Get response text first to debug
        const responseText = await response.text();
        
        // Try to parse JSON
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (parseError) {
            throw new Error('Server returned invalid response. Check server logs.');
        }
        
        // Check for server-side errors
        if (!response.ok || result.error) {
            throw new Error(result.error || `HTTP ${response.status}: Upload failed`);
        }
        
        if (result.attachments && result.attachments.length > 0) {
            result.attachments.forEach((att, i) => {
                // Check if attachment with prefixed ID already exists (from WebSocket)
                const prefixedId = 'att-' + att.id;
                const existingAtt = chatContainer?.querySelector(`[data-message-id="${prefixedId}"]`);
            });
            
            // Remove optimistic attachments immediately
            tempAttachmentIds.forEach(tempId => {
                const tempElement = chatContainer?.querySelector(`[data-message-id="${tempId}"]`);
                if (tempElement) {
                    tempElement.remove();
                }
            });
            
            // After upload, just scroll to show new attachment
            // Don't reload all messages as WebSocket already added the new one
            setTimeout(() => {
                const chatContainer = document.getElementById(`chatContainer${projectId}`);
                if (chatContainer) {
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }
            }, 500);
            
            // Keep focus on mobile to prevent keyboard from hiding
            const inputField = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
            if (inputField && window.innerWidth <= 768) {
                setTimeout(() => {
                    inputField.focus();
                }, 100);
            }
        } else {
            // No attachments were actually uploaded, remove all optimistic messages
            tempAttachmentIds.forEach(tempId => {
                const tempElement = chatContainer?.querySelector(`[data-message-id="${tempId}"]`);
                if (tempElement) tempElement.remove();
            });
            showToast('No files were uploaded. Please check file size (max 10MB) and type.', 'warning');
        }
    } catch (error) {
        showToast('Upload failed: ' + (error.message || 'Unknown error'), 'error');
        
        // Remove optimistic attachments on error
        tempAttachmentIds.forEach(tempId => {
            const tempElement = chatContainer?.querySelector(`[data-message-id="${tempId}"]`);
            if (tempElement) tempElement.remove();
        });
    }
}

// Helper functions
function getFileIcon(mimeType) {
    if (!mimeType) return 'file';
    if (mimeType.startsWith('image/')) return 'file-image';
    if (mimeType.includes('pdf')) return 'file-pdf';
    if (mimeType.includes('word') || mimeType.includes('document')) return 'file-word';
    if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'file-excel';
    if (mimeType.includes('text')) return 'file-alt';
    if (mimeType.includes('zip') || mimeType.includes('rar')) return 'file-archive';
    return 'file';
}

function isImage(mimeType) {
    return mimeType && mimeType.startsWith('image/');
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function getRelativeTime(timestamp) {
    const now = new Date();
    const messageTime = new Date(timestamp);
    const timeDiff = now - messageTime;
    
    if (timeDiff < 60000) return 'Just now';
    if (timeDiff < 3600000) {
        const minutes = Math.floor(timeDiff / 60000);
        return minutes === 1 ? '1 min ago' : `${minutes} mins ago`;
    }
    if (timeDiff < 86400000) {
        const hours = Math.floor(timeDiff / 3600000);
        return hours === 1 ? '1 hour ago' : `${hours} hours ago`;
    }
    return messageTime.toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit' });
}

// Image Preview and Download
function showImagePreview(filename, imageUrl, attachmentId) {
    const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    const previewImage = document.getElementById('previewImage');
    const loadingSpinner = document.getElementById('imageLoadingSpinner');
    const titleElement = document.getElementById('imagePreviewTitle');
    const downloadBtn = document.getElementById('downloadImageBtn');
    
    if (titleElement) titleElement.textContent = filename;
    if (previewImage) previewImage.classList.add('d-none');
    if (loadingSpinner) loadingSpinner.classList.remove('d-none');
    if (downloadBtn) downloadBtn.onclick = () => downloadInline(imageUrl, filename);
    
    modal.show();
    
    if (previewImage) {
        previewImage.onload = () => {
            loadingSpinner?.classList.add('d-none');
            previewImage.classList.remove('d-none');
        };
        previewImage.onerror = () => {
            loadingSpinner?.classList.add('d-none');
            // Show error message in modal
            if (previewImage.parentElement) {
                previewImage.parentElement.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">Image Not Available</h5>
                        <p class="text-muted">This image file is no longer available</p>
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                `;
            }
        };
        previewImage.src = imageUrl;
    }
}

function downloadInline(url, filename) {
    // Show loading state
    showToast('Downloading file...', 'info');
    
    // Try to download the file
    fetch(url)
        .then(response => {
            if (response.ok && response.status === 200) {
                // File exists, open in new window for download
                window.open(url, '_blank');
            } else if (response.status === 404) {
                // File not found, show error message
                return response.json().then(data => {
                    throw new Error(data.message || 'File not found');
                });
            } else {
                throw new Error('Download failed');
            }
        })
        .catch(error => {
            // Show error message to user
            showToast(error.message || 'File not available', 'error');
        });
}

// Initialize Projects Chat when DOM is ready
function initProjectsChat() {
    // Initialize WebSocket
    initProjectChat();
    
    // Handle Enter key and auto-resize
    document.querySelectorAll('.chat-input').forEach(input => {
        input.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
        
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                const projectId = this.getAttribute('data-project-id');
                const sendBtn = document.querySelector(`.send-btn[data-project-id="${projectId}"]`);
                const message = this.value.trim();
                if (message && sendBtn) sendBtn.click();
            }
        });
    });
    
    // Handle send button clicks
    document.querySelectorAll('.send-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const projectId = this.getAttribute('data-project-id');
            const input = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
            const message = input?.value?.trim();
            if (message) sendMessage(projectId, message);
        });
    });
    
    // Handle attachment button clicks
    document.querySelectorAll('.attachment-btn').forEach(btn => {
        // Remove existing listeners to prevent double binding
        btn.replaceWith(btn.cloneNode(true));
    });
    
    // Re-add click handlers with prevention of multiple clicks
    document.querySelectorAll('.attachment-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const projectId = this.getAttribute('data-project-id');
            const fileInput = document.querySelector(`.attachment-input[data-project-id="${projectId}"]`);
            
            if (fileInput && !fileInput.dataset.uploading) {
                fileInput.click();
            }
        });
    });
    
    // Handle file selection
    document.querySelectorAll('.attachment-input').forEach(input => {
        // Remove existing listeners to prevent double binding
        input.replaceWith(input.cloneNode(true));
    });
    
    // Re-add change handlers
    document.querySelectorAll('.attachment-input').forEach(input => {
        input.addEventListener('change', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const projectId = this.getAttribute('data-project-id');
            const files = this.files;
            
            if (files && files.length > 0 && !this.dataset.uploading) {
                // Mark as uploading to prevent multiple uploads
                this.dataset.uploading = 'true';
                
                try {
                    await uploadAttachments(projectId, files);
                } finally {
                    // Reset file input and uploading flag
                    this.value = '';
                    delete this.dataset.uploading;
                }
            }
        });
    });
    
    // Handle modal open/close
    document.querySelectorAll('.project-chat-modal').forEach(modal => {
        modal.addEventListener('shown.bs.modal', function() {
            const projectId = this.getAttribute('data-project-id');
            const chatContainer = document.getElementById(`chatContainer${projectId}`);
            const chatLoader = document.getElementById(`chatLoader${projectId}`);
            const input = document.querySelector(`.chat-input[data-project-id="${projectId}"]`);
            
            window.activeProjectIds.add(projectId);
            window.notificationContext = { type: 'project', id: projectId, active: true };
            
            if (chatContainer) {
                chatContainer.innerHTML = '';
                chatContainer.classList.add('d-none');
            }
            if (chatLoader) chatLoader.classList.remove('d-none');
            
            loadMessages(projectId);
            
            if (input) setTimeout(() => input.focus(), 200);
        });
        
        modal.addEventListener('hidden.bs.modal', function() {
            const projectId = this.getAttribute('data-project-id');
            window.activeProjectIds.delete(projectId);
            if (window.notificationContext?.id == projectId) {
                window.notificationContext.active = false;
            }
            hideContextMenu();
        });
    });
    
    // Update timestamps every 10 seconds
    setInterval(() => {
        document.querySelectorAll('.chat-message[data-timestamp]').forEach(message => {
            const timestamp = parseInt(message.dataset.timestamp);
            const timeText = getRelativeTime(timestamp);
            const timeElement = message.querySelector('.message-time');
            if (timeElement) timeElement.textContent = timeText;
        });
    }, 10000);
    
    // Adjust chat for screen size
    function adjustChatForScreen() {
        const vh = window.innerHeight;
        const vw = window.innerWidth;
        
        document.querySelectorAll('.project-chat-modal .modal-content').forEach(modal => {
            if (vw <= 576) {
                modal.style.height = '100vh';
                modal.style.maxHeight = '100vh';
            } else if (vw <= 768) {
                modal.style.height = '90vh';
                modal.style.maxHeight = '90vh';
            } else if (vw <= 1024) {
                modal.style.height = '80vh';
                modal.style.maxHeight = '80vh';
            } else {
                modal.style.height = '75vh';
                modal.style.maxHeight = '75vh';
            }
        });
    }
    
    adjustChatForScreen();
    window.addEventListener('resize', adjustChatForScreen);
    window.addEventListener('orientationchange', () => setTimeout(adjustChatForScreen, 100));
    
    // Check for URL hash and auto-open project modal
    const hash = window.location.hash;
    if (hash && hash.startsWith('#project-')) {
        const projectId = hash.replace('#project-', '');
        const modal = document.getElementById(`projectUpdatesModal${projectId}`);
        if (modal) {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
            setTimeout(adjustChatForScreen, 200);
            history.replaceState(null, null, window.location.pathname);
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.project-chat-modal')) {
        initProjectsChat();
    }
});
