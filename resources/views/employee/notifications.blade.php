@extends('layouts.employee')

@section('title', 'Notifications')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Notifications</h1>
            <p class="text-secondary small mb-0">Manage your alerts and stay updated with your latest team activities.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <button class="btn btn-outline-primary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold" id="markAllReadBtn">
                <i class="fas fa-check-double me-2"></i> Mark All Read
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <!-- Total -->
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light shadow-sm">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Total</h6>
                        <div class="h4 fw-bold text-dark mb-0" id="totalCount">0</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Unread -->
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all border-start border-primary border-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary shadow-sm">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Unread</h6>
                        <div class="h4 fw-bold text-primary mb-0" id="unreadCount">0</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Read -->
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-green-light shadow-sm">
                        <i class="fas fa-envelope-open"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Read</h6>
                        <div class="h4 fw-bold text-dark mb-0" id="readCount">0</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Needed -->
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all border-start border-warning border-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-light shadow-sm">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Alerts</h6>
                        <div class="h4 fw-bold text-warning mb-0" id="actionCount">0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Content -->
    <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h5 class="fw-bold text-dark mb-0">Activity Timeline</h5>
            </div>
            <div class="card-body p-0">
                <div id="notificationsList">
                    <!-- Notifications will be loaded here -->
                    <div class="p-5 text-center">
                        <div class="spinner-border text-primary opacity-50" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-secondary mt-3">Syncing your notifications...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div id="paginationContainer" class="d-flex justify-content-center mb-5"></div>
    </div>
</div>
@endsection

