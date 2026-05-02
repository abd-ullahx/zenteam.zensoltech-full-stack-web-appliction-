/**
 * Project Manager Panel JavaScript
 * Manager-specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Notifications
    if (document.getElementById('notificationDropdown')) {
        const managerNotificationRoutes = {
            'project': '/project_manager/project',
            'task': '/project_manager/project',
            'team': '/project_manager/team',
            'leave': '/project_manager/leave',
            'attendance': '/project_manager/attendance',
            'report': '/project_manager/report',
            'default': '/project_manager/notifications'
        };
        
        const managerApiEndpoints = {
            list: '/project_manager/notifications/list',
            markAsRead: '/project_manager/notifications/{notification}/mark-as-read',
            markAllAsRead: '/project_manager/notifications/mark-all-as-read'
        };
        
        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: managerNotificationRoutes,
            apiEndpoints: managerApiEndpoints
        });
    }
});

// Real-time clock update
function updateClock() {
    const clockElement = document.getElementById('realtime-clock');
    if (clockElement) {
        const now = new Date();
        const options = { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        clockElement.textContent = now.toLocaleDateString('en-US', options);
    }
}

// Update clock every minute
setInterval(updateClock, 60000);
