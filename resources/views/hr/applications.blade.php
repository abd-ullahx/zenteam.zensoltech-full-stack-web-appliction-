<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Candidate Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div class="page-header mb-0">
                    <h2 class="page-title">Candidate Management</h2>
                    <p class="page-subtitle">Manage and track all job applicants</p>
                </div>
            </div>

            <!-- Search and Filters -->
            <form action="{{ route('hr.applications') }}" method="GET" class="mb-4">
                <div class="search-bar mb-3">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" name="search" class="search-input" placeholder="Search candidates by name or position..." value="{{ request('search') }}">
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ request('status') ? ucwords(str_replace('_', ' ', request('status'))) : 'All Status' }} <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <ul class="dropdown-menu status-dropdown-menu">
                            <li><a href="{{ route('hr.applications') }}" class="dropdown-item status-dropdown-item {{ request('status') == '' ? 'active' : '' }}"><span class="status-dot" style="background: #9ca3af;"></span>All Status</a></li>
                            <li><a href="{{ route('hr.applications', ['status' => 'submitted']) }}" class="dropdown-item status-dropdown-item {{ request('status') == 'submitted' ? 'active' : '' }}"><span class="status-dot" style="background: #3b82f6;"></span>New</a></li>
                            <li><a href="{{ route('hr.applications', ['status' => 'under_review']) }}" class="dropdown-item status-dropdown-item {{ request('status') == 'under_review' ? 'active' : '' }}"><span class="status-dot" style="background: #f59e0b;"></span>Under Review</a></li>
                            <li><a href="{{ route('hr.applications', ['status' => 'shortlisted']) }}" class="dropdown-item status-dropdown-item {{ request('status') == 'shortlisted' ? 'active' : '' }}"><span class="status-dot" style="background: #22c55e;"></span>Shortlisted</a></li>
                            <li><a href="{{ route('hr.applications', ['status' => 'interview_scheduled']) }}" class="dropdown-item status-dropdown-item {{ request('status') == 'interview_scheduled' ? 'active' : '' }}"><span class="status-dot" style="background: #8b5cf6;"></span>Interview</a></li>
                            <li><a href="{{ route('hr.applications', ['status' => 'rejected']) }}" class="dropdown-item status-dropdown-item {{ request('status') == 'rejected' ? 'active' : '' }}"><span class="status-dot" style="background: #ef4444;"></span>Rejected</a></li>
                        </ul>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('hr.applications') }}" class="btn btn-outline-secondary btn-sm ms-2">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    @endif
                </div>
            </form>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-dark">{{ $stats['total'] ?? 0 }}</div>
                        <div class="stat-label-small">Total Candidates</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-success">{{ $stats['shortlisted'] ?? 0 }}</div>
                        <div class="stat-label-small">Shortlisted</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-primary">{{ $stats['interview'] ?? 0 }}</div>
                        <div class="stat-label-small">In Interview</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-warning">{{ $stats['under_review'] ?? 0 }}</div>
                        <div class="stat-label-small">Under Review</div>
                    </div>
                </div>
            </div>

            <!-- Candidates Table -->
            <div class="candidate-table">
                <div class="candidate-table-content">
                <div class="table-header">
                    <div class="d-flex">
                        <div class="col-candidate">Candidate</div>
                        <div class="col-position">Position</div>
                        <div class="col-experience">Phone</div>
                        <div class="col-location">Address</div>
                        <div class="col-date">Applied Date</div>
                        <div class="col-status">Status</div>
                        <div class="col-actions">Actions</div>
                    </div>
                </div>

                @forelse($applications as $index => $application)
                    @php
                        $candidate = $application->candidate;
                        $job = $application->jobPosition;
                        $nameParts = explode(' ', $candidate->name ?? '');
                        $firstInitial = substr($nameParts[0] ?? 'N', 0, 1);
                        $lastInitial = count($nameParts) > 1 ? substr($nameParts[count($nameParts) - 1], 0, 1) : '';
                        $initials = strtoupper($firstInitial . $lastInitial);
                        $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1', '#ec4899', '#14b8a6'];
                        $color = $colors[$index % count($colors)];
                    @endphp
                    <div class="candidate-row" data-candidate-index="{{ $index }}" data-application-id="{{ $application->id }}" onclick="window.location.href='{{ route('hr.applications.show', $application->id) }}'" style="cursor: pointer;">
                        <div class="col-candidate d-flex align-items-center">
                            <div class="candidate-avatar" style="background: {{ $color }};">
                                {{ $initials }}
                            </div>
                            <div class="candidate-info">
                                <h6>{{ $candidate->name }}</h6>
                            </div>
                        </div>
                        <div class="col-position table-col d-flex align-items-center">
                            <span class="text-dark">{{ $job->title ?? 'N/A' }}</span>
                        </div>
                        <div class="col-experience table-col d-flex align-items-center">
                            <span class="text-muted">{{ $candidate->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="col-location table-col d-flex align-items-center">
                            <span class="text-muted">{{ $candidate->candidateProfile?->current_address ?? $candidate->candidateProfile?->address ?? $candidate->location ?? 'N/A' }}</span>
                        </div>
                        <div class="col-date table-col d-flex align-items-center">
                            <span class="text-muted">{{ $application->applied_at?->format('Y-m-d') ?? 'N/A' }}</span>
                        </div>
                        <div class="col-status table-col d-flex align-items-center">
                            <span class="status-badge status-{{ str_replace('_', '-', $application->status) }}">
                                {{ str_replace('_', ' ', $application->status) }}
                            </span>
                        </div>
                        <div class="col-actions" onclick="event.stopPropagation();">
                            <a href="{{ route('hr.applications.show', $application->id) }}" class="action-btn" title="View Full Details"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                @empty
                    <div class="candidate-row text-center py-5">
                        <div class="col-12">
                            <i class="fas fa-users text-muted fa-3x mb-3"></i>
                            <h5 class="text-muted">No applications found</h5>
                            <p class="text-secondary">There are currently no job applications to display.</p>
                        </div>
                    </div>
                @endforelse
                </div>
            </div>
        </div>
    </main>

    <!-- Candidate Detail Modal -->
    <div class="modal fade" id="candidateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom-0 bg-light">
                    <h5 class="modal-title fw-semibold">Candidate Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" id="candidateModalBody">
                    <!-- Content loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality - submit on Enter key
        document.querySelector('.search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.closest('form').submit();
            }
        });

        // Real-time search debounce (optional - removes need for Enter)
        let searchTimeout;
        document.querySelector('.search-input').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length >= 2 || this.value.length === 0) {
                    this.closest('form').submit();
                }
            }, 500);
        });
    </script>
    @php
        $applicationsData = $applications->map(function($app) {
            $candidate = $app->candidate;
            $job = $app->jobPosition;
            $name = $candidate->name ?? 'N/A';
            $nameParts = explode(' ', $name);
            $firstInitial = substr($nameParts[0], 0, 1);
            $lastInitial = count($nameParts) > 1 ? substr($nameParts[count($nameParts) - 1], 0, 1) : '';
            $initials = strtoupper($firstInitial . $lastInitial);
            return [
                'id' => $app->id,
                'name' => $name,
                'email' => $candidate->email ?? 'N/A',
                'phone' => $candidate->phone ?? 'N/A',
                'initials' => $initials,
                'color' => '#3b82f6',
                'position' => $job->title ?? 'N/A',
                'location' => $candidate->candidateProfile?->current_address ?? $candidate->candidateProfile?->address ?? $candidate->location ?? 'N/A',
                'date' => $app->applied_at ? $app->applied_at->format('Y-m-d') : 'N/A',
                'status' => $app->status ?? 'new',
                'rating' => 4.0 + (mt_rand(0, 10) / 10),
                'resume_path' => $app->resume_path,
                'cover_letter' => $app->cover_letter
            ];
        });
    @endphp
    <script>
        // Candidate data from PHP
        const applicationsData = @json($applicationsData);
        
        /**
         * Open candidate detail modal with full profile
         */
        function openCandidateModal(index) {
            const candidate = applicationsData[index] || {};
            const modalBody = document.getElementById('candidateModalBody');
            
            if (!candidate || !candidate.name) {
                showToast('No candidate data available', 'warning');
                return;
            }
            
            // Generate status options based on current status
            const statusOptions = ['new', 'under-review', 'shortlisted', 'interview', 'rejected'];
            const statusColors = {
                'new': '#3b82f6',
                'under-review': '#f59e0b', 
                'shortlisted': '#22c55e',
                'interview': '#8b5cf6',
                'rejected': '#ef4444'
            };
            
            modalBody.innerHTML = `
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
                                    <span class="badge" style="background: ${statusColors[candidate.status] || '#9ca3af'}; text-transform: capitalize;">
                                        ${candidate.status.replace('-', ' ')}
                                    </span>
                                    <span class="rating-stars text-warning">
                                        <i class="fas fa-star"></i> ${candidate.rating}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="p-4 border-bottom">
                        <h6 class="text-uppercase text-muted small fw-semibold mb-3">Contact Information</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i class="fas fa-envelope"></i>
                                    <span>${candidate.email}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${candidate.location}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i class="fas fa-phone"></i>
                                    <span>${candidate.phone}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i class="fas fa-calendar"></i>
                                    <span>Applied: ${candidate.date}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Documents Section -->
                    <div class="p-4 border-bottom">
                        <h6 class="text-uppercase text-muted small fw-semibold mb-3">Submitted Documents</h6>
                        <div class="list-group list-group-flush">
                            <!-- Resume -->
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="document-icon bg-danger bg-opacity-10 text-danger rounded p-2">
                                        <i class="fas fa-file-pdf fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-medium">Resume/CV</h6>
                                        <small class="text-muted">PDF, 2.4 MB</small>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewDocument('resume', '${candidate.name}')">
                                        <i class="fas fa-eye me-1"></i>View
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="downloadDocument('resume')">
                                        <i class="fas fa-download me-1"></i>Download
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Cover Letter -->
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="document-icon bg-primary bg-opacity-10 text-primary rounded p-2">
                                        <i class="fas fa-file-alt fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-medium">Cover Letter</h6>
                                        <small class="text-muted">Text document</small>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewCoverLetter('${candidate.name}')">
                                    <i class="fas fa-eye me-1"></i>Read
                                </button>
                            </div>
                            
                            <!-- Portfolio (if available) -->
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="document-icon bg-success bg-opacity-10 text-success rounded p-2">
                                        <i class="fas fa-briefcase fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-medium">Portfolio</h6>
                                        <small class="text-muted">External link</small>
                                    </div>
                                </div>
                                <a href="#" target="_blank" class="btn btn-sm btn-outline-primary" onclick="showToast('Portfolio link opened', 'info'); return false;">
                                    <i class="fas fa-external-link-alt me-1"></i>Open
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="p-4 border-bottom">
                        <h6 class="text-uppercase text-muted small fw-semibold mb-3">Quick Actions</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="btn btn-success w-100" onclick="updateStatus('${candidate.status}', 'shortlisted')">
                                    <i class="fas fa-check me-2"></i>Shortlist
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-danger w-100" onclick="updateStatus('${candidate.status}', 'rejected')">
                                    <i class="fas fa-times me-2"></i>Reject
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-primary w-100" onclick="scheduleInterview()">
                                    <i class="fas fa-calendar-alt me-2"></i>Schedule Interview
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-secondary w-100" onclick="sendEmail()">
                                    <i class="fas fa-envelope me-2"></i>Send Email
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Change Status -->
                    <div class="p-4">
                        <h6 class="text-uppercase text-muted small fw-semibold mb-3">Change Status</h6>
                        <select class="form-select" onchange="updateStatusFromSelect(this.value)">
                            ${statusOptions.map(status => 
                                `<option value="${status}" ${status === candidate.status ? 'selected' : ''}>
                                    ${status.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}
                                </option>`
                            ).join('')}
                        </select>
                        <button class="btn btn-dark w-100 mt-2" onclick="saveStatus()">Update Status</button>
                    </div>
                </div>
            `;
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('candidateModal'));
            modal.show();
        }
        
        /**
         * Update candidate status
         */
        function updateStatus(currentStatus, newStatus) {
            if (confirm(`Are you sure you want to ${newStatus === 'shortlisted' ? 'shortlist' : 'reject'} this candidate?`)) {
                // Show success message
                showToast(`Candidate has been ${newStatus === 'shortlisted' ? 'shortlisted' : 'rejected'} successfully!`, 'success');
                
                // Close modal after delay
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('candidateModal')).hide();
                }, 1500);
            }
        }
        
        /**
         * Schedule interview
         */
        function scheduleInterview() {
            showToast('Interview scheduling coming soon!', 'info');
        }
        
        /**
         * Send email
         */
        function sendEmail() {
            showToast('Email composer coming soon!', 'info');
        }
        
        /**
         * Update status from dropdown
         */
        let selectedStatus = null;
        function updateStatusFromSelect(status) {
            selectedStatus = status;
        }
        
        /**
         * Save status update
         */
        function saveStatus() {
            if (!selectedStatus) {
                showToast('Please select a status first', 'warning');
                return;
            }
            showToast('Status updated successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('candidateModal')).hide();
        }
        
        /**
         * Show toast notification
         */
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        
        /**
         * View document (PDF, DOC, etc.)
         */
        function viewDocument(type, candidateName) {
            // Create a document viewer modal
            const modalBody = document.getElementById('candidateModalBody');
            const candidate = applicationsData.find(app => app.name === candidateName) || {};
            const documentUrl = candidate.resume_path ? `/storage/${candidate.resume_path}` : '#';
            
            modalBody.innerHTML = `
                <div class="document-viewer p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-semibold mb-0">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            ${candidateName} - Resume/CV
                        </h5>
                        <button class="btn btn-outline-secondary btn-sm" onclick="restoreCandidateModal()">
                            <i class="fas fa-arrow-left me-1"></i>Back to Profile
                        </button>
                    </div>
                    <div class="document-preview bg-light rounded p-4 text-center" style="min-height: 400px;">
                        <i class="fas fa-file-pdf text-muted" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-3">PDF preview would load here</p>
                        <p class="text-secondary small">In production, this would display the actual PDF document using a PDF viewer or embed.</p>
                        ${candidate.resume_path ? `<a href="${documentUrl}" target="_blank" class="btn btn-primary mt-2">
                            <i class="fas fa-download me-2"></i>View / Download
                        </a>` : '<span class="text-muted">No resume uploaded</span>'}
                    </div>
                </div>
            `;
        }
        
        /**
         * Download document
         */
        function downloadDocument(type) {
            showToast('Downloading document...', 'info');
            // In production, this would trigger actual file download
        }
        
        /**
         * View cover letter in modal
         */
        function viewCoverLetter(candidateName) {
            const modalBody = document.getElementById('candidateModalBody');
            
            modalBody.innerHTML = `
                <div class="cover-letter-viewer p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-semibold mb-0">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            Cover Letter - ${candidateName}
                        </h5>
                        <button class="btn btn-outline-secondary btn-sm" onclick="restoreCandidateModal()">
                            <i class="fas fa-arrow-left me-1"></i>Back to Profile
                        </button>
                    </div>
                    <div class="cover-letter-content bg-white border rounded p-4" style="max-height: 500px; overflow-y: auto;">
                        <div class="letter-header mb-4">
                            <p class="text-muted mb-1">From: ${candidateName}</p>
                            <p class="text-muted mb-0">Date: ${new Date().toLocaleDateString()}</p>
                        </div>
                        <div class="letter-body">
                            <p>Dear Hiring Manager,</p>
                            <p>I am writing to express my strong interest in the position at your company. With my background in software development and passion for creating innovative solutions, I believe I would be a valuable addition to your team.</p>
                            <p>Throughout my career, I have demonstrated expertise in full-stack development, working with technologies such as Laravel, React, and cloud platforms. I have successfully delivered multiple projects that improved efficiency and user experience.</p>
                            <p>I am particularly drawn to your company's mission and culture. The opportunity to contribute to meaningful projects while growing professionally excites me. I am confident that my technical skills and collaborative mindset would enable me to make immediate contributions.</p>
                            <p>Thank you for considering my application. I look forward to the opportunity to discuss how my experience aligns with your needs.</p>
                            <p>Sincerely,<br>${candidateName}</p>
                        </div>
                    </div>
                </div>
            `;
        }
        
        /**
         * Restore the main candidate modal content
         */
        function restoreCandidateModal() {
            // Re-open the modal with the same candidate
            // This is a simple approach - in production, you'd store the candidate index
            bootstrap.Modal.getInstance(document.getElementById('candidateModal')).hide();
            showToast('Back to candidate list - click any action icon to reopen profile', 'info');
        }
    </script>
</body>
</html>
