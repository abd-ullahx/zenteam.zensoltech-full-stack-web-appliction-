/**
 * Employee Panel JavaScript
 * Employee-specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Notifications
    if (document.getElementById('notificationDropdown')) {
        const employeeNotificationRoutes = {
            'leave': '/employee/leaves',
            'attendance': '/employee/attendance-summary',
            'task': '/employee/projects',
            'project': '/employee/projects',
            'offer_letter': '/employee/offer-letter',
            'info': '/employee/notifications/view',
            'success': '/employee/notifications/view',
            'warning': '/employee/notifications/view',
            'default': '/employee/notifications/view'
        };
        
        const employeeApiEndpoints = {
            list: '/employee/notifications',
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
    
    // Initialize Employee Dashboard Charts
    initEmployeeCharts();
    
    // Real-time clock
    initClock();
});

function initEmployeeCharts() {
    try {
        // Track initialized charts to prevent re-initialization
        if (window.employeeChartsInitialized) {
            console.log('Employee charts already initialized, skipping...');
            return;
        }
        
        // Attendance Chart
        const attendanceChart = document.getElementById('attendanceChart');
        if (attendanceChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.employeeAttendanceChartInstance) {
                window.employeeAttendanceChartInstance.destroy();
            }
            
            const ctx = attendanceChart.getContext('2d');
            
            window.employeeAttendanceChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: window.employeeAttendanceLabels || [],
                    datasets: [{
                        label: 'Present Days',
                        data: window.employeeAttendancePresent || [],
                        borderColor: '#2A6FCF',
                        backgroundColor: 'rgba(42, 111, 207, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#2A6FCF',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }, {
                        label: 'Absent Days',
                        data: window.employeeAttendanceAbsent || [],
                        borderColor: '#E67E22',
                        backgroundColor: 'rgba(230, 126, 34, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#E67E22',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, padding: 20, font: { size: 12 } }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Task Distribution Chart
        const taskChart = document.getElementById('taskChart');
        if (taskChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.employeeTaskChartInstance) {
                window.employeeTaskChartInstance.destroy();
            }
            
            const ctx = taskChart.getContext('2d');
            
            window.employeeTaskChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'In Progress', 'Pending'],
                    datasets: [{
                        data: window.employeeTasksData || [0, 0, 0],
                        backgroundColor: ['#27AE60', '#2A6FCF', '#F39C12'],
                        borderWidth: 0,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 15, font: { size: 12 } }
                        }
                    }
                }
            });
        }
        
        // Leave Balance Chart
        const leaveChart = document.getElementById('leaveChart');
        if (leaveChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.employeeLeaveChartInstance) {
                window.employeeLeaveChartInstance.destroy();
            }
            
            const ctx = leaveChart.getContext('2d');
            
            window.employeeLeaveChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: window.employeeLeaveLabels || [],
                    datasets: [{
                        label: 'Available',
                        data: window.employeeLeaveAvailable || [],
                        backgroundColor: '#27AE60',
                        borderRadius: 6
                    }, {
                        label: 'Used',
                        data: window.employeeLeaveUsed || [],
                        backgroundColor: '#E67E22',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true } }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Weekly Hours Chart
        const hoursChart = document.getElementById('hoursChart');
        if (hoursChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.employeeHoursChartInstance) {
                window.employeeHoursChartInstance.destroy();
            }
            
            const ctx = hoursChart.getContext('2d');
            
            window.employeeHoursChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: window.employeeWeeklyHoursLabels || [],
                    datasets: [{
                        label: 'Hours Worked',
                        data: window.employeeWeeklyHoursData || [],
                        backgroundColor: '#2A6FCF',
                        borderRadius: 6,
                        barThickness: 30
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 10,
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            ticks: { callback: function(value) { return value + 'h'; } }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Mark charts as initialized
        window.employeeChartsInitialized = true;
        console.log('Employee charts initialized successfully');
    } catch (error) {
        console.error('Error initializing charts:', error);
        // Silent fail - charts are optional and will retry on next page load
        // Only show toast for critical errors (Chart.js not loaded at all)
        if (window.uiManager && typeof Chart === 'undefined') {
            window.uiManager.showToast('Chart library not loaded. Please refresh the page.', 'error');
        }
    }
}

function initClock() {
    const clockElement = document.getElementById('realtime-clock');
    if (clockElement) {
        function updateClock() {
            const now = new Date();
            const options = { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true };
            clockElement.textContent = now.toLocaleString('en-US', options);
        }
        
        updateClock();
        setInterval(updateClock, 60000); // Update every minute
    }
}
