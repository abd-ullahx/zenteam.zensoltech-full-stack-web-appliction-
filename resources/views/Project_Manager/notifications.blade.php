<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <title>Notifications | Project Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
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
        
        .notification-text {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.5;
        }
        
        .notification-time {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        
        .notification-actions {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .action-btn.mark-read {
            background: #f3f4f6;
            color: #6b7280;
        }
        
        .action-btn.mark-read:hover {
            background: #e5e7eb;
        }
        
        .notification-empty {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }
        
        .notification-empty i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #d1d5db;
        }
        
        .pagination-container {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }
        
        .pagination-btn {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 8px;
            font-size: 14px;
            color: #374151;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .pagination-btn:hover:not(:disabled) {
            background: #f9fafb;
        }
        
        .pagination-btn.active {
            background: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
        }
        
        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content">
        <div class="container-fluid animate-pro">
            <div class="notifications-container">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 fw-semibold">Notifications</h4>
                    <button class="mark-all-btn" id="markAllReadBtn">
                        <i class="fas fa-check-double me-1"></i> Mark all as read
                    </button>
                </div>
                
                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stats-card total">
                            <div class="stats-number" id="totalCount">0</div>
                            <div class="stats-label">Total Notifications</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card unread">
                            <div class="stats-number" id="unreadCount">0</div>
                            <div class="stats-label">Unread</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card read">
                            <div class="stats-number" id="readCount">0</div>
                            <div class="stats-label">Read</div>
                        </div>
                    </div>
                </div>
                
                <!-- Notifications List -->
                <div class="section-header">
                    <h5 class="section-title">All Notifications</h5>
                </div>
                
                <div id="notificationsList">
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notifications yet</p>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="pagination-container" id="paginationContainer"></div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            let currentPage = 1;
            
            // Load notifications
            async function loadNotifications(page = 1) {
                try {
                    const response = await fetch(`/project_manager/notifications/all?page=${page}`);
                    const data = await response.json();
                    
                    // Update stats
                    document.getElementById('totalCount').textContent = data.pagination?.total || 0;
                    document.getElementById('unreadCount').textContent = data.unread_count || 0;
                    document.getElementById('readCount').textContent = 
                        (data.pagination?.total || 0) - (data.unread_count || 0);
                    
                    // Render notifications
                    renderNotifications(data.notifications);
                    
                    // Render pagination
                    renderPagination(data.pagination);
                    
                    currentPage = page;
                } catch (error) {
                    console.error('Error loading notifications:', error);
                }
            }
            
            // Render notifications
            function renderNotifications(notifications) {
                const container = document.getElementById('notificationsList');
                
                if (!notifications || notifications.length === 0) {
                    container.innerHTML = `
                        <div class="notification-empty">
                            <i class="fas fa-bell-slash"></i>
                            <p>No notifications yet</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = notifications.map(notification => {
                    const iconClass = getIconForType(notification.type);
                    const typeClass = getTypeClass(notification.type);
                    
                    return `
                        <div class="notification-item ${notification.is_read ? '' : 'unread'}">
                            <div class="notification-icon ${typeClass}">
                                <i class="fas ${iconClass}"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">${notification.title}</div>
                                <div class="notification-text">${notification.message}</div>
                                <div class="notification-time">
                                    <i class="fas fa-clock me-1"></i> ${notification.created_at}
                                </div>
                            </div>
                            ${!notification.is_read ? `
                                <div class="notification-actions">
                                    <button class="action-btn mark-read" onclick="markAsRead(${notification.id})" title="Mark as read">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    `;
                }).join('');
            }
            
            // Get icon for notification type
            function getIconForType(type) {
                if (type === 'project' || type === 'project_attachment') return 'fa-briefcase';
                if (type === 'task') return 'fa-tasks';
                if (type === 'team') return 'fa-users';
                if (type === 'leave') return 'fa-calendar-alt';
                if (type === 'attendance') return 'fa-clock';
                if (type === 'report') return 'fa-chart-line';
                if (type === 'success') return 'fa-check-circle';
                if (type === 'warning') return 'fa-exclamation-triangle';
                if (type === 'danger') return 'fa-times-circle';
                if (type === 'info') return 'fa-info-circle';
                return 'fa-bell';
            }
            
            // Get CSS class for notification type
            function getTypeClass(type) {
                if (type === 'success') return 'success';
                if (type === 'warning') return 'warning';
                if (type === 'danger') return 'danger';
                if (type === 'info') return 'info';
                return 'info';
            }
            
            // Render pagination
            function renderPagination(pagination) {
                const container = document.getElementById('paginationContainer');
                
                if (!pagination || !pagination.last_page || pagination.last_page <= 1) {
                    container.innerHTML = '';
                    return;
                }
                
                let html = `
                    <button class="pagination-btn" ${pagination.current_page === 1 ? 'disabled' : ''} onclick="loadNotifications(${pagination.current_page - 1})">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                `;
                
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
                    <button class="pagination-btn" ${pagination.current_page === pagination.last_page ? 'disabled' : ''} onclick="loadNotifications(${pagination.current_page + 1})">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                `;
                
                container.innerHTML = html;
            }
            
            // Mark notification as read
            window.markAsRead = async function(notificationId) {
                try {
                    const response = await fetch(`/project_manager/notifications/${notificationId}/mark-as-read`, {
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
                    console.error('Error marking notification as read:', error);
                }
            };
            
            // Mark all as read
            document.getElementById('markAllReadBtn')?.addEventListener('click', async function() {
                const btn = this;
                const originalText = btn.innerHTML;
                
                try {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Marking...';
                    
                    const response = await fetch('/project_manager/notifications/mark-all-as-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        // Update all items in DOM to read state immediately
                        document.querySelectorAll('.notification-item').forEach(item => {
                            item.classList.remove('unread');
                            const actions = item.querySelector('.notification-actions');
                            if (actions) actions.remove();
                        });
                        
                        loadNotifications(currentPage);
                        updateNotificationBadge();
                        
                        btn.innerHTML = '<i class="fas fa-check me-1"></i> Marked!';
                    }
                } catch (error) {
                    console.error('Error marking all as read:', error);
                    btn.innerHTML = '<i class="fas fa-times me-1"></i> Failed';
                } finally {
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 1500);
                }
            });
            
            // Update notification badge
            async function updateNotificationBadge() {
                try {
                    const response = await fetch('/project_manager/notifications/list');
                    const data = await response.json();
                    
                    const badge = document.getElementById('notificationBadge');
                    if (badge) {
                        badge.textContent = data.unread_count || 0;
                        badge.style.display = data.unread_count > 0 ? 'block' : 'none';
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
