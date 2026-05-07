<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <style>
        .notifications-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .stats-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .stats-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .stats-number {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        
        .stats-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }
        
        .stats-card.total .stats-number { color: #1f2937; }
        .stats-card.unread .stats-number { color: #3b82f6; }
        .stats-card.read .stats-number { color: #6b7280; }
        .stats-card.action .stats-number { color: #f59e0b; }
        
        .notification-item {
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
        }
        
        .notification-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transform: translateX(4px);
        }
        
        .notification-item.unread {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
        }
        
        .notification-item.read {
            background: #f9fafb;
            border-left: 4px solid transparent;
            opacity: 0.85;
        }
        
        .notification-item.action-needed {
            background: #fff7ed;
            border-left: 4px solid #f59e0b;
        }
        
        .notification-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .notification-icon.blue {
            background: #dbeafe;
            color: #3b82f6;
        }
        
        .notification-icon.green {
            background: #d1fae5;
            color: #10b981;
        }
        
        .notification-icon.orange {
            background: #ffedd5;
            color: #f97316;
        }
        
        .notification-icon.gray {
            background: #f3f4f6;
            color: #6b7280;
        }
        
        .notification-icon.purple {
            background: #ede9fe;
            color: #8b5cf6;
        }
        
        .notification-content {
            flex: 1;
            min-width: 0;
        }
        
        .notification-title {
            font-weight: 600;
            font-size: 15px;
            color: #1f2937;
            margin-bottom: 4px;
        }
        
        .notification-message {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 4px;
            line-height: 1.5;
        }
        
        .notification-time {
            font-size: 12px;
            color: #9ca3af;
        }
        
        .notification-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #3b82f6;
            flex-shrink: 0;
            margin-top: 18px;
        }
        
        .notification-dot.read {
            background: #d1d5db;
        }
        
        .mark-all-btn {
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #374151;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .mark-all-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        
        .section-header {
            margin-bottom: 24px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }
        
        .section-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 48px;
            color: #d1d5db;
            margin-bottom: 16px;
        }
        
        .empty-state h5 {
            color: #6b7280;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .stats-card {
                padding: 16px 12px;
            }
            
            .stats-number {
                font-size: 24px;
            }
            
            .notification-item {
                padding: 12px 16px;
            }
        }
    </style>
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid notifications-container">
            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Notifications</h1>
                    <p class="text-secondary mb-0">Stay updated with important alerts</p>
                </div>
                <button class="mark-all-btn mt-3 mt-md-0" id="markAllReadBtn">
                    <i class="fas fa-check-double me-2"></i>Mark All as Read
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="stats-card total">
                        <div class="stats-number" id="totalCount">0</div>
                        <div class="stats-label">Total</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stats-card unread">
                        <div class="stats-number" id="unreadCount">0</div>
                        <div class="stats-label">Unread</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stats-card read">
                        <div class="stats-number" id="readCount">0</div>
                        <div class="stats-label">Read</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stats-card action">
                        <div class="stats-number" id="actionCount">0</div>
                        <div class="stats-label">Action Needed</div>
                    </div>
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="section-header">
                <h2 class="section-title">Recent Notifications</h2>
            </div>

            <!-- Notifications List -->
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div id="notificationsList">
                        <!-- Notifications will be loaded here -->
                        <div class="empty-state">
                            <i class="fas fa-bell-slash"></i>
                            <h5>No notifications yet</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div id="paginationContainer" class="d-flex justify-content-center mt-4"></div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let currentPage = 1;
            
            // Load notifications
            async function loadNotifications(page = 1) {
                try {
                    const response = await fetch(`/employee/notifications/all?page=${page}`);
                    const data = await response.json();
                    
                    // Update stats
                    document.getElementById('totalCount').textContent = data.total_count || 0;
                    document.getElementById('unreadCount').textContent = data.unread_count || 0;
                    document.getElementById('readCount').textContent = data.read_count || 0;
                    document.getElementById('actionCount').textContent = data.action_needed_count || 0;
                    
                    // Render notifications
                    renderNotifications(data.notifications);
                    
                    // Render pagination
                    renderPagination(data.pagination);
                } catch (error) {
                    console.error('Failed to load notifications:', error);
                }
            }
            
            // Render notifications list
            function renderNotifications(notifications) {
                const container = document.getElementById('notificationsList');
                
                if (!notifications || notifications.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-bell-slash"></i>
                            <h5>No notifications yet</h5>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = notifications.map(notif => {
                    const iconClass = getIconClass(notif.type, notif.data);
                    const iconBg = getIconBackground(notif.type, notif.data);
                    const itemClass = notif.is_read ? 'read' : (notif.requires_action ? 'action-needed' : 'unread');
                    
                    return `
                        <div class="notification-item ${itemClass}" data-notification-id="${notif.id}">
                            <div class="notification-icon ${iconBg}">
                                <i class="fas ${iconClass}"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">${notif.title}</div>
                                <div class="notification-message">${notif.message}</div>
                                <div class="notification-time">${notif.created_at}</div>
                            </div>
                            <div class="notification-dot ${notif.is_read ? 'read' : ''}"></div>
                        </div>
                    `;
                }).join('');
                
                // Add click handlers
                container.querySelectorAll('.notification-item').forEach(item => {
                    item.addEventListener('click', async function() {
                        const notifId = this.dataset.notificationId;
                        
                        // Mark as read
                        await markAsRead(notifId);
                        
                        // Update UI
                        this.classList.remove('unread', 'action-needed');
                        this.classList.add('read');
                        this.querySelector('.notification-dot').classList.add('read');
                        
                        // Reload stats
                        loadNotifications(currentPage);
                    });
                });
            }
            
            // Get icon class based on notification type
            function getIconClass(type, data) {
                if (data?.project_id) return 'fa-comment';
                if (data?.task_id) return 'fa-tasks';
                if (data?.leave_request_id) return 'fa-calendar-alt';
                if (data?.attendance_id || data?.correction_id) return 'fa-clock';
                if (data?.application_id || data?.interview_id) return 'fa-briefcase';
                if (data?.daily_update_id) return 'fa-clipboard-list';
                if (type === 'success') return 'fa-check-circle';
                if (type === 'warning') return 'fa-exclamation-triangle';
                return 'fa-bell';
            }
            
            // Get icon background color
            function getIconBackground(type, data) {
                if (data?.leave_request_id) return 'green';
                if (data?.task_id) return 'blue';
                if (data?.project_id) return 'purple';
                if (type === 'warning' || type === 'action') return 'orange';
                if (type === 'success') return 'green';
                return 'blue';
            }
            
            // Render pagination
            function renderPagination(pagination) {
                const container = document.getElementById('paginationContainer');
                
                if (!pagination || pagination.last_page <= 1) {
                    container.innerHTML = '';
                    return;
                }
                
                let html = '<nav><ul class="pagination">';
                
                // Previous button
                html += `<li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page - 1}">Previous</a>
                </li>`;
                
                const last = pagination.last_page;
                const current = pagination.current_page;
                const delta = 1;
                const range = [];
                const rangeWithDots = [];
                let l;

                for (let i = 1; i <= last; i++) {
                    if (i === 1 || i === last || (i >= current - delta && i <= current + delta)) {
                        range.push(i);
                    }
                }

                for (let i of range) {
                    if (l) {
                        if (i - l === 2) {
                            rangeWithDots.push(l + 1);
                        } else if (i - l !== 1) {
                            rangeWithDots.push('...');
                        }
                    }
                    rangeWithDots.push(i);
                    l = i;
                }

                for (let i of rangeWithDots) {
                    if (i === '...') {
                        html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    } else {
                        html += `<li class="page-item ${i === current ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
                    }
                }
                
                // Next button
                html += `<li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page + 1}">Next</a>
                </li>`;
                
                html += '</ul></nav>';
                container.innerHTML = html;
                
                // Add click handlers
                container.querySelectorAll('.page-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = parseInt(this.dataset.page);
                        if (page >= 1 && page <= pagination.last_page) {
                            currentPage = page;
                            loadNotifications(page);
                        }
                    });
                });
            }
            
            // Mark single notification as read
            async function markAsRead(notificationId) {
                try {
                    await fetch(`/employee/notifications/${notificationId}/mark-as-read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json'
                        }
                    });
                } catch (error) {
                    console.error('Failed to mark as read:', error);
                }
            }
            
            // Mark all as read
            document.getElementById('markAllReadBtn').addEventListener('click', async function() {
                const btn = this;
                const originalText = btn.innerHTML;
                
                try {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Marking...';
                    
                    await fetch('/employee/notifications/mark-all-as-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json'
                        }
                    });
                    
                    // Update all items to read state
                    document.querySelectorAll('.notification-item').forEach(item => {
                        item.classList.remove('unread', 'action-needed');
                        item.classList.add('read');
                        item.querySelector('.notification-dot').classList.add('read');
                    });
                    
                    // Reload stats
                    loadNotifications(currentPage);
                    
                    btn.innerHTML = '<i class="fas fa-check me-2"></i>Marked!';
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 1500);
                } catch (error) {
                    console.error('Failed to mark all as read:', error);
                    btn.innerHTML = '<i class="fas fa-times me-2"></i>Failed';
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 1500);
                }
            });
            
            // Initial load
            loadNotifications();
        });
    </script>
</body>
</html>
