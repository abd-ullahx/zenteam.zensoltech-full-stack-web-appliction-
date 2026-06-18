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
            markAsRead: '/hr/notifications/:notification/mark-as-read',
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
        if (window.hrChartsInitialized) return;
        
        // --- 1. Recruitment Pipeline Chart ---
        const recruitmentChart = document.getElementById('recruitmentChart');
        if (recruitmentChart && typeof Chart !== 'undefined') {
            if (window.recruitmentChartInstance) window.recruitmentChartInstance.destroy();
            
            const ctx = recruitmentChart.getContext('2d');
            
            // Create Gradients
            const gradApplied = ctx.createLinearGradient(0, 0, 0, 300);
            gradApplied.addColorStop(0, 'rgba(99, 102, 241, 1)');
            gradApplied.addColorStop(1, 'rgba(99, 102, 241, 0.6)');
            
            const gradInterview = ctx.createLinearGradient(0, 0, 0, 300);
            gradInterview.addColorStop(0, 'rgba(20, 184, 166, 1)');
            gradInterview.addColorStop(1, 'rgba(20, 184, 166, 0.6)');
            
            const gradOffer = ctx.createLinearGradient(0, 0, 0, 300);
            gradOffer.addColorStop(0, 'rgba(249, 115, 22, 1)');
            gradOffer.addColorStop(1, 'rgba(249, 115, 22, 0.6)');
            
            const gradHired = ctx.createLinearGradient(0, 0, 0, 300);
            gradHired.addColorStop(0, 'rgba(34, 197, 94, 1)');
            gradHired.addColorStop(1, 'rgba(34, 197, 94, 0.6)');

            const recruitmentData = window.recruitmentData || [0, 0, 0, 0];
            const maxValue = Math.max(...recruitmentData, 5);
            const yAxisMax = Math.ceil(maxValue * 1.2 / 2) * 2;

            window.recruitmentChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: window.recruitmentLabels || ['Applied', 'Interviewed', 'Offer Sent', 'Hired'],
                    datasets: [{
                        label: 'Candidates',
                        data: recruitmentData,
                        backgroundColor: [gradApplied, gradInterview, gradOffer, gradHired],
                        borderRadius: 12,
                        borderSkipped: false,
                        barThickness: 50,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            padding: 12,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280', font: { size: 12, weight: '500' } }
                        },
                        y: {
                            beginAtZero: true,
                            max: yAxisMax,
                            grid: { color: '#f3f4f6', borderDash: [5, 5] },
                            ticks: { 
                                stepSize: Math.ceil(yAxisMax / 5),
                                color: '#9ca3af'
                            }
                        }
                    }
                }
            });
        }
        
        // --- 2. Attendance Trend Chart ---
        const attendanceChart = document.getElementById('attendanceChart');
        if (attendanceChart && typeof Chart !== 'undefined') {
            if (window.attendanceChartInstance) window.attendanceChartInstance.destroy();
            
            const ctx = attendanceChart.getContext('2d');
            
            // Create Area Gradients
            const gradPresent = ctx.createLinearGradient(0, 0, 0, 300);
            gradPresent.addColorStop(0, 'rgba(34, 197, 94, 0.2)');
            gradPresent.addColorStop(1, 'rgba(34, 197, 94, 0)');
            
            const gradAbsent = ctx.createLinearGradient(0, 0, 0, 300);
            gradAbsent.addColorStop(0, 'rgba(239, 68, 68, 0.2)');
            gradAbsent.addColorStop(1, 'rgba(239, 68, 68, 0)');
            
            window.attendanceChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: window.attendanceLabels || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                    datasets: [{
                        label: 'Present',
                        data: window.attendancePresent || [0, 0, 0, 0, 0],
                        borderColor: '#22c55e',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#22c55e',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        backgroundColor: gradPresent,
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Absent',
                        data: window.attendanceAbsent || [0, 0, 0, 0, 0],
                        borderColor: '#ef4468',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#ef4468',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        backgroundColor: gradAbsent,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: { 
                                usePointStyle: true, 
                                pointStyle: 'circle',
                                padding: 20,
                                font: { size: 12, weight: '600' }
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f3f4f6' },
                            ticks: { color: '#9ca3af' }
                        }
                    }
                }
            });
        }
        
        // --- 3. Leave Distribution Chart ---
        const leaveChart = document.getElementById('leaveChart');
        if (leaveChart && typeof Chart !== 'undefined') {
            if (window.leaveChartInstance) window.leaveChartInstance.destroy();
            
            const ctx = leaveChart.getContext('2d');
            const leaveData = window.leaveData || [0];
            const totalLeaves = leaveData.reduce((a, b) => a + b, 0);

            window.leaveChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: window.leaveLabels || ['No Data'],
                    datasets: [{
                        data: leaveData.length ? leaveData : [1],
                        backgroundColor: window.leaveColors || ['#f3f4f6'],
                        hoverOffset: 15,
                        borderWidth: 4,
                        borderColor: '#fff',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { 
                                usePointStyle: true, 
                                padding: 15,
                                font: { size: 12 } 
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            padding: 12,
                            cornerRadius: 8
                        }
                    }
                },
                plugins: [{
                    id: 'centerText',
                    beforeDraw(chart) {
                        const { width, height, ctx } = chart;
                        ctx.save();
                        const centerX = width / 2;
                        const centerY = height / 2;
                        
                        // Main Number
                        ctx.font = 'bold 28px Inter, sans-serif';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillStyle = '#111827';
                        ctx.fillText(totalLeaves, centerX, centerY - 8);
                        
                        // Label text
                        ctx.font = '500 11px Inter, sans-serif';
                        ctx.fillStyle = '#6b7280';
                        ctx.fillText('TOTAL LEAVES', centerX, centerY + 12);
                        ctx.restore();
                    }
                }]
            });
        }
        
        window.hrChartsInitialized = true;
    } catch (error) {
        console.error('Chart Error:', error);
    }
}

