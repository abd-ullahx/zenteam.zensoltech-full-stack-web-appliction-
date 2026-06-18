/**
 * Shared Notification Module
 * Used by both HR and Employee panels
 */

// Prevent re-declaration if already loaded
if (typeof window.NotificationManager !== 'undefined') {
    console.log('NotificationManager already defined, skipping reload');
    // Already loaded, skip
} else {

console.log('Loading NotificationManager...');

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
        
        // Track viewed chat messages to prevent duplicate notifications
        const storedViewedMessages = localStorage.getItem('viewedChatMessages');
        this.viewedChatMessages = storedViewedMessages ? new Set(JSON.parse(storedViewedMessages)) : new Set();
        
        console.log('NotificationManager constructor - localStorage loading:', {
            storedShownIds: storedShownIds,
            storedViewedMessages: storedViewedMessages,
            parsedShownIds: storedShownIds ? JSON.parse(storedShownIds) : null,
            parsedViewedMessages: storedViewedMessages ? JSON.parse(storedViewedMessages) : null,
            finalShownIds: Array.from(this.shownNotificationIds),
            finalViewedMessages: Array.from(this.viewedChatMessages)
        });
        
        window.notificationManagerInstance = this;
        
        // Note: Both shownNotificationIds and viewedChatMessages should persist across page refreshes
        // This prevents duplicate notifications for messages already viewed in previous session
        
        this.init();
    }
    
    init() {
        // Prevent duplicate initialization
        if (this.initialized) {
            console.log('NotificationManager already initialized');
            return;
        }
        this.initialized = true;
        console.log('NotificationManager initializing...', { endpoints: this.apiEndpoints });
        
        if (this.markAllBtn) {
            // Remove any existing listeners to prevent duplicates
            this.markAllBtn.removeEventListener('click', this.markAllHandler);
            this.markAllHandler = () => this.markAllAsRead();
            this.markAllBtn.addEventListener('click', this.markAllHandler);
        }
        
        this.fetchNotifications();
        
        // Initialize WebSocket for real-time updates
        this.initWebSocket();
        
        // Auto-refresh every 5 seconds as fallback (only when page is visible)
        // This ensures notifications appear even if WebSocket fails
        setInterval(() => {
            if (!document.hidden) {
                this.fetchNotifications();
            }
        }, 5000);
        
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
            console.log('WebSocket already subscribed, skipping');
            return;
        }
        
        console.log('Initializing WebSocket...');
        let retries = 0;
        const maxRetries = 10;
        
        // Wait for Echo to be available
        const checkAndSubscribe = () => {
            if (this.webSocketSubscribed) return; // Double-check
            
            if (typeof window.Echo !== 'undefined' && window.Echo.socketId) {
                console.log('Echo available with socketId, subscribing to notifications');
                this.subscribeToNotifications();
            } else if (typeof window.Echo !== 'undefined' && !window.Echo.socketId) {
                console.log('Echo available but not initialized, initializing now...');
                // Echo library loaded but instance not created, initialize it
                this.initializeEcho();
            } else if (typeof window.Pusher !== 'undefined') {
                console.log('Pusher available, initializing Echo');
                // Fallback to Pusher if Echo library not loaded
                this.initializeEcho();
            } else {
                retries++;
                if (retries <= maxRetries) {
                    console.log(`Echo/Pusher not available, retrying (${retries}/${maxRetries}) in 1s...`);
                    // Libraries not loaded yet, retry after delay
                    setTimeout(checkAndSubscribe, 1000);
                } else {
                    console.warn('Real-time notifications (Laravel Echo/Pusher) could not be loaded after multiple attempts. System will fallback to polling.');
                }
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
     * Initialize Laravel Echo with Reverb (same as chat.js)
     */
    initializeEcho() {
        try {
            const wsHost = window.reverbHost || window.location.hostname;
            const wsPort = window.reverbPort || 8080;
            const wsKey = window.reverbKey || 'reverb-key';
            
            console.log('Initializing Echo with Reverb:', { wsHost, wsPort, wsKey });
            
            // Configure Echo to use Pusher broadcaster but connect to Reverb server
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: wsKey,
                cluster: 'mt1',
                wsHost: wsHost,
                wsPort: wsPort,
                wssPort: wsPort,
                forceTLS: false,
                disableStats: true,
                enabledTransports: ['ws', 'wss'],
                authEndpoint: '/broadcasting/auth',
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    }
                }
            });
            
            window.Echo.connector.pusher.connection.bind('connected', () => {
                console.log('WebSocket connected successfully');
            });
            
            window.Echo.connector.pusher.connection.bind('disconnected', () => {
                console.log('WebSocket disconnected');
            });
            
            window.Echo.connector.pusher.connection.bind('error', (error) => {
                console.error('WebSocket connection error:', error);
            });
            
            let connectionFailures = 0;
            window.Echo.connector.pusher.connection.bind('state_change', (states) => {
                if (states.current === 'connected') {
                    connectionFailures = 0;
                }
                if (states.current === 'unavailable') {
                    connectionFailures++;
                    console.log(`WebSocket connection unavailable (attempt ${connectionFailures}/3)`);
                    if (connectionFailures >= 3) {
                        console.warn('WebSocket connection failed multiple times. Disconnecting real-time listener to prevent console spam.');
                        window.Echo.disconnect();
                    }
                }
            });
            
            this.subscribeToNotifications();
        } catch (error) {
            console.error('Error initializing Echo:', error);
            // Silent fail - fallback to polling will handle notifications
        }
    }
    
    /**
     * Subscribe to user-specific notification channel
     */
    subscribeToNotifications() {
        if (this.webSocketSubscribed) {
            console.log('Already subscribed to notifications');
            return;
        }
        
        const currentUserId = this.getCurrentUserId();
        console.log('Subscribing to notifications for user:', currentUserId);
        
        if (!currentUserId) {
            console.error('No user ID found for WebSocket subscription');
            return;
        }
        
        this.webSocketSubscribed = true;
        console.log('Subscribing to channel: App.Models.User.' + currentUserId);
        
        // Subscribe to private user channel
        const channel = window.Echo.private(`App.Models.User.${currentUserId}`);
        
        // Add error handler for subscription
        channel.error((error) => {
            console.error('Channel subscription error:', error);
        });
        
        channel
            .listen('.notification.sent', (e) => {
                console.log('WebSocket notification.sent received:', e);
                const notification = e.notification || e;
                this.handleRealTimeNotification(notification, e.unread_count);
            })
            .listen('.notification.read', (e) => {
                console.log('Notification read event:', e);
                this.fetchNotifications();
            })
            .listen('.notification.read-all', (e) => {
                console.log('Notification read-all event:', e);
                this.updateBadge(0);
                this.render([]);
            });
        
        console.log('WebSocket subscription complete');
        
        // Also listen for project chat messages to show toast when modal is closed
        this.initChatMessageListener();
    }
    
    /**
     * Listen for chat messages and show toast notifications when chat modal is closed
     */
    initChatMessageListener() {
        // Listen for project chat events
        if (typeof window.Echo !== 'undefined') {
            console.log('Setting up chat message listener for all projects');
            
            // We'll subscribe to project channels dynamically when needed
            // For now, listen on a global channel or check active projects
            window.addEventListener('projectChatMessageReceived', (event) => {
                console.log('Chat message received event:', event.detail);
                
                // Only show toast if chat modal is closed
                if (!this.isAnyModalOpen()) {
                    const message = event.detail;
                    const notification = {
                        id: 'chat-' + message.id,
                        title: 'New message from ' + message.sender_name,
                        message: message.message,
                        type: 'chat',
                        data: {
                            project_id: message.project_id,
                            sender_name: message.sender_name,
                            message_id: message.id
                        }
                    };
                    this.handleRealTimeNotification(notification);
                } else {
                    console.log('Chat message suppressed: modal is open');
                }
            });
        }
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
    handleRealTimeNotification(notification, unreadCount = null) {
        // Validate notification data
        if (!notification || !notification.id) {
            return;
        }
        
        // Debug logging
        console.log('Notification received:', notification);
        console.log('Modal open check:', this.isAnyModalOpen());
        console.log('Notification context:', window.notificationContext);
        
        // Check if this is a chat notification and message has been viewed
        if (notification.type === 'chat' && notification.data?.message_id) {
            const messageId = String(notification.data.message_id);
            const storedViewedMessages = localStorage.getItem('viewedChatMessages');
            const parsedViewedMessages = storedViewedMessages ? JSON.parse(storedViewedMessages) : [];
            
            console.log('Chat notification check:', {
                messageId: messageId,
                viewedMessages: Array.from(this.viewedChatMessages),
                storedViewedMessages: parsedViewedMessages,
                isViewed: this.viewedChatMessages.has(messageId),
                isInStored: parsedViewedMessages.includes(messageId),
                notificationId: notification.id,
                notificationType: notification.type,
                notificationData: notification.data
            });
            
            if (this.viewedChatMessages.has(messageId)) {
                console.log('Chat notification suppressed: message already viewed in modal');
                return;
            }
        }
        
        // Simple check: if any modal is open, don't show notifications
        if (this.isAnyModalOpen()) {
            console.log('Notification suppressed: modal is open');
            return; // User sees messages directly in modal
        }

        // Suppress project/chat notifications if that project chat is currently active
        const activeProjectId = window.notificationContext?.type === 'project' && window.notificationContext?.active
            ? String(window.notificationContext.id)
            : null;
        const notifProjectId = this.getProjectIdFromNotification(notification);
        console.log('Active project ID:', activeProjectId, 'Notification project ID:', notifProjectId);
        if (activeProjectId && notifProjectId && String(notifProjectId) === activeProjectId) {
            console.log('Notification suppressed: project chat is active for this notification');
            return;
        }
        
        // Update badge count
        if (typeof unreadCount === 'number') {
            this.updateBadge(unreadCount);
        } else {
            const currentCount = parseInt(this.badgeElement?.textContent || '0');
            this.updateBadge(currentCount + 1);
        }
        
        // Add notification to top of list
        this.addNotificationToTop(notification);
        
        // Show browser notification if permitted
        if ('Notification' in window && Notification.permission === 'granted') {
            // Modal might have opened after the event was received
            if (this.isAnyModalOpen()) return;
            this.showBrowserNotification(notification);
        }
        
        // Show toast notification with type-based styling (only if not already shown)
        console.log('handleRealTimeNotification: checking shownNotificationIds for', notification.id, 'has:', this.shownNotificationIds.has(notification.id));
        if (!this.shownNotificationIds.has(notification.id)) {
            // Modal might have opened after the event was received
            if (this.isAnyModalOpen()) {
                console.log('handleRealTimeNotification: modal opened during processing, suppressing toast');
                return;
            }
            this.shownNotificationIds.add(notification.id);
            // Save to localStorage
            localStorage.setItem('shownNotificationIds', JSON.stringify([...this.shownNotificationIds]));
            
            console.log('handleRealTimeNotification: showing toast via WebSocket');
            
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
        } else {
            console.log('handleRealTimeNotification: notification already shown, skipping toast');
        }
    }
    
    /**
     * Simple check if any modal is open
     */
    isAnyModalOpen() {
        // Check for any open modal (Bootstrap modals have .show class and display style)
        const openModals = document.querySelectorAll('.modal.show');
        // Also check specifically for chat modal using computed style
        const chatModal = document.getElementById('projectChatModal');
        if (chatModal) {
            const style = window.getComputedStyle(chatModal);
            const isVisible = style.display !== 'none' && style.visibility !== 'hidden' && style.opacity !== '0';
            const hasShowClass = chatModal.classList.contains('show');
            console.log('Chat modal check - has show class:', hasShowClass, 'is visible:', isVisible);
        }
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
            'alert': 'fa-exclamation-circle',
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
                console.log('fetchNotifications: suppressed due to open modal');
                return; // User sees messages directly in modal
            }
            
            console.log('fetchNotifications: checking for new notifications...');
            
            const dropdown = document.getElementById('notificationDropdown');
            const isOpen = dropdown?.getAttribute('aria-expanded') === 'true';
            
            // Don't update UI if dropdown is open (avoid disruption)
            if (isOpen) {
                console.log('fetchNotifications: suppressed due to open dropdown');
                return;
            }
            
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
            
            console.log('fetchNotifications: current count:', currentCount, 'new count:', newCount, 'notifications:', data.notifications?.length);
            
            // Show toast for new notifications if count increased and we have notifications
            if (newCount > currentCount && data.notifications?.length > 0) {
                const latestNotif = data.notifications[0]; // Most recent
                console.log('fetchNotifications: latest notification:', latestNotif, 'already shown:', this.shownNotificationIds.has(latestNotif.id));
                
                // Check if this is a chat notification and if the message has been viewed
                let shouldSuppress = false;
                console.log('fetchNotifications: analyzing notification:', {
                    id: latestNotif.id,
                    type: latestNotif.type,
                    data: latestNotif.data,
                    hasMessageId: !!(latestNotif.data?.message_id),
                    isChatType: latestNotif.type === 'chat'
                });
                
                if (latestNotif.type === 'chat' && latestNotif.data?.message_id) {
                    const messageId = String(latestNotif.data.message_id);
                    console.log('fetchNotifications: checking chat message suppression:', {
                        messageId: messageId,
                        viewedMessages: Array.from(this.viewedChatMessages),
                        isViewed: this.viewedChatMessages.has(messageId),
                        viewedMessagesCount: this.viewedChatMessages.size
                    });
                    
                    if (this.viewedChatMessages.has(messageId)) {
                        shouldSuppress = true;
                        console.log('fetchNotifications: suppressing chat notification - message already viewed');
                    }
                } else {
                    console.log('fetchNotifications: not a chat notification or missing message_id');
                }
                
                // Only show toast if this notification hasn't been shown yet and not suppressed
                if (!this.shownNotificationIds.has(latestNotif.id) && !shouldSuppress) {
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
                    
                    console.log('fetchNotifications: showing toast for notification', latestNotif.id);
                    
                    if (window.uiManager && window.uiManager.showToast) {
                        const toastType = this.getToastType(latestNotif.type);
                        console.log('fetchNotifications: using uiManager.showToast');
                        window.uiManager.showToast(latestNotif.message || 'You have a new notification', toastType, {
                            title: latestNotif.title || 'New Notification',
                            duration: 5000
                        });
                    } else {
                        // Fallback toast
                        console.log('fetchNotifications: using fallback toast');
                        this.showFallbackToast(latestNotif);
                    }
                } else if (shouldSuppress) {
                    console.log('fetchNotifications: chat notification suppressed due to viewed message');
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
        this.performMarkAllAsRead();
    }

    async performMarkAllAsRead() {
        const btn = this.markAllBtn;
        const originalText = btn?.innerHTML || 'Mark all as read';
        
        try {
            // Show loading state
            if (btn) {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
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

                // If we are on the notifications page, reload the list
                if (typeof fetchNotifications === 'function') {
                    fetchNotifications();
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
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    }
}

// Export for use in panel-specific files
window.NotificationManager = NotificationManager;

// Manual test function - call from console: testNotificationToast()
window.testNotificationToast = function() {
    console.log('Testing notification toast...');
    const testNotification = {
        id: 'test-' + Date.now(),
        title: 'Test Notification',
        message: 'This is a test notification toast',
        type: 'info'
    };
    
    if (window.notificationManagerInstance) {
        window.notificationManagerInstance.handleRealTimeNotification(testNotification);
    } else {
        console.error('NotificationManager not initialized');
    }
};

// Clear shown notification IDs for testing - call: clearShownNotifications()
window.clearShownNotifications = function() {
    localStorage.removeItem('shownNotificationIds');
    if (window.notificationManagerInstance) {
        window.notificationManagerInstance.shownNotificationIds.clear();
    }
    console.log('Cleared shown notification IDs');
};

// Test WebSocket connection - call: testWebSocketConnection()
window.testWebSocketConnection = function() {
    console.log('Testing WebSocket connection...');
    console.log('Echo available:', typeof window.Echo !== 'undefined');
    console.log('Echo socketId:', window.Echo?.socketId);
    console.log('Echo connector:', window.Echo?.connector);
    
    const currentUserId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');
    console.log('Current user ID:', currentUserId);
    
    if (window.Echo && currentUserId) {
        console.log('Attempting to subscribe to test channel...');
        
        // Subscribe to a public channel first to test connectivity
        window.Echo.channel('test-channel')
            .listen('.test.event', (e) => {
                console.log('Test event received:', e);
            });
        
        // Try the private user channel
        window.Echo.private(`App.Models.User.${currentUserId}`)
            .listen('.notification.sent', (e) => {
                console.log('Test notification.sent received:', e);
            });
        
        console.log('Test subscriptions created. Check Network tab for WebSocket frames.');
    }
};

// Force show a notification toast - call: forceNotificationToast()
window.forceNotificationToast = function() {
    console.log('Forcing notification toast...');
    const testNotification = {
        id: 'force-' + Date.now(),
        title: 'Test Toast',
        message: 'This is a forced test notification toast at ' + new Date().toLocaleTimeString(),
        type: 'info',
        data: {}
    };
    
    if (window.notificationManagerInstance) {
        console.log('Calling handleRealTimeNotification...');
        window.notificationManagerInstance.handleRealTimeNotification(testNotification);
        console.log('Toast should appear now');
    } else {
        console.error('NotificationManager not initialized');
    }
};

// Debug localStorage and notification state - call: debugNotificationState()
window.debugNotificationState = function() {
    console.log('=== NOTIFICATION DEBUG STATE ===');
    
    // Check localStorage
    const shownIds = localStorage.getItem('shownNotificationIds');
    const viewedMessages = localStorage.getItem('viewedChatMessages');
    
    console.log('localStorage state:');
    console.log('  shownNotificationIds:', shownIds ? JSON.parse(shownIds) : 'null');
    console.log('  viewedChatMessages:', viewedMessages ? JSON.parse(viewedMessages) : 'null');
    
    // Check notification manager state
    if (window.notificationManagerInstance) {
        console.log('NotificationManager state:');
        console.log('  shownNotificationIds:', Array.from(window.notificationManagerInstance.shownNotificationIds));
        console.log('  viewedChatMessages:', Array.from(window.notificationManagerInstance.viewedChatMessages));
        console.log('  initialized:', window.notificationManagerInstance.initialized);
    } else {
        console.log('NotificationManager: NOT INITIALIZED');
    }
    
    // Check chat system state
    console.log('Chat system state:');
    console.log('  currentUserId:', window.currentUserId);
    console.log('  notificationContext:', window.notificationContext);
    
    console.log('=== END DEBUG STATE ===');
};

// Test chat notification suppression - call: testChatNotificationSuppression(messageId)
window.testChatNotificationSuppression = function(messageId) {
    console.log('Testing chat notification suppression for message ID:', messageId);
    
    if (!window.notificationManagerInstance) {
        console.error('NotificationManager not initialized');
        return;
    }
    
    const testNotification = {
        id: 'chat-test-' + Date.now(),
        title: 'Test Chat Message',
        message: 'This is a test chat notification',
        type: 'chat',
        data: {
            project_id: 1,
            sender_name: 'Test User',
            message_id: messageId
        }
    };
    
    console.log('Before test - viewed messages:', Array.from(window.notificationManagerInstance.viewedChatMessages));
    
    window.notificationManagerInstance.handleRealTimeNotification(testNotification);
};

// Quick test - add message ID 157 to viewed messages and test suppression
window.quickTestSuppression = function() {
    if (!window.notificationManagerInstance) {
        console.error('NotificationManager not initialized');
        return;
    }
    
    // Add message ID 157 to viewed messages
    window.notificationManagerInstance.viewedChatMessages.add('157');
    localStorage.setItem('viewedChatMessages', JSON.stringify([...window.notificationManagerInstance.viewedChatMessages]));
    
    console.log('=== QUICK TEST ===');
    console.log('Added message ID 157 to viewed messages');
    console.log('Current viewed messages:', Array.from(window.notificationManagerInstance.viewedChatMessages));
    
    // Now test if notification gets suppressed
    const testNotification = {
        id: 'test-' + Date.now(),
        title: 'Test Chat Message',
        message: 'This should be suppressed',
        type: 'chat',
        data: {
            project_id: 1,
            sender_name: 'Test User',
            message_id: 157
        }
    };
    
    console.log('Testing suppression with message ID 157...');
    window.notificationManagerInstance.handleRealTimeNotification(testNotification);
    console.log('=== END QUICK TEST ===');
};

// Immediate test - run this to test suppression logic
console.log('IMMEDIATE TEST: Adding message 157 to viewedChatMessages...');
if (window.notificationManagerInstance) {
    window.notificationManagerInstance.viewedChatMessages.add('157');
    localStorage.setItem('viewedChatMessages', JSON.stringify([...window.notificationManagerInstance.viewedChatMessages]));
    console.log('IMMEDIATE TEST: Message 157 added to viewed messages');
    console.log('IMMEDIATE TEST: Current viewed messages:', Array.from(window.notificationManagerInstance.viewedChatMessages));
}

// Check current notification and test suppression - call: checkCurrentNotification()
window.checkCurrentNotification = function() {
    if (!window.notificationManagerInstance) {
        console.error('NotificationManager not initialized');
        return;
    }
    
    console.log('=== CURRENT NOTIFICATION CHECK ===');
    console.log('viewedChatMessages:', Array.from(window.notificationManagerInstance.viewedChatMessages));
    console.log('shownNotificationIds:', Array.from(window.notificationManagerInstance.shownNotificationIds));
    
    // Get the latest notification from the page
    fetch(window.notificationManagerInstance.apiEndpoints.list)
        .then(response => response.json())
        .then(data => {
            if (data.notifications && data.notifications.length > 0) {
                const latest = data.notifications[0];
                console.log('Latest notification from API:', latest);
                console.log('Is chat type:', latest.type === 'chat');
                console.log('Has message_id:', !!(latest.data && latest.data.message_id));
                console.log('Message ID:', latest.data && latest.data.message_id);
                console.log('Is in viewed messages:', window.notificationManagerInstance.viewedChatMessages.has(String(latest.data.message_id)));
            }
        })
        .catch(error => console.error('Error fetching notifications:', error));
    
    console.log('=== END CHECK ===');
};

// Manually add message ID to viewed messages for testing - call: addViewedMessage(messageId)
window.addViewedMessage = function(messageId) {
    if (!window.notificationManagerInstance) {
        console.error('NotificationManager not initialized');
        return;
    }
    
    const messageIdStr = String(messageId);
    window.notificationManagerInstance.viewedChatMessages.add(messageIdStr);
    localStorage.setItem('viewedChatMessages', JSON.stringify([...window.notificationManagerInstance.viewedChatMessages]));
    
    console.log('Added message to viewed:', {
        messageId: messageIdStr,
        viewedMessages: Array.from(window.notificationManagerInstance.viewedChatMessages),
        totalViewed: window.notificationManagerInstance.viewedChatMessages.size
    });
};

} // End of else block for preventing re-declaration