@push('scripts')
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
                    <div class="p-5 text-center">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 100px; height: 100px;">
                            <i class="fas fa-bell-slash fa-4x text-secondary opacity-25"></i>
                        </div>
                        <h4 class="fw-bold text-dark">No notifications yet</h4>
                        <p class="text-secondary mx-auto" style="max-width: 400px;">When you receive updates or alerts, they will appear here in your activity timeline.</p>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = notifications.map(notif => {
                const iconClass = getIconClass(notif.type, notif.data);
                const iconColor = getIconColor(notif.type, notif.data);
                const itemClass = notif.is_read ? 'read bg-white opacity-75' : (notif.requires_action ? 'action-needed border-start border-4 border-warning bg-warning bg-opacity-5' : 'unread border-start border-4 border-primary bg-primary bg-opacity-5');
                
                return `
                    <div class="notification-item p-4 border-bottom hover-row transition-all cursor-pointer ${itemClass}" data-notification-id="${notif.id}">
                        <div class="d-flex align-items-start gap-4">
                            <div class="rounded-4 d-flex align-items-center justify-content-center shadow-sm" style="width: 52px; height: 52px; flex-shrink: 0; background: ${iconColor}15; color: ${iconColor}; border: 1px solid ${iconColor}25;">
                                <i class="fas ${iconClass} fs-5"></i>
                            </div>
                            <div class="flex-grow-1 min-width-0">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-2 gap-2">
                                    <h6 class="fw-bold text-dark mb-0">${notif.title}</h6>
                                    <span class="text-secondary extra-small fw-bold text-uppercase tracking-wider bg-light px-2 py-1 rounded">
                                        <i class="far fa-clock me-1"></i>${notif.created_at}
                                    </span>
                                </div>
                                <p class="text-secondary small mb-0 lh-base">${notif.message}</p>
                            </div>
                            <div class="notification-status-indicator mt-1">
                                ${notif.is_read ? '' : '<div class="notification-dot rounded-circle bg-primary shadow-sm" style="width: 12px; height: 12px; border: 2px solid white;"></div>'}
                            </div>
                        </div>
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
                    this.classList.remove('unread', 'action-needed', 'bg-primary', 'bg-warning', 'bg-opacity-5', 'border-primary', 'border-warning');
                    this.classList.add('read', 'opacity-75', 'border-start-0');
                    const dot = this.querySelector('.notification-dot');
                    if(dot) dot.remove();
                    
                    // Reload stats
                    loadNotifications(currentPage);
                });
            });
        }
        
        // Get icon class based on notification type
        function getIconClass(type, data) {
            if (data?.project_id) return 'fa-folder-open';
            if (data?.task_id) return 'fa-tasks';
            if (data?.leave_request_id) return 'fa-calendar-check';
            if (data?.attendance_id || data?.correction_id) return 'fa-fingerprint';
            if (data?.application_id || data?.interview_id) return 'fa-briefcase';
            if (data?.daily_update_id) return 'fa-clipboard-list';
            if (type === 'success') return 'fa-check-circle';
            if (type === 'warning') return 'fa-exclamation-triangle';
            return 'fa-bell';
        }
        
        // Get icon color
        function getIconColor(type, data) {
            if (data?.leave_request_id) return '#10b981'; // Green
            if (data?.task_id) return '#3b82f6'; // Blue
            if (data?.project_id) return '#8b5cf6'; // Purple
            if (type === 'warning' || type === 'action') return '#f59e0b'; // Orange
            if (type === 'success') return '#10b981';
            return '#4f46e5';
        }
        
        // Render pagination
        function renderPagination(pagination) {
            const container = document.getElementById('paginationContainer');
            
            if (!pagination || pagination.last_page <= 1) {
                container.innerHTML = '';
                return;
            }
            
            let html = '<nav><ul class="pagination pagination-md gap-2">';
            
            // Previous button
            html += `<li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                <a class="page-link border shadow-sm rounded-pill px-3 fw-bold bg-white text-dark h-100 d-flex align-items-center" href="#" data-page="${pagination.current_page - 1}"><i class="fas fa-chevron-left me-2 small"></i> Prev</a>
            </li>`;
            
            for (let i = 1; i <= pagination.last_page; i++) {
                if (i === 1 || i === pagination.last_page || (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
                    html += `<li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                        <a class="page-link border shadow-sm rounded-circle d-flex align-items-center justify-content-center mx-1 ${i === pagination.current_page ? 'btn-primary' : 'bg-white text-dark'}" style="width: 40px; height: 40px;" href="#" data-page="${i}">${i}</a>
                    </li>`;
                } else if (i === 2 || i === pagination.last_page - 1) {
                    html += `<li class="page-item disabled"><span class="page-link border-0 bg-transparent">...</span></li>`;
                }
            }
            
            // Next button
            html += `<li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                <a class="page-link border shadow-sm rounded-pill px-3 fw-bold bg-white text-dark h-100 d-flex align-items-center" href="#" data-page="${pagination.current_page + 1}">Next <i class="fas fa-chevron-right ms-2 small"></i></a>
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
                        window.scrollTo({ top: 0, behavior: 'smooth' });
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
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                
                await fetch('/employee/notifications/mark-all-as-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                });
                
                // Update all items to read state
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.remove('unread', 'action-needed', 'bg-primary', 'bg-warning', 'bg-opacity-5', 'border-primary', 'border-warning');
                    item.classList.add('read', 'opacity-75', 'border-start-0');
                    const dot = item.querySelector('.notification-dot');
                    if(dot) dot.remove();
                });
                
                // Reload stats
                loadNotifications(currentPage);
                
                btn.innerHTML = '<i class="fas fa-check me-2"></i> Updated';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 1500);
            } catch (error) {
                console.error('Failed to mark all as read:', error);
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
        
        // Initial load
        loadNotifications();
    });
</script>

<style>
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .cursor-pointer { cursor: pointer; }
    .hover-row:hover { background-color: rgba(79, 70, 229, 0.02) !important; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
    .pagination .page-link:hover { border-color: #4f46e5; color: #4f46e5; }
    .pagination .active .page-link { background-color: #4f46e5 !important; border-color: #4f46e5 !important; color: white !important; }
    .notification-item { transition: all 0.3s ease; }
</style>
@endpush
