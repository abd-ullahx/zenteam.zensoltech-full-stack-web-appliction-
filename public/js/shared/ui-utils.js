/**
 * Shared UI Utilities
 * Toast notifications, error handling, and common UI functions
 */

if (typeof window.UIManager === 'undefined') {
    window.UIManager = class UIManager {
    constructor() {
        this.toastContainer = null;
        this.initToastContainer();
    }
    
    initToastContainer() {
        // Create toast container if it doesn't exist
        if (!document.getElementById('toast-container')) {
            this.toastContainer = document.createElement('div');
            this.toastContainer.id = 'toast-container';
            this.toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            this.toastContainer.style.zIndex = '9999';
            document.body.appendChild(this.toastContainer);
        } else {
            this.toastContainer = document.getElementById('toast-container');
        }
    }
    
    /**
     * Show toast notification
     * @param {string} message - Message to display
     * @param {string} type - success, error, warning, info
     * @param {object} options - Additional options
     */
    showToast(message, type = 'info', options = {}) {
        const config = {
            duration: options.duration || (type === 'error' ? 8000 : 5000),
            title: options.title || this.getDefaultTitle(type),
            icon: options.icon || this.getDefaultIcon(type),
            dismissible: options.dismissible !== false
        };
        
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = `toast align-items-center border-0 ${this.getToastClass(type)}`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="fas ${config.icon}"></i>
                    <div>
                        <strong>${config.title}</strong>
                        <div class="small">${message}</div>
                    </div>
                </div>
                ${config.dismissible ? `
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                ` : ''}
            </div>
            <div class="progress" style="height: 3px; background: rgba(255,255,255,0.3);">
                <div class="progress-bar bg-white" style="width: 100%; transition: width ${config.duration}ms linear;"></div>
            </div>
        `;
        
        this.toastContainer.appendChild(toast);
        
        // Initialize Bootstrap toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: config.duration
        });
        
        bsToast.show();
        
        // Animate progress bar
        setTimeout(() => {
            const progressBar = toast.querySelector('.progress-bar');
            if (progressBar) progressBar.style.width = '0%';
        }, 100);
        
        // Add manual close button handler
        const closeButton = toast.querySelector('.btn-close');
        if (closeButton) {
            closeButton.addEventListener('click', () => {
                bsToast.hide();
            });
        }
        
        // Remove from DOM after hiding
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
        
        return bsToast;
    }
    
    getToastClass(type) {
        const classes = {
            success: 'bg-success text-white',
            error: 'bg-danger text-white',
            warning: 'bg-warning text-dark',
            info: 'bg-info text-dark'
        };
        return classes[type] || classes.info;
    }
    
    getDefaultTitle(type) {
        const titles = {
            success: 'Success',
            error: 'Error',
            warning: 'Warning',
            info: 'Information'
        };
        return titles[type] || 'Notification';
    }
    
    getDefaultIcon(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || 'fa-bell';
    }
    
    /**
     * Handle API errors with user-friendly messages
     * @param {Error} error - Error object
     * @param {string} context - Context where error occurred
     */
    handleApiError(error, context = '') {
        console.error(`API Error${context ? ` (${context})` : ''}:`, error);
        
        let message = 'Something went wrong. Please try again.';
        
        if (error.message) {
            if (error.message.includes('NetworkError') || error.message.includes('fetch')) {
                message = 'Network connection failed. Please check your internet connection.';
            } else if (error.message.includes('401')) {
                message = 'Your session has expired. Please log in again.';
                // Redirect to login after delay
                setTimeout(() => window.location.href = '/login', 3000);
            } else if (error.message.includes('403')) {
                message = 'You do not have permission to perform this action.';
            } else if (error.message.includes('404')) {
                message = 'The requested resource was not found.';
            } else if (error.message.includes('500')) {
                message = 'Server error. Please try again later or contact support.';
            }
        }
        
        this.showToast(message, 'error', {
            title: context || 'Error',
            duration: 8000
        });
    }
    
    /**
     * Show loading spinner
     * @param {string} elementId - Element ID to show spinner in
     * @param {string} message - Loading message
     */
    showLoading(elementId, message = 'Loading...') {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        element.dataset.originalContent = element.innerHTML;
        element.innerHTML = `
            <div class="d-flex align-items-center justify-content-center gap-2">
                <div class="spinner-border spinner-border-sm" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span>${message}</span>
            </div>
        `;
        element.disabled = true;
    }
    
    /**
     * Hide loading spinner
     * @param {string} elementId - Element ID to restore
     */
    hideLoading(elementId) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        if (element.dataset.originalContent) {
            element.innerHTML = element.dataset.originalContent;
        }
        element.disabled = false;
    }
    
    /**
     * Confirm action with custom modal
     * @param {string} title - Modal title
     * @param {string} message - Modal message
     * @param {function} onConfirm - Callback when confirmed
     * @param {object} options - Additional options
     */
    confirm(title, message, onConfirm, options = {}) {
        const modalId = 'confirm-modal-' + Date.now();
        const config = {
            confirmText: options.confirmText || 'Confirm',
            cancelText: options.cancelText || 'Cancel',
            confirmClass: options.confirmClass || 'btn-danger',
            cancelClass: options.cancelClass || 'btn-secondary'
        };
        
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = modalId;
        modal.setAttribute('tabindex', '-1');
        modal.setAttribute('aria-hidden', 'true');
        
        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${title}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">${message}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn ${config.cancelClass}" data-bs-dismiss="modal">${config.cancelText}</button>
                        <button type="button" class="btn ${config.confirmClass}" id="${modalId}-confirm">${config.confirmText}</button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        document.getElementById(`${modalId}-confirm`).addEventListener('click', () => {
            bsModal.hide();
            onConfirm();
        });
        
        modal.addEventListener('hidden.bs.modal', () => {
            modal.remove();
        });
    }
    };
    
    // Create global instance
    window.uiManager = new window.UIManager();

    // Create alias for easier access
    window.uiUtils = window.uiManager;

    // Export for module usage if needed
    if (typeof module !== 'undefined' && module.exports) {
        module.exports = window.UIManager;
    }
}
