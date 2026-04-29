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
        console.error('Error marking notification as read:', error);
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
        console.error('Pusher library not loaded');
        return;
    }
    
    // Debug Echo availability
    console.log('Echo global check:', typeof Echo);
    console.log('window.Echo check:', typeof window.Echo);
    
    // Check if Echo is already initialized (has connector property)
    if (typeof window.Echo !== 'undefined' && window.Echo.connector) {
        console.log('Echo already initialized, skipping');
        return;
    }
    
    // The Echo library from CDN exposes itself as window.Echo or global Echo
    let EchoClass = null;
    if (typeof Echo !== 'undefined' && typeof Echo === 'function') {
        EchoClass = Echo;
    } else if (typeof window.Echo !== 'undefined' && typeof window.Echo === 'function') {
        EchoClass = window.Echo;
    } else {
        console.error('Echo library not properly loaded');
        return;
    }
    
    window.Pusher = Pusher;
    try {
        const wsHost = window.location.hostname;
        const wsPort = 8080;
        
        console.log('Connecting to WebSocket at:', wsHost + ':' + wsPort);
        console.log('Using Echo class:', EchoClass.name || 'Echo');
        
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
            console.log('WebSocket connected successfully');
        });
        
        window.Echo.connector.pusher.connection.bind('disconnected', () => {
            console.log('WebSocket disconnected');
        });
        
        window.Echo.connector.pusher.connection.bind('error', (err) => {
            console.error('WebSocket connection error:', err);
        });
        
        // Listen for project updates on the 'projects' channel
        window.Echo.channel('projects')
            .listen('.project.updated', (e) => {
                handleWebSocketMessage(e);
            });
    } catch (e) {
        console.error('Echo initialization failed:', e);
    }
}

function handleWebSocketMessage(e) {
    console.log('WebSocket received event:', e);
    
    if (!e || !e.message) {
        window.activeProjectIds.forEach(projectId => loadMessages(projectId, true));
        return;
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
    
    // Handle message deletions - search ALL chat containers
    if (e.message.deleted) {
        // Search in ALL chat containers, not just active ones
        document.querySelectorAll('.chat-container').forEach(chatContainer => {
            const messageElement = chatContainer.querySelector(`[data-message-id="${e.message.id}"]`);
            if (messageElement) {
                const chatMessageContainer = messageElement.closest('.chat-message');
                if (chatMessageContainer) {
                    chatMessageContainer.remove();
                    console.log(`Message ${e.message.id} removed from chat`);
                } else {
                    messageElement.remove();
                }
            }
        });
        return;
    }
    
    // Check if message already exists (avoid duplicates from optimistic update)
    const existingMsg = document.querySelector(`[data-message-id="${e.message.id}"]`);
    if (existingMsg) return; // Already displayed, skip
    
    // Skip messages from current user (already shown via optimistic update)
    // This prevents duplicate messages when sender sees their own message via broadcast
    if (e.message.user_id == window.currentUserId) {
        // Check if we recently sent a message with same content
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
        return; // Skip own messages
    }
    
    e.message.is_me = false;
    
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
            if (chatContainer) {
                chatContainer.classList.remove('d-none');
                chatContainer.innerHTML = '';
                
                if (messages.length === 0) {
                    chatContainer.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-chat-dots fs-1 d-block mb-2"></i>No messages yet. Start the conversation!</div>';
                } else {
                    messages.forEach(msg => appendMessageToChat(chatContainer, msg));
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }
            }
        } else {
            // Refresh logic for silent mode (e.g. background update)
            if (chatContainer && messages.length > 0) {
                // Simplified refresh: clear and re-add if count changed significantly
                // or just handle individual messages via WebSocket instead
            }
        }
    } catch (error) {
        console.error('Error loading messages:', error);
        if (chatLoader) chatLoader.innerHTML = `<div class="text-danger text-center p-3">Error loading messages: ${error.message}</div>`;
    }
}
