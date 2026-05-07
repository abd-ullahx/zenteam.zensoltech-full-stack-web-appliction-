/**
 * Employee Panel JavaScript
 */

// Global state tracking
if (typeof window.employeePollingIntervals === 'undefined') {
    window.employeePollingIntervals = {};
}

/**
 * Initialize Dashboard Charts
 */
function initDashboardCharts() {
    // Check if we have chart data
    if (!window.employeeAttendanceLabels) return;
    
    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart');
    if (attendanceCtx) {
        new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: window.employeeAttendanceLabels,
                datasets: [
                    {
                        label: 'Present',
                        data: window.employeeAttendancePresent,
                        backgroundColor: '#10B981',
                        borderRadius: 4
                    },
                    {
                        label: 'Absent',
                        data: window.employeeAttendanceAbsent,
                        backgroundColor: '#EF4444',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
    
    // Task Distribution Chart (Doughnut)
    const taskCtx = document.getElementById('taskChart');
    if (taskCtx && window.employeeTasksData) {
        new Chart(taskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Completed', 'Pending'],
                datasets: [{
                    data: window.employeeTasksData,
                    backgroundColor: ['#3B82F6', '#10B981', '#F59E0B'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // Leave Balance Chart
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
                        backgroundColor: '#10B981',
                        borderRadius: 4
                    },
                    {
                        label: 'Used',
                        data: window.employeeLeaveUsed,
                        backgroundColor: '#EF4444',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Weekly Hours Chart
    const hoursCtx = document.getElementById('hoursChart');
    if (hoursCtx && window.employeeWeeklyHoursLabels) {
        new Chart(hoursCtx, {
            type: 'line',
            data: {
                labels: window.employeeWeeklyHoursLabels,
                datasets: [{
                    label: 'Hours Worked',
                    data: window.employeeWeeklyHoursData,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value + 'h';
                            }
                        }
                    }
                }
            }
        });
    }
}

/**
 * Initialization
 */
document.addEventListener('DOMContentLoaded', function() {
    // Set current user ID from meta tag or global variable
    const userIdMeta = document.querySelector('meta[name="user-id"]');
    if (userIdMeta) {
        window.currentUserId = userIdMeta.getAttribute('content');
    }
    
    initEmployeeProjects();
    initProfileEdit();
    initNotifications();
    initSearch();
    
    if (typeof initDashboardCharts === 'function') {
        initDashboardCharts();
    }
    
    // Initialize chat system
    if (typeof initProjectChat === 'function') {
        initProjectChat();
    }
});

/* ============================================
   PROJECTS PAGE
   ============================================ */

function initEmployeeProjects() {
    // Modal Event Listeners
    const modalListener = async function() {
        // Get projectId from the hidden input that openProjectChat sets
        const projectId = document.getElementById('chatProjectId')?.value;
        console.log('Employee Modal opened for project:', projectId);
        
        if (!projectId) {
            console.error('No project ID found in chat modal');
            return;
        }
        
        window.activeProjectIds.add(parseInt(projectId));
        
        if (!window.currentUserId && window.authenticatedUserId) {
            window.currentUserId = window.authenticatedUserId;
        }
        
        // Initialize WebSocket using shared chat.js
        const echoInitialized = typeof initProjectChat === 'function' ? initProjectChat() : false;
        if (!echoInitialized) {
            console.log('WebSocket fallback: Polling (Employee)');
            startEmployeePolling(projectId);
        }
        
        // Note: loadMessages is already called by openProjectChat, no need to duplicate
    };

    document.querySelectorAll('.project-chat-modal').forEach(modal => {
        modal.removeEventListener('shown.bs.modal', modalListener);
        modal.addEventListener('shown.bs.modal', modalListener);
        
        modal.addEventListener('hidden.bs.modal', function() {
            const projectId = parseInt(document.getElementById('chatProjectId')?.value);
            if (projectId) {
                window.activeProjectIds.delete(projectId);
                stopEmployeePolling(projectId);
                console.log('Employee Modal closed for project:', projectId);
            }
        });
    });

    // Chat functionality is now handled by shared/chat.js
    // No need for duplicate form handlers here
}

function startEmployeePolling(projectId) {
    stopEmployeePolling(projectId);
    window.employeePollingIntervals[projectId] = setInterval(() => {
        if (!window.activeProjectIds.has(parseInt(projectId))) {
            stopEmployeePolling(projectId);
            return;
        }
        // Use shared loadMessages function with isPolling=true
        if (typeof loadMessages === 'function') {
            loadMessages(projectId, true);
        }
    }, 5000);
}

function stopEmployeePolling(projectId) {
    if (window.employeePollingIntervals[projectId]) {
        clearInterval(window.employeePollingIntervals[projectId]);
        delete window.employeePollingIntervals[projectId];
    }
}

function initProfileEdit() {
    const editBtn = document.getElementById('editProfileBtn');
    const cancelBtn = document.getElementById('cancelEditBtn');
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    
    if (editBtn && viewMode && editMode) {
        editBtn.onclick = () => { viewMode.style.display = 'none'; editMode.style.display = 'block'; };
    }
    if (cancelBtn && viewMode && editMode) {
        cancelBtn.onclick = () => { editMode.style.display = 'none'; viewMode.style.display = 'block'; };
    }
}

function initNotifications() {
    console.log('initNotifications called, dropdown element:', document.getElementById('notificationDropdown'));
    if (document.getElementById('notificationDropdown')) {
        const employeeNotificationRoutes = {
            'leave': '/employee/my-leaves',
            'attendance': '/employee/attendance-summary',
            'manual_attendance': '/employee/manual-attendance',
            'interview': '/employee/view-tracking',
            'application': '/employee/view-tracking',
            'candidate': '/employee/view-tracking',
            'task': '/employee/projects',
            'project': '/employee/projects',
            'default': '/employee/notifications'
        };

        const employeeApiEndpoints = {
            list: '/employee/notifications/list',
            markAsRead: '/employee/notifications/:notification/mark-as-read',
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
}

function initSearch() {}
