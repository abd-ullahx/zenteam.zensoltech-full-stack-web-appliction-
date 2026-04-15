/**
 * Shared Notification Module
 * Used by both HR and Employee panels
 */

class NotificationManager {
    constructor(options) {
        this.badgeElement = document.getElementById(options.badgeId || 'notificationBadge');
        this.itemsElement = document.getElementById(options.itemsId || 'notificationItems');
        this.markAllBtn = document.getElementById(options.markAllBtnId || 'markAllRead');
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        this.routes = options.routes || {};
        this.apiEndpoints = options.apiEndpoints || {};
        
        this.init();
    }
    
    init() {
        if (this.markAllBtn) {
            this.markAllBtn.addEventListener('click', () => this.markAllAsRead());
        }
        
        this.fetchNotifications();
        
        // Auto-refresh every 30 seconds
        setInterval(() => this.fetchNotifications(), 30000);
    }
    
    getIcon(type) {
        const icons = {
            'leave': 'fa-calendar-alt',
            'attendance': 'fa-clock',
            'task': 'fa-tasks',
            'interview': 'fa-user-tie',
            'application': 'fa-file-alt',
            'info': 'fa-info-circle',
            'success': 'fa-check-circle',
            'warning': 'fa-exclamation-triangle',
            'error': 'fa-times-circle',
            'manual_attendance': 'fa-edit',
            'candidate': 'fa-user-plus'
        };
        return icons[type] || 'fa-bell';
    }
    
    updateBadge(count) {
        if (!this.badgeElement) return;
        
        if (count > 0) {
            this.badgeElement.textContent = count > 99 ? '99+' : count;
            this.badgeElement.style.display = 'block';
        } else {
            this.badgeElement.style.display = 'none';
        }
    }
    
    async fetchNotifications() {
        try {
            const dropdown = document.getElementById('notificationDropdown');
            const isOpen = dropdown?.getAttribute('aria-expanded') === 'true';
            
            // Don't update UI if dropdown is open (avoid disruption)
            if (isOpen) return;
            
            const response = await fetch(this.apiEndpoints.list);
            const data = await response.json();
            
            this.updateBadge(data.unread_count);
            this.render(data.notifications);
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    }
    
    render(notifications) {
        if (!this.itemsElement) return;
        
        if (notifications.length === 0) {
            this.itemsElement.innerHTML = `
                <div class="text-center py-4 px-3">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                        <i class="fas fa-bell-slash" style="font-size: 24px; color: #9ca3af;"></i>
                    </div>
                    <h6 style="font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 6px;">No notifications yet</h6>
                    <p style="font-size: 12px; color: #9ca3af; margin-bottom: 0; line-height: 1.5;">You're all caught up!<br>New notifications will appear here.</p>
                </div>
            `;
            return;
        }
        
        // Show only 5 latest notifications
        const latest = notifications.slice(0, 5);
        this.itemsElement.innerHTML = latest.map(notif => `
            <div class="notification-item ${notif.is_read ? '' : 'unread'}" 
                 data-notification-id="${notif.id}" 
                 data-notification-data='${JSON.stringify(notif.data || {})}'
                 data-notification-type="${notif.type}"
                 style="cursor: pointer;">
                <div class="notification-item-icon ${notif.type}">
                    <i class="fas ${this.getIcon(notif.type)}"></i>
                </div>
                <div class="notification-item-content">
                    <div class="notification-item-title">${notif.title}</div>
                    <div class="notification-item-text">${notif.message}</div>
                    <div class="notification-item-time">${notif.created_at}</div>
                </div>
                ${notif.is_read ? '' : '<span class="unread-indicator"></span>'}
            </div>
        `).join('');
        
        // Add click handlers
        this.itemsElement.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', (e) => this.handleClick(e, item));
        });
    }
    
    async handleClick(event, item) {
        const notifId = item.dataset.notificationId;
        const notifData = JSON.parse(item.dataset.notificationData || '{}');
        const notifType = item.dataset.notificationType;
        
        await this.markAsRead(notifId);
        
        item.classList.remove('unread');
        const indicator = item.querySelector('.unread-indicator');
        if (indicator) indicator.remove();
        
        // Navigate
        const route = this.routes[notifType] || this.routes.default;
        if (route) {
            window.location.href = route;
        }
    }
    
    async markAsRead(notificationId) {
        try {
            const url = this.apiEndpoints.markAsRead.replace(':notification', notificationId);
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            if (data.success) {
                this.updateBadge(data.unread_count);
            }
        } catch (error) {
            console.error('Error marking as read:', error);
        }
    }
    
    async markAllAsRead() {
        try {
            const response = await fetch(this.apiEndpoints.markAllAsRead, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            if (data.success) {
                this.updateBadge(0);
                this.itemsElement.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.remove('unread');
                    const indicator = item.querySelector('.unread-indicator');
                    if (indicator) indicator.remove();
                });
            }
        } catch (error) {
            console.error('Error marking all as read:', error);
        }
    }
}

// Export for use in panel-specific files
window.NotificationManager = NotificationManager;
