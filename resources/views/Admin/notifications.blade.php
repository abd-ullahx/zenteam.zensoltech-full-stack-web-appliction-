<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Notifications Center | ZenTeams Admin</title>
</head>
<body class="bg-dashboard-premium">
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div class="page-header mb-0 animate__animated animate__fadeInLeft">
                    <h2 class="page-title fw-bold" style="color: #1e293b;">Notifications Center</h2>
                    <p class="text-muted small">Stay updated with the latest system activities, requests, and approvals</p>
                </div>
                <button class="btn btn-light border animate__animated animate__fadeInRight shadow-sm rounded-pill" id="markAllBtnPage" style="padding: 8px 20px;">
                    <i class="fas fa-check-double me-2 text-primary"></i> Mark all as read
                </button>
            </div>

            <!-- Stats Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="stat-card-premium text-center h-100">
                        <div class="text-primary mb-1" style="font-size: 24px; font-weight: 700;" id="totalCount">{{ $stats['total'] ?? 0 }}</div>
                        <div class="text-muted small fw-semibold uppercase tracking-wider" style="font-size: 11px;">Total Received</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="stat-card-premium text-center h-100">
                        <div class="text-info mb-1" style="font-size: 24px; font-weight: 700;" id="unreadCount">{{ $stats['unread'] ?? 0 }}</div>
                        <div class="text-muted small fw-semibold uppercase tracking-wider" style="font-size: 11px;">Unread</div>
                    </div>
                </div>
                <div class="col-12 col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <div class="stat-card-premium text-center h-100">
                        <div class="text-warning mb-1" style="font-size: 24px; font-weight: 700;" id="actionCount">{{ $stats['action_required'] ?? 0 }}</div>
                        <div class="text-muted small fw-semibold uppercase tracking-wider" style="font-size: 11px;">Action Required</div>
                    </div>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="chart-container-premium p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.4s; background: white; border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.5); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);">
                <div id="notificationsList">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div id="paginationContainer" class="d-flex justify-content-center mt-4"></div>
            </div>
        </div>
    </main>

    <style>
        .notification-item {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }
        
        .notification-item:hover {
            box-shadow: 0 10px 20px rgba(0,0,0,0.06);
            transform: translateY(-2px);
            border-color: #cbd5e1;
        }
        
        .notification-item.unread {
            border-left: 4px solid #3b82f6;
            background: #eff6ff;
        }
        
        .notification-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }
        
        .icon-leave { background: #eff6ff; color: #3b82f6; }
        .icon-attendance { background: #f0fdf4; color: #10b981; }
        .icon-interview { background: #faf5ff; color: #8b5cf6; }
        .icon-system { background: #fef2f2; color: #ef4444; }
        .icon-announcement { background: #fffbeb; color: #f59e0b; }
        
        .notification-content { flex-grow: 1; }
        .notification-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .notification-title { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 0; }
        .notification-time { font-size: 12px; color: #94a3b8; }
        .notification-desc { font-size: 14px; color: #475569; margin-bottom: 12px; line-height: 1.5; }
        .notification-meta { display: flex; gap: 16px; align-items: center; }
        .meta-tag { font-size: 12px; font-weight: 500; color: #64748b; display: flex; align-items: center; gap: 6px; }
        .action-link { font-size: 13px; font-weight: 600; color: #3b82f6; text-decoration: none; }
        .action-link:hover { text-decoration: underline; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const notificationsList = document.getElementById('notificationsList');
            const paginationContainer = document.getElementById('paginationContainer');
            const markAllBtnPage = document.getElementById('markAllBtnPage');
            
            let currentPage = 1;

            window.fetchNotifications = function() {
                const url = new URL('{{ route('admin.notifications.all') }}');
                url.searchParams.append('page', currentPage);

                notificationsList.style.opacity = '0.5';

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    notificationsList.innerHTML = data.html;
                    paginationContainer.innerHTML = data.pagination;
                    notificationsList.style.opacity = '1';
                    
                    if (data.stats) {
                        document.getElementById('totalCount').textContent = data.stats.total;
                        document.getElementById('unreadCount').textContent = data.stats.unread;
                        document.getElementById('actionCount').textContent = data.stats.action_required;
                    }

                    bindNotificationEvents();
                    bindPaginationEvents();
                })
                .catch(error => {
                    console.error('Error fetching notifications:', error);
                    notificationsList.innerHTML = '<div class="text-center py-5 text-danger">Failed to load notifications.</div>';
                    notificationsList.style.opacity = '1';
                });
            }

            function bindNotificationEvents() {
                notificationsList.querySelectorAll('.notification-item.unread').forEach(item => {
                    item.addEventListener('click', function() {
                        const id = this.dataset.id;
                        markAsRead(id, this);
                    });
                });
            }

            function bindPaginationEvents() {
                paginationContainer.querySelectorAll('.page-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (!this.href || this.href === '#') return;
                        const url = new URL(this.href);
                        currentPage = url.searchParams.get('page') || 1;
                        fetchNotifications();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                });
            }

            function markAsRead(id, element) {
                fetch(`/admin/notifications/${id}/mark-as-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        element.classList.remove('unread');
                        const unreadCountEl = document.getElementById('unreadCount');
                        unreadCountEl.textContent = Math.max(0, parseInt(unreadCountEl.textContent) - 1);
                        
                        // Update global notification badge if exists
                        const badge = document.getElementById('notificationBadge');
                        if (badge) {
                            const count = parseInt(badge.textContent) - 1;
                            badge.textContent = count > 0 ? count : '0';
                            if (count <= 0) badge.style.display = 'none';
                        }
                    }
                });
            }

            markAllBtnPage.addEventListener('click', function() {
                fetch('{{ route('admin.notifications.mark-all-as-read') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        fetchNotifications();
                        
                        // Update global notification badge
                        const badge = document.getElementById('notificationBadge');
                        if (badge) {
                            badge.textContent = '0';
                            badge.style.display = 'none';
                        }
                    }
                });
            });

            fetchNotifications();
        });
    </script>
</body>
</html>
