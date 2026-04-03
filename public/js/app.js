/**
 * Main Application JavaScript
 * Attendance & Project Management System
 */

// ====== GLOBAL VARIABLES ======
window.App = {
    baseUrl: window.location.origin,
    currentUserId: null,
    userRole: null,
    notifications: [],
    
    // Initialize application
    init() {
        this.setupEventListeners();
        this.initializeComponents();
        this.loadUserNotifications();
        this.setupAutoRefresh();
        console.log('Application initialized');
    },

    // ====== EVENT LISTENERS ======
    setupEventListeners() {
        // Sidebar toggle
        document.querySelectorAll('.sidebar-toggle').forEach(btn => {
            btn.addEventListener('click', this.toggleSidebar);
        });

        // Dropdown menus
        document.querySelectorAll('.dropdown-toggle').forEach(btn => {
            btn.addEventListener('click', this.toggleDropdown);
        });

        // Modal close buttons
        document.querySelectorAll('.modal-close').forEach(btn => {
            btn.addEventListener('click', this.closeModal);
        });

        // Form submissions
        document.querySelectorAll('form[data-ajax]').forEach(form => {
            form.addEventListener('submit', this.handleAjaxForm);
        });

        // Click outside to close dropdowns
        document.addEventListener('click', this.handleOutsideClick);

        // Keyboard shortcuts
        document.addEventListener('keydown', this.handleKeyboardShortcuts);
    },

    // ====== SIDEBAR ======
    toggleSidebar(e) {
        e.preventDefault();
        document.body.classList.toggle('sidebar-open');
        localStorage.setItem('sidebarOpen', document.body.classList.contains('sidebar-open'));
    },

    // ====== DROPDOWNS ======
    toggleDropdown(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const dropdown = e.currentTarget.nextElementSibling;
        const allDropdowns = document.querySelectorAll('.dropdown-menu');
        
        // Close all other dropdowns
        allDropdowns.forEach(d => {
            if (d !== dropdown) {
                d.style.display = 'none';
            }
        });
        
        // Toggle current dropdown
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    },

    handleOutsideClick(e) {
        if (!e.target.closest('.user-dropdown') && !e.target.closest('.notifications-dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(dropdown => {
                dropdown.style.display = 'none';
            });
        }
    },

    // ====== MODALS ======
    showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    },

    closeModal(e) {
        if (e) e.preventDefault();
        const modal = e.target.closest('.modal');
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    },

    // ====== AJAX FORM HANDLING ======
    handleAjaxForm(e) {
        e.preventDefault();
        const form = e.currentTarget;
        const formData = new FormData(form);
        const method = form.method || 'POST';
        const url = form.action;
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        submitBtn.disabled = true;

        fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                App.showNotification(data.message || 'Success!', 'success');
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else if (data.reload) {
                    location.reload();
                } else {
                    form.reset();
                }
            } else {
                App.showNotification(data.error || 'Something went wrong!', 'danger');
            }
        })
        .catch(error => {
            console.error('Form submission error:', error);
            App.showNotification('Network error. Please try again.', 'danger');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    },

    // ====== NOTIFICATIONS ======
    showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} notification-toast`;
        notification.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <span>${message}</span>
                <button class="btn-close ms-2" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        // Style the notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            min-width: 300px;
            animation: slideInRight 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, duration);
    },

    loadUserNotifications() {
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                App.notifications = data.notifications || [];
                App.updateNotificationBadge();
            })
            .catch(error => console.error('Error loading notifications:', error));
    },

    updateNotificationBadge() {
        const badge = document.querySelector('.notifications-dropdown .badge');
        if (badge) {
            const unreadCount = App.notifications.filter(n => !n.is_read).length;
            badge.textContent = unreadCount;
            badge.style.display = unreadCount > 0 ? 'flex' : 'none';
        }
    },

    // ====== ATTENDANCE FUNCTIONS ======
    markAttendance(type = 'on_site') {
        if (navigator.geolocation) {
            App.showLoading('Getting your location...');
            
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const data = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        attendance_type: type
                    };
                    
                    App.post('/attendance/mark', data)
                        .then(response => {
                            if (response.success) {
                                App.showNotification('Attendance marked successfully!', 'success');
                                location.reload();
                            } else {
                                App.showNotification(response.error || 'Failed to mark attendance', 'danger');
                            }
                        })
                        .catch(error => {
                            App.showNotification('Error marking attendance', 'danger');
                        })
                        .finally(() => {
                            App.hideLoading();
                        });
                },
                (error) => {
                    App.hideLoading();
                    App.showNotification('Unable to get your location. Please enable location services.', 'warning');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            App.showNotification('Geolocation is not supported by your browser.', 'warning');
        }
    },

    checkOut() {
        App.post('/attendance/check-out')
            .then(response => {
                if (response.success) {
                    App.showNotification('Checked out successfully!', 'success');
                    location.reload();
                } else {
                    App.showNotification(response.error || 'Failed to check out', 'danger');
                }
            })
            .catch(error => {
                App.showNotification('Error checking out', 'danger');
            });
    },

    // ====== TASK FUNCTIONS ======
    updateTaskStatus(taskId, status) {
        App.post(`/tasks/${taskId}/status`, { status })
            .then(response => {
                if (response.success) {
                    App.showNotification('Task status updated!', 'success');
                    location.reload();
                } else {
                    App.showNotification(response.error || 'Failed to update task', 'danger');
                }
            })
            .catch(error => {
                App.showNotification('Error updating task', 'danger');
            });
    },

    addTaskComment(taskId, comment) {
        App.post(`/tasks/${taskId}/comment`, { comment })
            .then(response => {
                if (response.success) {
                    App.showNotification('Comment added!', 'success');
                    location.reload();
                } else {
                    App.showNotification(response.error || 'Failed to add comment', 'danger');
                }
            })
            .catch(error => {
                App.showNotification('Error adding comment', 'danger');
            });
    },

    // ====== LEAVE FUNCTIONS ======
    submitLeaveRequest(formData) {
        App.post('/leave', formData)
            .then(response => {
                if (response.success) {
                    App.showNotification('Leave request submitted!', 'success');
                    window.location.href = '/leave';
                } else {
                    App.showNotification(response.error || 'Failed to submit leave request', 'danger');
                }
            })
            .catch(error => {
                App.showNotification('Error submitting leave request', 'danger');
            });
    },

    // ====== PROFILE FUNCTIONS ======
    uploadProfilePhoto(file) {
        const formData = new FormData();
        formData.append('profile_photo', file);
        
        App.post('/profile/upload-photo', formData, true)
            .then(response => {
                if (response.success) {
                    App.showNotification('Profile photo updated!', 'success');
                    location.reload();
                } else {
                    App.showNotification(response.error || 'Failed to upload photo', 'danger');
                }
            })
            .catch(error => {
                App.showNotification('Error uploading photo', 'danger');
            });
    },

    // ====== UTILITY FUNCTIONS ======
    post(url, data, isFormData = false) {
        const options = {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json'
            }
        };

        if (isFormData) {
            options.body = data;
        } else {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        return fetch(url, options).then(response => response.json());
    },

    get(url) {
        return fetch(url, {
            headers: {
                'Accept': 'application/json'
            }
        }).then(response => response.json());
    },

    formatDate(date, format = 'YYYY-MM-DD') {
        const d = new Date(date);
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        
        return format
            .replace('YYYY', year)
            .replace('MM', month)
            .replace('DD', day);
    },

    formatTime(date) {
        const d = new Date(date);
        return d.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit',
            hour12: false 
        });
    },

    formatDateTime(date) {
        return `${this.formatDate(date)} ${this.formatTime(date)}`;
    },

    timeAgo(date) {
        const now = new Date();
        const past = new Date(date);
        const diffInSeconds = Math.floor((now - past) / 1000);
        
        if (diffInSeconds < 60) return 'just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
        if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} days ago`;
        
        return this.formatDate(date);
    },

    showLoading(message = 'Loading...') {
        const loader = document.createElement('div');
        loader.id = 'global-loader';
        loader.className = 'global-loader';
        loader.innerHTML = `
            <div class="loader-backdrop">
                <div class="loader-content">
                    <div class="spinner"></div>
                    <p>${message}</p>
                </div>
            </div>
        `;
        
        const style = document.createElement('style');
        style.textContent = `
            .global-loader .loader-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
            }
            .global-loader .loader-content {
                background: white;
                padding: 2rem;
                border-radius: 8px;
                text-align: center;
            }
            .global-loader .spinner {
                width: 40px;
                height: 40px;
                border: 4px solid #f3f4f6;
                border-top: 4px solid #4f46e5;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 1rem;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        
        document.head.appendChild(style);
        document.body.appendChild(loader);
    },

    hideLoading() {
        const loader = document.getElementById('global-loader');
        if (loader) loader.remove();
    },

    confirmAction(message, callback) {
        if (confirm(message)) {
            callback();
        }
    },

    // ====== AUTO REFRESH ======
    setupAutoRefresh() {
        // Auto refresh notifications every 30 seconds
        setInterval(() => {
            this.loadUserNotifications();
        }, 30000);

        // Auto refresh dashboard data every 60 seconds
        if (window.location.pathname.includes('/dashboard')) {
            setInterval(() => {
                this.refreshDashboardData();
            }, 60000);
        }
    },

    refreshDashboardData() {
        // Implementation depends on current dashboard
        console.log('Refreshing dashboard data...');
    },

    // ====== KEYBOARD SHORTCUTS ======
    handleKeyboardShortcuts(e) {
        // Ctrl/Cmd + K: Quick search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            this.showQuickSearch();
        }
        
        // Escape: Close modals
        if (e.key === 'Escape') {
            this.closeAllModals();
        }
    },

    showQuickSearch() {
        // Implementation for quick search modal
        console.log('Quick search');
    },

    closeAllModals() {
        document.querySelectorAll('.modal.show').forEach(modal => {
            modal.classList.remove('show');
        });
        document.body.style.overflow = '';
    },

    // ====== INITIALIZATION ======
    initializeComponents() {
        // Initialize tooltips
        this.initializeTooltips();
        
        // Initialize date pickers
        this.initializeDatePickers();
        
        // Initialize charts
        this.initializeCharts();
        
        // Restore sidebar state
        const sidebarOpen = localStorage.getItem('sidebarOpen') === 'true';
        if (sidebarOpen) {
            document.body.classList.add('sidebar-open');
        }
    },

    initializeTooltips() {
        // Simple tooltip implementation
        document.querySelectorAll('[data-tooltip]').forEach(element => {
            element.addEventListener('mouseenter', (e) => {
                const tooltip = document.createElement('div');
                tooltip.className = 'tooltip';
                tooltip.textContent = e.target.getAttribute('data-tooltip');
                tooltip.style.cssText = `
                    position: absolute;
                    background: #1f2937;
                    color: white;
                    padding: 0.5rem;
                    border-radius: 4px;
                    font-size: 0.875rem;
                    z-index: 1000;
                    pointer-events: none;
                `;
                document.body.appendChild(tooltip);
                
                const rect = e.target.getBoundingClientRect();
                tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
                tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
                
                e.target.addEventListener('mouseleave', () => tooltip.remove(), { once: true });
            });
        });
    },

    initializeDatePickers() {
        // Simple date picker implementation
        document.querySelectorAll('input[type="date"]').forEach(input => {
            input.addEventListener('change', (e) => {
                const date = new Date(e.target.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (date < today) {
                    e.target.setCustomValidity('Date cannot be in the past');
                } else {
                    e.target.setCustomValidity('');
                }
            });
        });
    },

    initializeCharts() {
        // Chart initialization would go here
        console.log('Charts initialized');
    }
};

// ====== INITIALIZATION ======
document.addEventListener('DOMContentLoaded', () => {
    App.init();
});

// ====== GLOBAL FUNCTIONS ======
window.markAttendance = () => App.markAttendance();
window.checkOut = () => App.checkOut();
window.showModal = (modalId) => App.showModal(modalId);
window.closeModal = () => App.closeModal({ target: document.querySelector('.modal-close') });
window.showNotification = (message, type, duration) => App.showNotification(message, type, duration);

// ====== CSS ANIMATIONS ======
const animations = document.createElement('style');
animations.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(animations);
