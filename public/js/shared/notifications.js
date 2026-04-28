/**
 * Shared Notification Module
 * Used by both HR and Employee panels
 */

// Prevent re-declaration if already loaded
if (typeof window.NotificationManager !== 'undefined') {
    // Already loaded, skip
} else {

class NotificationManager {
    constructor(options) {
        // Prevent multiple instances on same page
        if (window.notificationManagerInstance) {
            return window.notificationManagerInstance;
        }
        
        this.badgeElement = document.getElementById(options.badgeId || 'notificationBadge');
        this.itemsElement = document.getElementById(options.itemsId || 'notificationItems');
        this.markAllBtn = document.getElementById(options.markAllBtnId || 'markAllRead');
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        this.routes = options.routes || {};
        this.apiEndpoints = options.apiEndpoints || {};
        this.webSocketSubscribed = false; // Track subscription status
        this.initialized = false; // Track init status
        
        // Load shown notification IDs from localStorage
        const storedShownIds = localStorage.getItem('shownNotificationIds');
        this.shownNotificationIds = storedShownIds ? new Set(JSON.parse(storedShownIds)) : new Set();
        
        window.notificationManagerInstance = this;
        this.init();
    }
    
    init() {
        // Prevent duplicate initialization
        if (this.initialized) {
            return;
        }
        this.initialized = true;
        
        if (this.markAllBtn) {
            // Remove any existing listeners to prevent duplicates
            this.markAllBtn.removeEventListener('click', this.markAllHandler);
            this.markAllHandler = () => this.markAllAsRead();
            this.markAllBtn.addEventListener('click', this.markAllHandler);
        }
        
        this.fetchNotifications();
        
        // Initialize WebSocket for real-time updates
        this.initWebSocket();
        
        // Auto-refresh every 30 seconds as fallback (only when page is visible)
        setInterval(() => {
            if (!document.hidden) {
                this.fetchNotifications();
            }
        }, 30000);
        
        // Refresh immediately when page becomes visible
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.fetchNotifications();
            }
        });
    }
    
    /**
     * Initialize WebSocket connection for real-time updates
     */
    initWebSocket() {
        // Prevent double subscription
        if (this.webSocketSubscribed) {
            return;
        }
        
        // Wait for Echo to be available
        const checkAndSubscribe = () => {
            if (this.webSocketSubscribed) return; // Double-check
            
            if (typeof window.Echo !== 'undefined' && window.Echo.socketId) {
                this.subscribeToNotifications();
            } else if (typeof window.Pusher !== 'undefined') {
                // Echo not initialized yet, try to initialize it
                this.initializeEcho();
            } else {
                // Pusher not loaded yet, retry after delay
                setTimeout(checkAndSubscribe, 1000);
            }
        };
        
        // Start checking after short delay
        setTimeout(checkAndSubscribe, 500);
        
        // Request browser notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }
    
    /**
     * Initialize Laravel Echo with Pusher
     */
    initializeEcho() {
        try {
            const wsHost = window.location.hostname;
            const wsPort = 8080;
            
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: 'local',
                cluster: 'mt1',
                wsHost: wsHost,
                wsPort: wsPort,
                wssPort: wsPort,
                forceTLS: false,
                disableStats: true,
                enabledTransports: ['ws', 'wss']
            });
            
            this.subscribeToNotifications();
        } catch (error) {
            // Silent fail - fallback to polling will handle notifications
        }
    }
    
    /**
     * Subscribe to user-specific notification channel
     */
    subscribeToNotifications() {
        if (this.webSocketSubscribed) {
            return;
        }
        
        const currentUserId = this.getCurrentUserId();
        if (!currentUserId) {
            return;
        }
        
        this.webSocketSubscribed = true;
        
        // Subscribe to private user channel
        window.Echo.private(`App.Models.User.${currentUserId}`)
            .notification((notification) => {
                this.handleRealTimeNotification(notification);
            })
            .listen('.notification.read', (e) => {
                this.fetchNotifications();
            })
            .listen('.notification.read-all', (e) => {
                this.updateBadge(0);
                this.render([]);
            });
    }
    
    /**
     * Get current user ID from meta tag or data attribute
     */
    getCurrentUserId() {
        // Try to get from meta tag
        const metaUserId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');
        if (metaUserId) return parseInt(metaUserId);
        
        // Try to get from body data attribute
        const bodyUserId = document.body.dataset.userId;
        if (bodyUserId) return parseInt(bodyUserId);
        
        // Try to get from authenticated user in global scope
        if (window.authenticatedUserId) return window.authenticatedUserId;
        
        return null;
    }
    
    /**
     * Handle real-time notification from WebSocket
     */
    handleRealTimeNotification(notification) {
        // Validate notification data
        if (!notification || !notification.id) {
            return;
        }
        
        // Simple check: if any modal is open, don't show notifications
        if (this.isAnyModalOpen()) {
            return; // User sees messages directly in modal
        }

        // Suppress project/chat notifications if that project chat is currently active
        const activeProjectId = window.notificationContext?.type === 'project' && window.notificationContext?.active
            ? String(window.notificationContext.id)
            : null;
        const notifProjectId = this.getProjectIdFromNotification(notification);
        if (activeProjectId && notifProjectId && String(notifProjectId) === activeProjectId) {
            return;
        }
        
        // Update badge count
        const currentCount = parseInt(this.badgeElement?.textContent || '0');
        this.updateBadge(currentCount + 1);
        
        // Add notification to top of list
        this.addNotificationToTop(notification);
        
        // Show browser notification if permitted
        if ('Notification' in window && Notification.permission === 'granted') {
            // Modal might have opened after the event was received
            if (this.isAnyModalOpen()) return;
            this.showBrowserNotification(notification);
        }
        
        // Show toast notification with type-based styling (only if not already shown)
        if (!this.shownNotificationIds.has(notification.id)) {
            // Modal might have opened after the event was received
            if (this.isAnyModalOpen()) return;
            this.shownNotificationIds.add(notification.id);
            // Save to localStorage
            localStorage.setItem('shownNotificationIds', JSON.stringify([...this.shownNotificationIds]));
            
            if (window.uiManager && window.uiManager.showToast) {
                const toastType = this.getToastType(notification.type);
                window.uiManager.showToast(notification.message || 'New notification received', toastType, {
                    title: notification.title || 'New Notification',
                    duration: 6000
                });
            } else {
                // Fallback: create simple toast if uiManager not available
                this.showFallbackToast(notification);
            }
        }
    }
    
    /**
     * Simple check if any modal is open
     */
    isAnyModalOpen() {
        // Check for any open modal (Bootstrap modals have .show class)
        const openModals = document.querySelectorAll('.modal.show');
        return openModals.length > 0;
    }
    
    /**
     * Extract project ID from notification data
     */
    getProjectIdFromNotification(notification) {
        // Check various possible locations for project ID
        if (notification.data?.project_id) {
            return notification.data.project_id;
        }
        if (notification.project_id) {
            return notification.project_id;
        }
        if (notification.data?.type === 'project' && notification.data?.id) {
            return notification.data.id;
        }
        
        // Check for project-related notifications with different field names
        if (notification.type === 'project' && notification.data?.project_id) {
            return notification.data.project_id;
        }
        if (notification.type === 'project_update' && notification.data?.project_id) {
            return notification.data.project_id;
        }
        if (notification.type === 'chat' && notification.data?.project_id) {
            return notification.data.project_id;
        }
        
        // Try to extract from message/title if it contains project info
        const projectMatch = (notification.title || notification.message || '')?.match(/project[:\s]+(\d+)/i);
        if (projectMatch) {
            return parseInt(projectMatch[1]);
        }
        
        // Check if notification context window has project info
        if (window.notificationContext && window.notificationContext.type === 'project' && window.notificationContext.id) {
            return window.notificationContext.id;
        }
        
        // Log for debugging
        console.log('Could not extract project ID from notification:', notification);
        
        return null;
    }
    
    /**
     * Show fallback toast when uiManager is not available
     */
    showFallbackToast(notification) {
        // Create toast container if not exists
        let container = document.getElementById('notification-toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notification-toast-container';
            container.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:300px;max-width:400px;';
            document.body.appendChild(container);
        }
        
        // Create toast element
        const toast = document.createElement('div');
        const typeColors = {
            'success': '#10B981',
            'error': '#EF4444',
            'warning': '#F59E0B',
            'info': '#3B82F6',
            'interview': '#8B5CF6',
            'application': '#10B981'
        };
        const bgColor = typeColors[notification.type] || '#3B82F6';
        
        toast.style.cssText = `
            background: white;
            border-left: 4px solid ${bgColor};
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 16px;
            margin-bottom: 10px;
            animation: slideInRight 0.3s ease;
            font-family: system-ui, -apple-system, sans-serif;
        `;
        
        toast.innerHTML = `
            <div style="display:flex;align-items:start;gap:12px;">
                <div style="flex:1;">
                    <div style="font-weight:600;color:#1f2937;margin-bottom:4px;">${notification.title || 'New Notification'}</div>
                    <div style="font-size:14px;color:#6b7280;line-height:1.4;">${notification.message || 'You have a new notification'}</div>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" style="background:none;border:none;cursor:pointer;padding:0;color:#9ca3af;font-size:18px;line-height:1;">&times;</button>
            </div>
        `;
        
        container.appendChild(toast);
        
        // Auto remove after 6 seconds
        setTimeout(() => {
            if (toast.parentElement) {
                toast.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }
        }, 6000);
    }
    
    /**
     * Get toast type based on notification type
     */
    getToastType(notificationType) {
        const typeMap = {
            'success': 'success',
            'error': 'error',
            'warning': 'warning',
            'info': 'info',
            'interview': 'info',
            'application': 'success',
            'selected': 'success',
            'shortlisted': 'success',
            'rejected': 'warning',
            'task': 'info',
            'leave': 'info',
            'attendance': 'info',
            'alert': 'warning'
        };
        return typeMap[notificationType] || 'info';
    }
    
    /**
     * Show browser notification
     */
    showBrowserNotification(notification) {
        try {
            new Notification(notification.title || 'New Notification', {
                body: notification.message || '',
                icon: '/images/zenteams.png',
                badge: '/images/zenteams.png',
                tag: `notification-${notification.id}`,
                requireInteraction: false
            });
        } catch (error) {
            console.error('Failed to show browser notification:', error);
        }
    }
    
    /**
     * Add a single notification to the top of the list
     */
    addNotificationToTop(notification) {
        if (!this.itemsElement) return;
        
        // Check if empty state exists and remove it
        const emptyState = this.itemsElement.querySelector('.notification-empty');
        if (emptyState) {
            emptyState.remove();
        }
        
        // Create notification HTML
        const notifHtml = `
            <div class="notification-item unread" 
                 data-notification-id="${notification.id}" 
                 data-notification-data='${JSON.stringify(notification.data || {})}'
                 data-notification-type="${notification.type}"
                 style="cursor: pointer; animation: slideIn 0.3s ease;">
                <div class="notification-item-icon ${notification.type}">
                    <i class="fas ${this.getIcon(notification)}"></i>
                </div>
                <div class="notification-item-content">
                    <div class="notification-item-title">${notification.title}</div>
                    <div class="notification-item-text">${notification.message}</div>
                    <div class="notification-item-time">Just now</div>
                </div>
                <span class="unread-indicator"></span>
            </div>
        `;
        
        // Insert at top
        this.itemsElement.insertAdjacentHTML('afterbegin', notifHtml);
        
        // Add click handler to new item
        const newItem = this.itemsElement.firstElementChild;
        newItem.addEventListener('click', (e) => this.handleClick(e, newItem));
        
        // Keep only 5 notifications in dropdown
        const items = this.itemsElement.querySelectorAll('.notification-item');
        if (items.length > 5) {
            items[items.length - 1].remove();
        }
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
            // Simple check: if any modal is open, don't update notifications
            if (this.isAnyModalOpen()) {
                return; // User sees messages directly in modal
            }
            
            const dropdown = document.getElementById('notificationDropdown');
            const isOpen = dropdown?.getAttribute('aria-expanded') === 'true';
            
            // Don't update UI if dropdown is open (avoid disruption)
            if (isOpen) return;
            
            const response = await fetch(this.apiEndpoints.list);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            
            if (data.error) {
                throw new Error(data.error);
            }
            
            // Check for new notifications (unread count increased)
            const currentCount = parseInt(this.badgeElement?.textContent || '0');
            const newCount = data.unread_count;
            
            // Show toast for new notifications if count increased and we have notifications
            if (newCount > currentCount && data.notifications?.length > 0) {
                const latestNotif = data.notifications[0]; // Most recent
                
                // Only show toast if this notification hasn't been shown yet
                if (!this.shownNotificationIds.has(latestNotif.id)) {
                    // Modal might have opened while the fetch was in flight
                    if (this.isAnyModalOpen()) {
                        this.updateBadge(data.unread_count);
                        this.render(data.notifications);
                        return;
                    }

                    // Suppress project/chat notifications if that project chat is currently active
                    const activeProjectId = window.notificationContext?.type === 'project' && window.notificationContext?.active
                        ? String(window.notificationContext.id)
                        : null;
                    const notifProjectId = this.getProjectIdFromNotification(latestNotif);
                    if (activeProjectId && notifProjectId && String(notifProjectId) === activeProjectId) {
                        this.updateBadge(data.unread_count);
                        this.render(data.notifications);
                        return;
                    }

                    this.shownNotificationIds.add(latestNotif.id);
                    // Save to localStorage
                    localStorage.setItem('shownNotificationIds', JSON.stringify([...this.shownNotificationIds]));
                    
                    if (window.uiManager && window.uiManager.showToast) {
                        const toastType = this.getToastType(latestNotif.type);
                        window.uiManager.showToast(latestNotif.message || 'You have a new notification', toastType, {
                            title: latestNotif.title || 'New Notification',
                            duration: 5000
                        });
                    } else {
                        // Fallback toast
                        this.showFallbackToast(latestNotif);
                    }
                }
            }
            
            this.updateBadge(data.unread_count);
            this.render(data.notifications);
        } catch (error) {
            console.error('Error fetching notifications:', error);
            // Silent fail - don't show toast for background fetches
        }
    }
    
    render(notifications) {
        if (!this.itemsElement) return;
        
        if (notifications.length === 0) {
            this.itemsElement.innerHTML = `
                <div class="notification-empty">
                    <div class="empty-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <p class="empty-title">No notifications yet</p>
                    <p class="empty-text">You're all caught up! New notifications will appear here.</p>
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
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            if (data.success) {
                this.updateBadge(data.unread_count);
                // Remove from shown set to allow future toasts if notification becomes unread again
                this.shownNotificationIds.delete(notificationId);
                // Update localStorage
                localStorage.setItem('shownNotificationIds', JSON.stringify([...this.shownNotificationIds]));
            } else {
                throw new Error(data.message || 'Failed to mark as read');
            }
        } catch (error) {
            console.error('Error marking as read:', error);
            if (window.uiManager) {
                window.uiManager.showToast('Unable to mark notification as read. Please try again.', 'warning');
            }
        }
    }
    
    async markAllAsRead() {
        const btn = this.markAllBtn;
        const originalText = btn?.textContent || 'Mark all as read';
        
        try {
            // Show loading state
            if (btn) {
                btn.textContent = 'Processing...';
                btn.disabled = true;
            }
            
            const response = await fetch(this.apiEndpoints.markAllAsRead, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.updateBadge(0);
                this.itemsElement?.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.remove('unread');
                    const indicator = item.querySelector('.unread-indicator');
                    if (indicator) indicator.remove();
                });
                
                // Clear all shown notification IDs since all are now read
                this.shownNotificationIds.clear();
                // Update localStorage
                localStorage.setItem('shownNotificationIds', JSON.stringify([...this.shownNotificationIds]));
                
                if (window.uiManager) {
                    window.uiManager.showToast('All notifications marked as read', 'success');
                }
            } else {
                throw new Error(data.message || 'Failed to mark all as read');
            }
        } catch (error) {
            console.error('Error marking all as read:', error);
            if (window.uiManager) {
                window.uiManager.handleApiError(error, 'Mark All as Read');
            }
        } finally {
            // Restore button state
            if (btn) {
                btn.textContent = originalText;
                btn.disabled = false;
            }
        }
    }
}

// Export for use in panel-specific files
window.NotificationManager = NotificationManager;

} // End of else block for preventing re-declaration
