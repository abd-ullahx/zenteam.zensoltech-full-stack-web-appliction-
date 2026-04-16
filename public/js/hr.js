/**
 * HR Panel JavaScript
 * HR-specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Notifications
    if (document.getElementById('notificationDropdown')) {
        const hrNotificationRoutes = {
            'leave': '/hr/leaves',
            'attendance': '/hr/attendance-report',
            'manual_attendance': '/hr/manual-requests',
            'interview': '/hr/job-postings',
            'application': '/hr/job-postings',
            'candidate': '/hr/job-postings',
            'task': '/hr/dashboard',
            'default': '/hr/notifications'
        };
        
        const hrApiEndpoints = {
            list: '/hr/notifications/list',
            markAsRead: '/hr/notifications/{notification}/mark-as-read',
            markAllAsRead: '/hr/notifications/mark-all-as-read'
        };
        
        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: hrNotificationRoutes,
            apiEndpoints: hrApiEndpoints
        });
    }
    
    // Initialize Charts if on dashboard
    initHRCharts();
});

function initHRCharts() {
    try {
        // Track initialized charts to prevent re-initialization
        if (window.hrChartsInitialized) {
            console.log('HR charts already initialized, skipping...');
            return;
        }
        
        // Recruitment Pipeline Chart
        const recruitmentChart = document.getElementById('recruitmentChart');
        if (recruitmentChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.recruitmentChartInstance) {
                window.recruitmentChartInstance.destroy();
            }
            
            const recruitmentCtx = recruitmentChart.getContext('2d');
            
            window.recruitmentChartInstance = new Chart(recruitmentCtx, {
                type: 'bar',
                data: {
                    labels: ['Applied', 'Screened', 'Interview', 'Offer', 'Hired'],
                    datasets: [{
                        label: 'Candidates',
                        data: window.recruitmentData || [0, 0, 0, 0, 0],
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(118, 75, 162, 0.8)',
                            'rgba(17, 153, 142, 0.8)',
                            'rgba(252, 74, 26, 0.8)',
                            'rgba(56, 239, 125, 0.8)'
                        ],
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        }
        
        // Attendance Trend Chart
        const attendanceChart = document.getElementById('attendanceChart');
        if (attendanceChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.attendanceChartInstance) {
                window.attendanceChartInstance.destroy();
            }
            
            const attendanceCtx = attendanceChart.getContext('2d');
            
            window.attendanceChartInstance = new Chart(attendanceCtx, {
                type: 'line',
                data: {
                    labels: window.attendanceLabels || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                    datasets: [{
                        label: 'Present',
                        data: window.attendancePresent || [0, 0, 0, 0, 0],
                        borderColor: 'rgba(56, 239, 125, 1)',
                        backgroundColor: 'rgba(56, 239, 125, 0.1)',
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Absent',
                        data: window.attendanceAbsent || [0, 0, 0, 0, 0],
                        borderColor: 'rgba(252, 74, 26, 1)',
                        backgroundColor: 'rgba(252, 74, 26, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
        
        // Leave Distribution Chart
        const leaveChart = document.getElementById('leaveChart');
        if (leaveChart && typeof Chart !== 'undefined') {
            // Destroy existing chart if any
            if (window.leaveChartInstance) {
                window.leaveChartInstance.destroy();
            }
            
            const leaveCtx = leaveChart.getContext('2d');
            
            window.leaveChartInstance = new Chart(leaveCtx, {
                type: 'doughnut',
                data: {
                    labels: window.leaveLabels || ['Annual', 'Sick', 'Casual', 'Other'],
                    datasets: [{
                        data: window.leaveData || [0, 0, 0, 0],
                        backgroundColor: window.leaveColors || [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(118, 75, 162, 0.8)',
                            'rgba(17, 153, 142, 0.8)',
                            'rgba(200, 200, 200, 0.5)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true }
                        }
                    }
                }
            });
        }
        
        // Mark charts as initialized
        window.hrChartsInitialized = true;
        console.log('HR charts initialized successfully');
        
    } catch (error) {
        console.error('Error initializing charts:', error);
        // Silent fail - charts are optional and will retry on next page load
        // Only show toast for critical errors (Chart.js not loaded at all)
        if (window.uiManager && typeof Chart === 'undefined') {
            window.uiManager.showToast('Chart library not loaded. Please refresh the page.', 'error');
        }
    }
}

/* ============================================
   Job Postings JavaScript
   ============================================ */

