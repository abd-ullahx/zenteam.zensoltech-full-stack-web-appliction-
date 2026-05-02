/**
 * Admin Panel JavaScript
 * All admin-specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Notifications for Admin Panel
    if (document.getElementById('notificationDropdown')) {
        const adminNotificationRoutes = {
            'leave': '/admin/leavea',
            'attendance': '/admin/attendance',
            'manual_attendance': '/admin/attendance',
            'interview': '/admin/condidates',
            'application': '/admin/condidates',
            'candidate': '/admin/condidates',
            'task': '/admin/workflow',
            'alert': '/admin/notifications',
            'default': '/admin/notifications'
        };
        
        const adminApiEndpoints = {
            list: '/admin/notifications/all',
            markAsRead: '/admin/notifications/{notification}/read',
            markAllAsRead: '/admin/notifications/mark-all-read'
        };
        
        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: adminNotificationRoutes,
            apiEndpoints: adminApiEndpoints
        });
    }
});

// Admin approval functions (these are already defined in the individual pages but let's make them global)
window.approveLeave = function(leaveId) {
    if (confirm('Are you sure you want to approve this leave request?')) {
        fetch(`/admin/leave-requests/${leaveId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Leave request approved successfully', 'success');
                location.reload();
            } else {
                showNotification('Error approving leave request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error approving leave request', 'error');
        });
    }
};

window.rejectLeave = function(leaveId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/admin/leave-requests/${leaveId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Leave request rejected successfully', 'success');
                location.reload();
            } else {
                showNotification('Error rejecting leave request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error rejecting leave request', 'error');
        });
    }
};

window.approveAttendanceCorrection = function(correctionId) {
    if (confirm('Are you sure you want to approve this attendance correction?')) {
        fetch(`/admin/attendance-corrections/${correctionId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Attendance correction approved successfully', 'success');
                location.reload();
            } else {
                showNotification('Error approving attendance correction', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error approving attendance correction', 'error');
        });
    }
};

window.rejectAttendanceCorrection = function(correctionId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/admin/attendance-corrections/${correctionId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Attendance correction rejected successfully', 'success');
                location.reload();
            } else {
                showNotification('Error rejecting attendance correction', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error rejecting attendance correction', 'error');
        });
    }
};

window.approveCandidate = function(applicationId) {
    if (confirm('Are you sure you want to approve this candidate application?')) {
        fetch(`/admin/candidates/${applicationId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Candidate application approved successfully', 'success');
                location.reload();
            } else {
                showNotification('Error approving candidate application', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error approving candidate application', 'error');
        });
    }
};

window.rejectCandidate = function(applicationId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/admin/candidates/${applicationId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Candidate application rejected successfully', 'success');
                location.reload();
            } else {
                showNotification('Error rejecting candidate application', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error rejecting candidate application', 'error');
        });
    }
};

window.showNotification = function(message, type) {
    // Create a simple notification toast
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white font-medium z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
};
