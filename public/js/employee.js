/**
 * Employee Panel JavaScript
 * All employee-specific functionality consolidated
 */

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
    if (confirm(`Are you sure you want to ${newStatus === 'shortlisted' ? 'shortlist' : 'reject'} this candidate?`)) {
        showToast(`Candidate has been ${newStatus === 'shortlisted' ? 'shortlisted' : 'rejected'} successfully!`, 'success');
    }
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
