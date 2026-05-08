<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>ZenTeams | Notifications Center</title>
    <style>
        .notifications-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }

        .premium-stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            text-align: center;
        }

        .premium-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
        }

        .notification-premium-item {
            background: white;
            border-radius: 20px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            display: flex;
            gap: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .notification-premium-item:hover {
            box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.04);
            border-color: #e2e8f0;
        }

        .notification-premium-item.unread {
            background: #f8fafc;
            border-left: 4px solid #3b82f6;
        }

        .icon-box-premium {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .type-info { background: #eff6ff; color: #3b82f6; }
        .type-success { background: #f0fdf4; color: #22c55e; }
        .type-warning { background: #fffbeb; color: #f59e0b; }
        .type-danger { background: #fef2f2; color: #ef4444; }

        .pagination-premium .btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            font-weight: 600;
            border-color: #f1f5f9;
        }

        .pagination-premium .btn.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        @media (max-width: 576px) {
            .notification-premium-item { flex-direction: column; gap: 0.75rem; }
            .notification-actions { position: absolute; top: 1.25rem; right: 1.25rem; }
        }
    </style>
</head>

<body class="bg-light">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <div class="notifications-wrapper">
                <!-- Header Section -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                    <div class="text-center text-sm-start">
                        <h1 class="h2 fw-bold text-dark mb-1">Notifications Hub</h1>
                        <p class="text-secondary mb-0">Stay synchronized with project updates and team alerts</p>
                    </div>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm mt-3 mt-sm-0" id="markAllReadBtn">
                        <i class="fas fa-check-double me-2"></i>Mark All Read
                    </button>
                </div>

                <!-- Metrics Grid -->
                <div class="row g-3 mb-5 animate__animated animate__fadeInUp">
                    <div class="col-4">
                        <div class="premium-stat-card">
                            <div class="h4 fw-bold text-dark mb-1" id="totalCount">0</div>
                            <div class="smaller text-muted fw-bold text-uppercase">Total</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="premium-stat-card">
                            <div class="h4 fw-bold text-primary mb-1" id="unreadCount">0</div>
                            <div class="smaller text-muted fw-bold text-uppercase">Unread</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="premium-stat-card">
                            <div class="h4 fw-bold text-secondary mb-1" id="readCount">0</div>
                            <div class="smaller text-muted fw-bold text-uppercase">Archived</div>
                        </div>
                    </div>
                </div>

                <!-- Feed Section -->
                <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <h5 class="fw-bold text-dark mb-4 px-2">Communication Feed</h5>
                    <div id="notificationsList">
                        <!-- Loading State -->
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary opacity-50" role="status">
                                <span class="visually-hidden">Syncing...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination Controls -->
                    <div class="pagination-premium d-flex justify-content-center gap-2 mt-5 mb-4" id="paginationContainer"></div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            let currentPage = 1;
            
            async function loadNotifications(page = 1) {
                try {
                    const response = await fetch(`/project_manager/notifications/all?page=${page}`);
                    const data = await response.json();
                    
                    document.getElementById('totalCount').textContent = data.pagination?.total || 0;
                    document.getElementById('unreadCount').textContent = data.unread_count || 0;
                    document.getElementById('readCount').textContent = (data.pagination?.total || 0) - (data.unread_count || 0);
                    
                    renderNotifications(data.notifications);
                    renderPagination(data.pagination);
                    currentPage = page;
                } catch (error) {
                    console.error('Error fetching communication feed:', error);
                }
            }
            
            function renderNotifications(notifications) {
                const container = document.getElementById('notificationsList');
                if (!notifications || notifications.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-5 report-glass-card">
                            <img src="https://cdn-icons-png.flaticon.com/512/3602/3602145.png" width="80" class="opacity-25 mb-3">
                            <h6 class="text-muted fw-bold">Silence is golden. No new alerts.</h6>
                        </div>`;
                    return;
                }
                
                container.innerHTML = notifications.map(notif => {
                    const icon = getIconForType(notif.type);
                    const typeClass = getTypeClass(notif.type);
                    return `
                        <div class="notification-premium-item ${notif.is_read ? '' : 'unread'} animate__animated animate__fadeIn">
                            <div class="icon-box-premium type-${typeClass}">
                                <i class="fas ${icon}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark mb-0">${notif.title}</h6>
                                    ${!notif.is_read ? `
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm" onclick="markAsRead(${notif.id})" title="Mark as processed">
                                            <i class="fas fa-check text-primary"></i>
                                        </button>
                                    ` : ''}
                                </div>
                                <p class="text-secondary small mb-2">${notif.message}</p>
                                <div class="smaller text-muted fw-bold">
                                    <i class="far fa-clock me-1"></i>${notif.created_at}
                                </div>
                            </div>
                        </div>`;
                }).join('');
            }

            function getIconForType(type) {
                const icons = { project: 'fa-briefcase', team: 'fa-users', leave: 'fa-calendar-check', attendance: 'fa-user-clock', success: 'fa-circle-check', warning: 'fa-triangle-exclamation', danger: 'fa-circle-xmark' };
                return icons[type] || 'fa-bell';
            }

            function getTypeClass(type) {
                const classes = { success: 'success', warning: 'warning', danger: 'danger' };
                return classes[type] || 'info';
            }

            function renderPagination(pagination) {
                const container = document.getElementById('paginationContainer');
                if (!pagination || pagination.last_page <= 1) { container.innerHTML = ''; return; }
                
                let html = `<button class="btn btn-light shadow-sm" ${pagination.current_page === 1 ? 'disabled' : ''} onclick="loadNotifications(${pagination.current_page - 1})"><i class="fas fa-chevron-left"></i></button>`;
                for (let i = 1; i <= pagination.last_page; i++) {
                    if (i === 1 || i === pagination.last_page || (i >= pagination.current_page - 1 && i <= pagination.current_page + 1)) {
                        html += `<button class="btn btn-light shadow-sm ${i === pagination.current_page ? 'active' : ''}" onclick="loadNotifications(${i})">${i}</button>`;
                    } else if (i === pagination.current_page - 2 || i === pagination.current_page + 2) {
                        html += `<span class="px-2">...</span>`;
                    }
                }
                html += `<button class="btn btn-light shadow-sm" ${pagination.current_page === pagination.last_page ? 'disabled' : ''} onclick="loadNotifications(${pagination.current_page + 1})"><i class="fas fa-chevron-right"></i></button>`;
                container.innerHTML = html;
            }

            window.markAsRead = async function(id) {
                try {
                    const response = await fetch(`/project_manager/notifications/${id}/mark-as-read`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } });
                    if (response.ok) { loadNotifications(currentPage); }
                } catch (error) { console.error('Processing error:', error); }
            };

            document.getElementById('markAllReadBtn')?.addEventListener('click', async function() {
                const btn = this;
                const original = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                try {
                    const response = await fetch('/project_manager/notifications/mark-all-as-read', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } });
                    if (response.ok) { loadNotifications(currentPage); }
                } catch (e) { console.error(e); } finally { btn.disabled = false; btn.innerHTML = original; }
            });

            loadNotifications();
        });
    </script>
</body>
</html>
