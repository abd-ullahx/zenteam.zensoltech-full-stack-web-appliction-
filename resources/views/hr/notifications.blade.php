<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Notifications | ZenTeams HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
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
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0;
        }
        
        .mark-all-btn {
            background: #f3f4f6;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .mark-all-btn:hover {
            background: #e5e7eb;
        }
        
        .notification-item {
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }
        
        .notification-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .notification-item.unread {
            border-left: 4px solid #3b82f6;
        }
        
        .notification-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .notification-icon.info { background: #dbeafe; color: #1d4ed8; }
        .notification-icon.success { background: #d1fae5; color: #047857; }
        .notification-icon.warning { background: #fef3c7; color: #b45309; }
        .notification-icon.danger { background: #fee2e2; color: #b91c1c; }
        
        .notification-content {
            flex: 1;
        }
        
        .notification-title {
            font-size: 15px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }
        
        .notification-message {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 6px;
        }
        
        .notification-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            color: #9ca3af;
        }
        
        .notification-time {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .notification-actions {
            display: flex;
            gap: 8px;
        }
        
        .notification-btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            background: transparent;
        }
        
        .notification-btn.mark-read {
            color: #3b82f6;
        }
        
        .notification-btn.mark-read:hover {
            background: #dbeafe;
        }
        
        .notification-btn.delete {
            color: #ef4444;
        }
        
        .notification-btn.delete:hover {
            background: #fee2e2;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }
        
        .empty-state i {
            font-size: 48px;
            color: #d1d5db;
            margin-bottom: 16px;
        }
        
        .empty-state h5 {
            font-size: 18px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .empty-state p {
            font-size: 14px;
            color: #9ca3af;
            margin-bottom: 0;
        }
        
        .pagination-container {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }
        
        .pagination-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #374151;
        }
        
        .pagination-btn:hover:not(:disabled) {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        
        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .pagination-btn.active {
            background: #1a1a2e;
            color: #fff;
            border-color: #1a1a2e;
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
                flex-direction: column;
                gap: 12px;
            }
            
            .notification-actions {
                width: 100%;
                justify-content: flex-end;
            }
            
            .section-header {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid notifications-container">
            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Notifications</h1>
                    <p class="text-secondary mb-0">Stay updated with HR alerts and updates</p>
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
            <div id="notificationsList">
                <!-- Notifications will be loaded here -->
                <div class="empty-state">
                    <i class="fas fa-bell-slash"></i>
                    <h5>No notifications yet</h5>
                    <p>You're all caught up! New notifications will appear here.</p>
                </div>
            </div>

            <!-- Pagination -->
            <div id="paginationContainer" class="pagination-container"></div>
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
                    const response = await fetch(`/hr/notifications/all?page=${page}`);
                    const data = await response.json();
                    
                    // Update stats
                    document.getElementById('totalCount').textContent = data.total_count || 0;
                    document.getElementById('unreadCount').textContent = data.unread_count || 0;
                    document.getElementById('readCount').textContent = data.read_count || 0;
                    document.getElementById('actionCount').textContent = data.action_needed_count || 0;
                    
                    // Render notifications
                    renderNotifications(data.notifications || []);
                    
                    // Render pagination
                    renderPagination(data.pagination || {});
                    
                    currentPage = page;
                } catch (error) {
                    console.error('Error loading notifications:', error);
                }
            }
            
            // Render notifications
            function renderNotifications(notifications) {
                const container = document.getElementById('notificationsList');
                
                if (notifications.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-bell-slash"></i>
                            <h5>No notifications yet</h5>
                            <p>You're all caught up! New notifications will appear here.</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = notifications.map(notification => {
                    return `
                    <div class="notification-item ${notification.is_read ? '' : 'unread'}" data-id="${notification.id}">
                        <div class="notification-icon ${notification.type}">
                            <i class="fas ${getIconForType(notification.type)}"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">${notification.title}</div>
                            <div class="notification-message">${notification.message}</div>
                            <div class="notification-meta">
                                <span class="notification-time">
                                    <i class="far fa-clock"></i>
                                    ${formatTime(notification.created_at)}
                                </span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            ${!notification.is_read ? `
                                <button class="notification-btn mark-read" onclick="markAsRead(${notification.id})">
                                    <i class="fas fa-check"></i>
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `;
                }).join('');
            }
            
            // Get icon for notification type
            function getIconForType(type) {
                if (type === 'project_attachment' || type === 'project_message') return 'fa-comment';
                if (type === 'task') return 'fa-tasks';
                if (type === 'leave') return 'fa-calendar-alt';
                if (type === 'attendance' || type === 'manual_attendance') return 'fa-clock';
                if (type === 'application' || type === 'interview') return 'fa-briefcase';
                if (type === 'daily_update') return 'fa-clipboard-list';
                if (type === 'success') return 'fa-check-circle';
                if (type === 'warning') return 'fa-exclamation-triangle';
                if (type === 'candidate') return 'fa-user-plus';
                if (type === 'info') return 'fa-info-circle';
                if (type === 'danger') return 'fa-times-circle';
                return 'fa-bell';
            }
            
            // Format time - since the backend already returns diffForHumans format, just return it
            function formatTime(dateString) {
                return dateString || 'Invalid Date';
            }
            
            // Render pagination
            function renderPagination(pagination) {
                const container = document.getElementById('paginationContainer');
                
                if (!pagination.total_pages || pagination.total_pages <= 1) {
                    container.innerHTML = '';
                    return;
                }
                
                let html = `
                    <button class="pagination-btn" ${pagination.current_page === 1 ? 'disabled' : ''} onclick="loadNotifications(${pagination.current_page - 1})">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                `;
                
                const last = pagination.total_pages;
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
                        html += `<button class="pagination-btn border-0 bg-transparent text-muted" disabled style="cursor: default;">...</button>`;
                    } else {
                        html += `
                            <button class="pagination-btn ${i === current ? 'active' : ''}" onclick="loadNotifications(${i})">
                                ${i}
                            </button>
                        `;
                    }
                }
                
                html += `
                    <button class="pagination-btn" ${pagination.current_page === pagination.total_pages ? 'disabled' : ''} onclick="loadNotifications(${pagination.current_page + 1})">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                `;
                
                container.innerHTML = html;
            }
            
            // Mark notification as read
            window.markAsRead = async function(notificationId) {
                try {
                    const response = await fetch(`/hr/notifications/${notificationId}/mark-as-read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        loadNotifications(currentPage);
                        // Also update badge count
                        updateNotificationBadge();
                    }
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            };
            
            // Mark all as read
            document.getElementById('markAllReadBtn')?.addEventListener('click', async function() {
                try {
                    const response = await fetch('/hr/notifications/mark-all-as-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        loadNotifications(currentPage);
                        updateNotificationBadge();
                    }
                } catch (error) {
                    console.error('Error marking all as read:', error);
                }
            });
            
            // Update notification badge
            async function updateNotificationBadge() {
                try {
                    const response = await fetch('/hr/notifications/unread-count');
                    const data = await response.json();
                    
                    const badge = document.getElementById('notificationBadge');
                    if (badge) {
                        badge.textContent = data.count || 0;
                        badge.style.display = data.count > 0 ? 'block' : 'none';
                    }
                } catch (error) {
                    console.error('Error updating badge:', error);
                }
            }
            
            // Expose to global scope for inline onclick handlers
            window.loadNotifications = loadNotifications;
            
            // Initial load
            loadNotifications();
        });
    </script>
</body>
</html>
