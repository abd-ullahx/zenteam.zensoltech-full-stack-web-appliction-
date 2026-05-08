@extends('layouts.hr')

@section('title', 'Notifications | ZenTeams HR')

@section('content')
<div class="notifications-container animate__animated animate__fadeIn">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="page-header mb-0 animate__animated animate__fadeInLeft">
            <h2 class="page-title">Notifications Center</h2>
            <p class="page-subtitle">Stay updated with the latest activities and requests</p>
        </div>
        <button class="btn btn-light border animate__animated animate__fadeInRight" id="markAllBtnPage">
            <i class="fas fa-check-double me-2 text-primary"></i> Mark all as read
        </button>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <div class="card border-0 shadow-sm p-3 text-center h-100">
                <div class="text-primary mb-1" style="font-size: 24px; font-weight: 700;" id="totalCount">{{ $stats['total'] ?? 0 }}</div>
                <div class="text-muted small fw-semibold uppercase tracking-wider" style="font-size: 11px;">Total Received</div>
            </div>
        </div>
        <div class="col-6 col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
            <div class="card border-0 shadow-sm p-3 text-center h-100">
                <div class="text-info mb-1" style="font-size: 24px; font-weight: 700;" id="unreadCount">{{ $stats['unread'] ?? 0 }}</div>
                <div class="text-muted small fw-semibold uppercase tracking-wider" style="font-size: 11px;">Unread</div>
            </div>
        </div>
        <div class="col-12 col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
            <div class="card border-0 shadow-sm p-3 text-center h-100">
                <div class="text-warning mb-1" style="font-size: 24px; font-weight: 700;" id="actionCount">{{ $stats['action_required'] ?? 0 }}</div>
                <div class="text-muted small fw-semibold uppercase tracking-wider" style="font-size: 11px;">Action Required</div>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div id="notificationsList" class="animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div id="paginationContainer" class="mt-4 mb-5 animate__animated animate__fadeInUp" style="animation-delay: 0.5s"></div>
</div>

<style>
    .notification-item {
        background: #fff;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }
    
    .notification-item:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }
    
    .notification-item.unread {
        border-left: 4px solid #3b82f6;
        background: #f8fbff;
    }
    
    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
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
    .notification-header { display: flex; justify-content: space-between; margin-bottom: 4px; }
    .notification-title { font-size: 15px; font-weight: 600; color: #111827; margin-bottom: 0; }
    .notification-time { font-size: 12px; color: #9ca3af; }
    .notification-desc { font-size: 14px; color: #4b5563; margin-bottom: 8px; line-height: 1.5; }
    .notification-meta { display: flex; gap: 16px; align-items: center; }
    .meta-tag { font-size: 12px; font-weight: 500; color: #6b7280; display: flex; align-items: center; gap: 4px; }
    .action-link { font-size: 13px; font-weight: 600; color: #3b82f6; text-decoration: none; }
    .action-link:hover { text-decoration: underline; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notificationsList = document.getElementById('notificationsList');
        const paginationContainer = document.getElementById('paginationContainer');
        const markAllBtnPage = document.getElementById('markAllBtnPage');
        
        let currentPage = 1;

        window.fetchNotifications = function() {
            const url = new URL('{{ route('hr.notifications.all') }}');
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
            fetch(`/hr/notifications/${id}/mark-as-read`, {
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
            fetch('{{ route('hr.notifications.mark-all-as-read') }}', {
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
                    if (window.uiManager) {
                        window.uiManager.showToast('All notifications marked as read', 'success');
                    }
                    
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
@endpush
