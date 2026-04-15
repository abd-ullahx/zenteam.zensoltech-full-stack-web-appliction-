/**
 * HR Panel JavaScript
 * HR-specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Notifications
    if (document.getElementById('notificationDropdown')) {
        const hrNotificationRoutes = {
            'leave': '/hr/leaves',
            'attendance': '/hr/attendance-report',
            'manual_attendance': '/hr/manual-requests',
            'interview': '/hr/job-postings',
            'application': '/hr/job-postings',
            'candidate': '/hr/job-postings',
            'task': '/hr/dashboard',
            'default': '/hr/notifications'
        };
        
        const hrApiEndpoints = {
            list: '/hr/notifications/list',
            markAsRead: '/hr/notifications/{notification}/mark-as-read',
            markAllAsRead: '/hr/notifications/mark-all-as-read'
        };
        
        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: hrNotificationRoutes,
            apiEndpoints: hrApiEndpoints
        });
    }
    
    // Initialize Charts if on dashboard
    initHRCharts();
});

function initHRCharts() {
    // Recruitment Pipeline Chart
    const recruitmentChart = document.getElementById('recruitmentChart');
    if (recruitmentChart && typeof Chart !== 'undefined') {
        const recruitmentCtx = recruitmentChart.getContext('2d');
        
        new Chart(recruitmentCtx, {
            type: 'bar',
            data: {
                labels: ['Applied', 'Screened', 'Interview', 'Offer', 'Hired'],
                datasets: [{
                    label: 'Candidates',
                    data: window.recruitmentData || [0, 0, 0, 0, 0],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(118, 75, 162, 0.8)',
                        'rgba(17, 153, 142, 0.8)',
                        'rgba(252, 74, 26, 0.8)',
                        'rgba(56, 239, 125, 0.8)'
                    ],
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }
    
    // Attendance Trend Chart
    const attendanceChart = document.getElementById('attendanceChart');
    if (attendanceChart && typeof Chart !== 'undefined') {
        const attendanceCtx = attendanceChart.getContext('2d');
        
        new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: window.attendanceLabels || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                datasets: [{
                    label: 'Present',
                    data: window.attendancePresent || [0, 0, 0, 0, 0],
                    borderColor: 'rgba(56, 239, 125, 1)',
                    backgroundColor: 'rgba(56, 239, 125, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Absent',
                    data: window.attendanceAbsent || [0, 0, 0, 0, 0],
                    borderColor: 'rgba(252, 74, 26, 1)',
                    backgroundColor: 'rgba(252, 74, 26, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true }
                    }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
    
    // Leave Distribution Chart
    const leaveChart = document.getElementById('leaveChart');
    if (leaveChart && typeof Chart !== 'undefined') {
        const leaveCtx = leaveChart.getContext('2d');
        
        new Chart(leaveCtx, {
            type: 'doughnut',
            data: {
                labels: window.leaveLabels || ['Annual', 'Sick', 'Casual', 'Other'],
                datasets: [{
                    data: window.leaveData || [0, 0, 0, 0],
                    backgroundColor: window.leaveColors || [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(118, 75, 162, 0.8)',
                        'rgba(17, 153, 142, 0.8)',
                        'rgba(200, 200, 200, 0.5)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true }
                    }
                }
            }
        });
    }
}