// Initialize Job Postings Manager when on job postings page
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('jobPostingsPage')) {
        window.jobPostingsManager = new JobPostingsManager();
    }
});

class JobPostingsManager {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        // Search input with debounce
        const searchInput = document.getElementById('jobSearchInput');
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    this.applyFilters();
                }, 300);
            });
        }

        // Filter selects
        ['statusFilter', 'departmentFilter', 'employmentTypeFilter'].forEach(filterId => {
            const filter = document.getElementById(filterId);
            if (filter) {
                filter.addEventListener('change', () => this.applyFilters());
            }
        });

        // Create job form
        const createJobForm = document.getElementById('createJobForm');
        if (createJobForm) {
            createJobForm.addEventListener('submit', (e) => this.handleCreateJob(e));
            this.setupCharacterCounters(createJobForm);
            this.setupLengthValidation(createJobForm);
        }

        // Edit job form
        const editJobForm = document.getElementById('editJobForm');
        if (editJobForm) {
            editJobForm.addEventListener('submit', (e) => this.handleEditJob(e));
            this.setupCharacterCounters(editJobForm);
            this.setupLengthValidation(editJobForm);
        }
    }

    setupLengthValidation(form) {
        // Only validate length limits in real-time, NOT required fields
        const lengthFields = ['title', 'description', 'requirements', 'location'];
        
        lengthFields.forEach(fieldName => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (!input) return;

            const checkLength = () => {
                const length = input.value.length;
                const max = parseInt(input.getAttribute('maxlength')) || Infinity;
                const min = parseInt(input.getAttribute('minlength')) || 0;
                
                // Only show length errors, not required errors
                if (length === 0) {
                    this.clearFieldError(input);
                    return;
                }
                
                if (length > max) {
                    this.showFieldError(input, `Maximum ${max} characters allowed`);
                    return;
                }
                
                if (fieldName === 'title' && length < 3) {
                    this.showFieldError(input, 'Job title must be at least 3 characters');
                    return;
                }
                
                if (fieldName === 'description' && length < 50) {
                    this.showFieldError(input, 'Description must be at least 50 characters');
                    return;
                }
                
                if (fieldName === 'requirements' && length < 20) {
                    this.showFieldError(input, 'Requirements must be at least 20 characters');
                    return;
                }
                
                // Clear error if valid
                this.clearFieldError(input);
            };

            input.addEventListener('input', checkLength);
            input.addEventListener('blur', checkLength);
        });
    }

    setupCharacterCounters(form) {
        // Determine if this is create or edit form
        const isEditForm = form.id === 'editJobForm';
        
        const counters = [
            { field: 'title', counterId: isEditForm ? 'editTitleCount' : 'titleCount', max: 255 },
            { field: 'description', counterId: isEditForm ? 'editDescCount' : 'descCount', max: 5000, min: 50 },
            { field: 'requirements', counterId: isEditForm ? 'editReqCount' : 'reqCount', max: 3000, min: 20 },
            { field: 'location', counterId: isEditForm ? 'editLocCount' : 'locCount', max: 100 }
        ];

        counters.forEach(({ field, counterId, max, min }) => {
            const input = form.querySelector(`[name="${field}"]`);
            const counter = document.getElementById(counterId);
            if (!input || !counter) return;

            const updateCounter = () => {
                const length = input.value.length;
                counter.textContent = length;
                
                const counterDiv = counter.closest('.char-counter');
                if (!counterDiv) return;

                // Remove previous states
                counterDiv.classList.remove('warning', 'error');
                input.classList.remove('is-invalid', 'is-valid');

                // Apply states based on length
                if (length > max * 0.9) {
                    counterDiv.classList.add('warning');
                }
                if (length >= max) {
                    counterDiv.classList.add('error');
                    input.classList.add('is-invalid');
                } else if (min && length < min) {
                    if (length > 0) counterDiv.classList.add('warning');
                } else if (length > 0) {
                    input.classList.add('is-valid');
                }
            };

            input.addEventListener('input', updateCounter);
            input.addEventListener('blur', updateCounter);
            updateCounter(); // Initial call
        });
    }

    setupRealTimeValidation(form) {
        const fields = ['title', 'department', 'description', 'requirements', 'location', 'employment_type', 'status'];
        
        fields.forEach(fieldName => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (!input) return;

            const validateField = () => {
                this.clearFieldError(input);
                
                // Check HTML5 validity
                if (!input.checkValidity()) {
                    let message = '';
                    if (input.validity.valueMissing) {
                        message = 'This field is required';
                    } else if (input.validity.tooShort) {
                        message = `Minimum ${input.minLength} characters required`;
                    } else if (input.validity.tooLong) {
                        message = `Maximum ${input.maxLength} characters allowed`;
                    } else if (input.validity.rangeUnderflow) {
                        message = `Minimum value is ${input.min}`;
                    } else if (input.validity.rangeOverflow) {
                        message = `Maximum value is ${input.max}`;
                    }
                    
                    if (message) {
                        this.showFieldError(input, message);
                        return false;
                    }
                }
                
                // Additional custom validation
                if (fieldName === 'title' && input.value.length < 3) {
                    this.showFieldError(input, 'Job title must be at least 3 characters');
                    return false;
                }
                
                if (fieldName === 'description' && input.value.length > 0 && input.value.length < 50) {
                    this.showFieldError(input, 'Description must be at least 50 characters');
                    return false;
                }
                
                if (fieldName === 'requirements' && input.value.length > 0 && input.value.length < 20) {
                    this.showFieldError(input, 'Requirements must be at least 20 characters');
                    return false;
                }
                
                return true;
            };

            input.addEventListener('blur', validateField);
            input.addEventListener('change', validateField);
        });
    }

    showFieldError(input, message) {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        
        const formGroup = input.closest('.form-group-job');
        if (!formGroup) return;
        
        const errorDiv = formGroup.querySelector('.form-error');
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.classList.add('show');
        }
    }

    clearFieldError(input) {
        input.classList.remove('is-invalid');
        
        const formGroup = input.closest('.form-group-job');
        if (!formGroup) return;
        
        const errorDiv = formGroup.querySelector('.form-error');
        if (errorDiv) {
            errorDiv.textContent = '';
            errorDiv.classList.remove('show');
        }
    }

    clearAllErrors(form) {
        form.querySelectorAll('.form-error').forEach(error => {
            error.textContent = '';
            error.classList.remove('show');
        });
        form.querySelectorAll('.is-invalid').forEach(input => {
            input.classList.remove('is-invalid');
        });
    }

    validateForm(form) {
        this.clearAllErrors(form);
        let isValid = true;
        
        const requiredFields = ['title', 'department', 'description', 'requirements', 'location', 'employment_type', 'status'];
        
        requiredFields.forEach(fieldName => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (!input) return;
            
            if (!input.value.trim()) {
                this.showFieldError(input, 'This field is required');
                isValid = false;
            } else if (fieldName === 'title' && input.value.trim().length < 3) {
                this.showFieldError(input, 'Job title must be at least 3 characters');
                isValid = false;
            } else if (fieldName === 'description' && input.value.trim().length < 50) {
                this.showFieldError(input, 'Description must be at least 50 characters');
                isValid = false;
            } else if (fieldName === 'requirements' && input.value.trim().length < 20) {
                this.showFieldError(input, 'Requirements must be at least 20 characters');
                isValid = false;
            }
        });
        
        return isValid;
    }

    applyFilters() {
        const searchInput = document.getElementById('jobSearchInput');
        const statusFilter = document.getElementById('statusFilter');
        const departmentFilter = document.getElementById('departmentFilter');
        const employmentTypeFilter = document.getElementById('employmentTypeFilter');

        const params = new URLSearchParams();
        
        if (searchInput && searchInput.value) params.append('search', searchInput.value);
        if (statusFilter && statusFilter.value !== 'all') params.append('status', statusFilter.value);
        if (departmentFilter && departmentFilter.value !== 'all') params.append('department', departmentFilter.value);
        if (employmentTypeFilter && employmentTypeFilter.value !== 'all') params.append('employment_type', employmentTypeFilter.value);

        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    async handleCreateJob(e) {
        e.preventDefault();
        const form = e.target;
        
        // Client-side validation first
        if (!this.validateForm(form)) {
            this.showToast('Please fix the validation errors and try again.', 'error');
            return;
        }
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            this.setLoading(form, true);

            const response = await fetch('/hr/job-postings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                this.showToast(result.message, 'success');
                this.closeModal('createJobModal');
                setTimeout(() => window.location.reload(), 500);
            } else {
                this.handleValidationErrors(result.errors);
            }
        } catch (error) {
            this.showToast('Failed to create job posting. Please try again.', 'error');
            console.error('Create job error:', error);
        } finally {
            this.setLoading(form, false);
        }
    }

    async handleEditJob(e) {
        e.preventDefault();
        const form = e.target;
        const jobId = form.dataset.jobId;
        
        // Client-side validation first
        if (!this.validateForm(form)) {
            this.showToast('Please fix the validation errors and try again.', 'error');
            return;
        }
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            this.setLoading(form, true);

            const response = await fetch(`/hr/job-postings/${jobId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                this.showToast(result.message, 'success');
                this.closeModal('editJobModal');
                setTimeout(() => window.location.reload(), 500);
            } else {
                this.handleValidationErrors(result.errors);
            }
        } catch (error) {
            this.showToast('Failed to update job posting. Please try again.', 'error');
            console.error('Edit job error:', error);
        } finally {
            this.setLoading(form, false);
        }
    }

    async editJob(jobId) {
        try {
            const response = await fetch(`/hr/job-postings/${jobId}/edit`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });

            const result = await response.json();

            if (result.success) {
                this.populateEditForm(result.data);
                this.openModal('editJobModal');
            } else {
                this.showToast(result.message || 'Failed to load job details', 'error');
            }
        } catch (error) {
            this.showToast('Failed to load job details. Please try again.', 'error');
            console.error('Load job error:', error);
        }
    }

    populateEditForm(data) {
        const form = document.getElementById('editJobForm');
        if (!form) return;

        form.dataset.jobId = data.id;
        
        const fields = ['title', 'description', 'requirements', 'department', 'location', 
                         'salary', 'employment_type', 'status'];
        
        fields.forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (input && data[field]) {
                input.value = data[field];
            }
        });
    }

    async toggleJobStatus(jobId) {
        if (!confirm('Are you sure you want to change the status of this job posting?')) {
            return;
        }

        try {
            const response = await fetch(`/hr/job-postings/${jobId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                this.showToast(result.message, 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                this.showToast(result.message, 'error');
            }
        } catch (error) {
            this.showToast('Failed to toggle status. Please try again.', 'error');
            console.error('Toggle status error:', error);
        }
    }

    async deleteJob(jobId) {
        if (!confirm('Are you sure you want to delete this job posting? This action cannot be undone.')) {
            return;
        }

        try {
            const response = await fetch(`/hr/job-postings/${jobId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                this.showToast(result.message, 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                this.showToast(result.message, 'error');
            }
        } catch (error) {
            this.showToast('Failed to delete job posting. Please try again.', 'error');
            console.error('Delete job error:', error);
        }
    }

    async duplicateJob(jobId) {
        try {
            const response = await fetch(`/hr/job-postings/${jobId}/duplicate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                this.showToast(result.message, 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                this.showToast(result.message, 'error');
            }
        } catch (error) {
            this.showToast('Failed to duplicate job posting. Please try again.', 'error');
            console.error('Duplicate job error:', error);
        }
    }

    async viewApplications(jobId) {
        try {
            const response = await fetch(`/hr/job-postings/${jobId}/applications`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });

            const result = await response.json();

            if (result.success) {
                this.populateApplicationsModal(result.data);
                this.openModal('applicationsModal');
            } else {
                this.showToast(result.message || 'Failed to load applications', 'error');
            }
        } catch (error) {
            this.showToast('Failed to load applications. Please try again.', 'error');
            console.error('Load applications error:', error);
        }
    }

    populateApplicationsModal(data) {
        const modalBody = document.getElementById('applicationsModalBody');
        if (!modalBody) return;

        const { job, applications, statistics } = data;

        let applicationsHtml = '';
        if (applications.length === 0) {
            applicationsHtml = `
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No applications yet for this position.</p>
                </div>
            `;
        } else {
            applicationsHtml = applications.map(app => `
                <div class="application-item d-flex align-items-center p-3 border-bottom">
                    <div class="applicant-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 45px; height: 45px; font-weight: 600;">
                        ${this.getInitials(app.user?.name || 'Unknown')}
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${app.user?.name || 'Unknown'}</h6>
                        <small class="text-muted">Applied ${new Date(app.created_at).toLocaleDateString()}</small>
                    </div>
                    <span class="badge bg-${this.getStatusColor(app.status)}">${app.status}</span>
                </div>
            `).join('');
        }

        modalBody.innerHTML = `
            <div class="mb-4">
                <h6 class="fw-semibold mb-2">${job.title}</h6>
                <div class="d-flex gap-3 text-muted small">
                    <span><i class="fas fa-users me-1"></i> ${statistics.total} Applications</span>
                    <span><i class="fas fa-clock me-1"></i> ${statistics.submitted} Pending</span>
                    <span><i class="fas fa-check-circle me-1"></i> ${statistics.selected} Selected</span>
                </div>
            </div>
            <div class="applications-list" style="max-height: 400px; overflow-y: auto;">
                ${applicationsHtml}
            </div>
        `;
    }

    getInitials(name) {
        return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    }

    getStatusColor(status) {
        const colors = {
            'submitted': 'warning',
            'under_review': 'info',
            'shortlisted': 'primary',
            'interview_scheduled': 'success',
            'selected': 'success',
            'rejected': 'danger'
        };
        return colors[status] || 'secondary';
    }

    handleValidationErrors(errors) {
        if (!errors) return;
        
        Object.entries(errors).forEach(([field, messages]) => {
            const input = document.querySelector(`[name="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                const existingError = input.parentElement.querySelector('.invalid-feedback');
                if (existingError) existingError.remove();
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = Array.isArray(messages) ? messages[0] : messages;
                input.parentElement.appendChild(errorDiv);
            }
        });
        this.showToast('Please fix the validation errors and try again.', 'error');
    }

    setLoading(form, isLoading) {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = isLoading;
            submitBtn.innerHTML = isLoading ? 
                '<span class="spinner-border spinner-border-sm me-2"></span>Saving...' : 
                submitBtn.dataset.originalText || 'Save';
        }
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal && typeof bootstrap !== 'undefined') {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }

    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal && typeof bootstrap !== 'undefined') {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        }
    }

    showToast(message, type = 'info') {
        if (window.uiManager && window.uiManager.showToast) {
            window.uiManager.showToast(message, type);
        } else {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    }
}