/* ============================================
   Job Postings JavaScript
   ============================================ */

// Initialize Job Postings Manager when on job postings page
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('jobPostingsPage')) {
        window.jobPostingsManager = new window.JobPostingsManager();
    }
});

if (typeof window.JobPostingsManager === 'undefined') {
    window.JobPostingsManager = class JobPostingsManager {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        // Search input - only on Enter key
        const searchInput = document.getElementById('jobSearchInput');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.applyFilters();
                }
            });
        }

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
        // Use existing modal directly
        const modal = document.getElementById(`deleteJobModal${jobId}`);
        if (modal) {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }

    async performDeleteJob(jobId) {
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
};
}

/* ============================================
   Candidate/Applications Management
   ============================================
 * Manages candidate modal interactions and status updates
 * for the HR applications page.
 */
if (typeof window.CandidateManager === 'undefined') {
    window.CandidateManager = class CandidateManager {
    /**
     * Initialize CandidateManager
     * @param {Array} applicationsData - Array of candidate application objects
     */
    constructor(applicationsData = []) {
        this.applicationsData = applicationsData;
        this.currentCandidateIndex = null;
        this.selectedStatus = null;
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        // Status color mapping for UI display
        this.statusColors = {
            'new': '#3b82f6',
            'under-review': '#f59e0b',
            'shortlisted': '#22c55e',
            'interview': '#8b5cf6',
            'rejected': '#ef4444',
            'hired': '#10b981'
        };

        // Status options for dropdown
        this.statusOptions = ['new', 'under-review', 'shortlisted', 'interview', 'rejected'];
    }

    /**
     * Set/Update applications data
     * @param {Array} data - Candidate applications array
     */
    setData(data) {
        this.applicationsData = data;
    }

    /**
     * Open candidate detail modal with full profile
     * @param {number} index - Index of candidate in applicationsData array
     */
    openCandidateModal(index) {
        this.currentCandidateIndex = index;
        const candidate = this.applicationsData[index] || {};
        const modalBody = document.getElementById('candidateModalBody');

        if (!candidate || !candidate.name) {
            this.showToast('No candidate data available', 'warning');
            return;
        }

        // Generate status options HTML
        const statusOptionsHtml = this.statusOptions.map(status =>
            `<option value="${status}" ${candidate.status === status ? 'selected' : ''}>
                ${status.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}
            </option>`
        ).join('');

        // Render modal content
        modalBody.innerHTML = this.generateModalHtml(candidate, statusOptionsHtml);

        // Show modal
        const modalElement = document.getElementById('candidateModal');
        if (modalElement && typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }

    /**
     * Generate HTML for candidate modal
     * @param {Object} candidate - Candidate data object
     * @param {string} statusOptionsHtml - HTML string for status dropdown options
     * @returns {string} Complete modal HTML
     */
    generateModalHtml(candidate, statusOptionsHtml) {
        const statusColor = this.statusColors[candidate.status] || '#9ca3af';

        return `
            <div class="candidate-detail">
                <!-- Header Section -->
                <div class="p-4 border-bottom">
                    <div class="d-flex align-items-start gap-3">
                        <div class="candidate-avatar-large" style="background: ${candidate.color}; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: 600;">
                            ${candidate.initials}
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="fw-semibold mb-1">${candidate.name}</h4>
                            <p class="text-muted mb-2">${candidate.position}</p>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge" style="background: ${statusColor}; text-transform: capitalize;">
                                    ${candidate.status.replace('-', ' ')}
                                </span>
                                <span class="rating-stars text-warning">
                                    <i class="fas fa-star"></i> ${candidate.rating}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact & Documents -->
                <div class="p-4 border-bottom">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Contact Information</h6>
                            <div class="mb-2"><i class="fas fa-envelope text-muted me-2"></i> ${candidate.email}</div>
                            <div class="mb-2"><i class="fas fa-phone text-muted me-2"></i> ${candidate.phone || 'N/A'}</div>
                            <div class="mb-2"><i class="fas fa-calendar text-muted me-2"></i> Applied: ${candidate.applied}</div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Documents</h6>
                            <button class="btn btn-sm btn-outline-primary me-2" onclick="window.candidateManager.viewDocument('resume', '${candidate.name}')">
                                <i class="fas fa-file-pdf me-1"></i> Resume
                            </button>
                            <button class="btn btn-sm btn-outline-primary" onclick="window.candidateManager.viewDocument('cover', '${candidate.name}')">
                                <i class="fas fa-file-alt me-1"></i> Cover Letter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="p-4 border-bottom">
                    <h6 class="fw-semibold mb-3">Quick Actions</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-success" onclick="window.candidateManager.updateStatus('${candidate.status}', 'shortlisted')">
                            <i class="fas fa-check me-1"></i> Shortlist
                        </button>
                        <button class="btn btn-danger" onclick="window.candidateManager.updateStatus('${candidate.status}', 'rejected')">
                            <i class="fas fa-times me-1"></i> Reject
                        </button>
                        <button class="btn btn-info" onclick="window.candidateManager.scheduleInterview()">
                            <i class="fas fa-calendar me-1"></i> Schedule Interview
                        </button>
                        <button class="btn btn-outline-secondary" onclick="window.candidateManager.sendEmail()">
                            <i class="fas fa-envelope me-1"></i> Send Email
                        </button>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="p-4">
                    <h6 class="fw-semibold mb-3">Update Status</h6>
                    <select class="form-select mb-2" onchange="window.candidateManager.updateStatusFromSelect(this.value)">
                        <option value="">Select Status...</option>
                        ${statusOptionsHtml}
                    </select>
                    <button class="btn btn-dark w-100" onclick="window.candidateManager.saveStatus()">Update Status</button>
                </div>
            </div>
        `;
    }

    /**
     * Update candidate status via API call
     * @param {string} currentStatus - Current status of candidate
     * @param {string} newStatus - New status to set
     */
    async updateStatus(currentStatus, newStatus) {
        const candidate = this.applicationsData[this.currentCandidateIndex];
        if (!candidate) {
            this.showToast('Candidate data not found', 'error');
            return;
        }

        const actionText = newStatus === 'shortlisted' ? 'shortlist' :
                          newStatus === 'rejected' ? 'reject' : 'update';

        // Use UI Utils confirmation modal only
        window.uiUtils.confirm(
            'Update Candidate Status',
            `Are you sure you want to ${actionText} this candidate?`,
            () => {
                this.performStatusUpdate(currentStatus, newStatus);
            },
            {
                confirmText: actionText.charAt(0).toUpperCase() + actionText.slice(1),
                confirmClass: newStatus === 'rejected' ? 'btn-danger' : 'btn-success'
            }
        );
    }

    async performStatusUpdate(currentStatus, newStatus) {
        const candidate = this.applicationsData[this.currentCandidateIndex];
        if (!candidate) {
            this.showToast('Candidate data not found', 'error');
            return;
        }

        // Show loading state - disable action buttons
        const buttons = document.querySelectorAll('.btn-success, .btn-danger, .btn-dark');
        buttons.forEach(btn => btn.disabled = true);

        try {
            const response = await fetch(`/hr/applications/${candidate.id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: newStatus,
                    reason: prompt('Enter reason (optional):') || null
                })
            });

            const data = await response.json();

            // Re-enable buttons
            buttons.forEach(btn => btn.disabled = false);

            if (data.success) {
                this.showToast(data.message || `Candidate ${actionText}ed successfully!`, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                this.showToast(data.message || 'Update failed. Please try again.', 'error');
            }
        } catch (error) {
            buttons.forEach(btn => btn.disabled = false);
            this.showToast('Network error. Please check your connection and try again.', 'error');
            console.error('Status update error:', error);
        }
    }

    /**
     * Handle status selection from dropdown
     * @param {string} status - Selected status value
     */
    updateStatusFromSelect(status) {
        this.selectedStatus = status;
    }

    /**
     * Save status update from dropdown via API call
     */
    async saveStatus() {
        const candidate = this.applicationsData[this.currentCandidateIndex];
        if (!candidate) {
            this.showToast('Candidate data not found', 'error');
            return;
        }

        if (!this.selectedStatus) {
            this.showToast('Please select a status first', 'warning');
            return;
        }

        // Show loading state on save button
        const saveBtn = document.querySelector('button[onclick="window.candidateManager.saveStatus()"]');
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
        }

        try {
            const response = await fetch(`/hr/applications/${candidate.id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: this.selectedStatus,
                    reason: null
                })
            });

            const data = await response.json();

            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Update Status';
            }

            if (data.success) {
                this.showToast(data.message || 'Status updated successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                this.showToast(data.message || 'Failed to update status.', 'error');
            }
        } catch (error) {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Update Status';
            }
            this.showToast('Network error. Please check your connection and try again.', 'error');
            console.error('Status update error:', error);
        }
    }

    /**
     * Schedule interview (placeholder for future implementation)
     */
    scheduleInterview() {
        this.showToast('Interview scheduling - Coming soon!', 'info');
    }

    /**
     * Send email to candidate (placeholder for future implementation)
     */
    sendEmail() {
        this.showToast('Email composer - Coming soon!', 'info');
    }

    /**
     * View candidate document (resume/cover letter)
     * @param {string} type - Document type ('resume' or 'cover')
     * @param {string} candidateName - Name of candidate for display
     */
    viewDocument(type, candidateName) {
        const candidate = this.applicationsData[this.currentCandidateIndex];
        const modalBody = document.getElementById('candidateModalBody');

        if (!modalBody) return;

        const documentTitle = type === 'resume' ? 'Resume/CV' : 'Cover Letter';

        modalBody.innerHTML = `
            <div class="document-viewer p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-semibold mb-0">
                        <i class="fas fa-file-pdf text-danger me-2"></i>
                        ${candidateName} - ${documentTitle}
                    </h5>
                    <button class="btn btn-outline-secondary btn-sm" onclick="window.candidateManager.restoreCandidateModal()">
                        <i class="fas fa-arrow-left me-1"></i>Back to Profile
                    </button>
                </div>
                <div class="document-preview bg-light rounded p-4 text-center" style="min-height: 400px;">
                    <i class="fas fa-file-pdf text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">Document preview would load here</p>
                    ${candidate?.resume_path ? `
                        <a href="/storage/${candidate.resume_path}" target="_blank" class="btn btn-primary mt-3">
                            <i class="fas fa-download me-1"></i> Download ${documentTitle}
                        </a>
                    ` : ''}
                </div>
            </div>
        `;
    }

    /**
     * Restore main candidate modal from document view
     */
    restoreCandidateModal() {
        if (this.currentCandidateIndex !== null) {
            this.openCandidateModal(this.currentCandidateIndex);
        }
    }

    /**
     * Display toast notification
     * @param {string} message - Message to display
     * @param {string} type - Toast type: 'success', 'error', 'warning', 'info'
     */
    showToast(message, type = 'info') {
        if (window.uiManager && window.uiManager.showToast) {
            window.uiManager.showToast(message, type);
            return;
        }

        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : type === 'warning' ? 'warning' : 'info'} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
};
}

// Initialize CandidateManager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Only initialize if on applications page
    if (document.getElementById('candidateModalBody') || document.querySelector('.applications-table')) {
        window.candidateManager = new window.CandidateManager();
    }
});
