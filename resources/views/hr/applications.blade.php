<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Application Workflow</title>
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
                    <h2 class="page-title">Application Workflow</h2>
                    <p class="page-subtitle">Track and manage recruitment pipeline</p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Submitted</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Under Review</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Shortlisted</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Interview Scheduled</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Offer Prepared</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Offer Accepted</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Verification Pending</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">0</div>
                    <div class="stat-label-stage">Approved</div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="search-bar">
                <i class="fas fa-search text-muted"></i>
                <input type="text" class="search-input" placeholder="Search applications...">
                
                <!-- All Stages Dropdown -->
                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        All Stages <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu filter-dropdown-menu">
                        <li><a class="dropdown-item filter-dropdown-item active" href="#"><span class="stage-dot" style="background: #6b7280;"></span>All Stages</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #9ca3af;"></span>Submitted</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #3b82f6;"></span>Under Review</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #22c55e;"></span>Shortlisted</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #8b5cf6;"></span>Interview Scheduled</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #14b8a6;"></span>Offer Prepared</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #f59e0b;"></span>Offer Accepted</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #ec4899;"></span>Verification Pending</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #10b981;"></span>Approved</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #ef4444;"></span>Rejected</a></li>
                    </ul>
                </div>
                
                <!-- More Filters Dropdown -->
                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-sliders-h me-2"></i>More Filters
                    </button>
                    <ul class="dropdown-menu filter-dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Priority</h6></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="priority-indicator" style="background: #dcfce7;"></span>Low</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="priority-indicator" style="background: #1f2937;"></span>Medium</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="priority-indicator" style="background: #ef4444;"></span>High</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header">Date Range</h6></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">Last 7 days</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">Last 30 days</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">This month</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">Custom range</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item filter-dropdown-item text-danger" href="#"><i class="fas fa-times-circle me-2"></i>Clear all filters</a></li>
                    </ul>
                </div>
            </div>

            <!-- Applications List -->
            <div id="listView" class="applications-list">
                <div class="list-header">Applications List</div>
                <div class="list-header text-muted">Showing 8 applications</div>
                
                @php
                    $listCandidates = [
                        ['name' => 'Sarah Johnson', 'position' => 'Senior Software Engineer', 'initials' => 'SJ', 'color' => '#8b5cf6', 'applied' => '2026-02-15', 'updated' => '2026-02-20', 'recruiter' => 'Jane Doe', 'status' => 'interview', 'status_label' => 'Interview Scheduled', 'priority' => 'high'],
                        ['name' => 'Michael Chen', 'position' => 'Product Manager', 'initials' => 'MC', 'color' => '#3b82f6', 'applied' => '2026-02-14', 'updated' => '2026-02-21', 'recruiter' => 'Jane Smith', 'status' => 'offer-prepared', 'status_label' => 'Offer Prepared', 'priority' => 'high'],
                        ['name' => 'Emma Wilson', 'position' => 'UX Designer', 'initials' => 'EW', 'color' => '#10b981', 'applied' => '2026-02-18', 'updated' => '2026-02-19', 'recruiter' => 'John Doe', 'status' => 'under-review', 'status_label' => 'Under Review', 'priority' => 'medium'],
                        ['name' => 'David Brown', 'position' => 'DevOps Engineer', 'initials' => 'DB', 'color' => '#f59e0b', 'applied' => '2026-02-17', 'updated' => '2026-02-20', 'recruiter' => 'John Lee', 'status' => 'shortlisted', 'status_label' => 'Shortlisted', 'priority' => 'high'],
                        ['name' => 'Lisa Anderson', 'position' => 'Data Scientist', 'initials' => 'LA', 'color' => '#ef4444', 'applied' => '2026-02-20', 'updated' => '2026-02-20', 'recruiter' => 'Unassigned', 'status' => 'submitted', 'status_label' => 'Submitted', 'priority' => 'low'],
                    ];
                @endphp

                @foreach($listCandidates as $candidate)
                <div class="list-item">
                    <div class="candidate-avatar" style="background: {{ $candidate['color'] }};">
                        {{ $candidate['initials'] }}
                    </div>
                    <div class="candidate-info-list flex-grow-1">
                        <h6>{{ $candidate['name'] }}</h6>
                        <p>{{ $candidate['position'] }}</p>
                        <div class="badges-wrapper d-md-none">
                            <span class="status-badge-stage status-{{ $candidate['status'] }}">{{ $candidate['status_label'] }}</span>
                            <span class="priority-badge priority-{{ $candidate['priority'] }}">{{ $candidate['priority'] }}</span>
                        </div>
                    </div>
                    <div class="list-meta d-none d-md-block">
                        Applied: {{ $candidate['applied'] }}
                        <small>Updated: {{ $candidate['updated'] }}</small>
                    </div>
                    <div class="d-none d-md-block">
                        {{ $candidate['recruiter'] }}
                    </div>
                    <div class="badges-wrapper d-none d-md-block">
                        <span class="status-badge-stage status-{{ $candidate['status'] }}">{{ $candidate['status_label'] }}</span>
                        <span class="priority-badge priority-{{ $candidate['priority'] }}">{{ $candidate['priority'] }}</span>
                    </div>
                    <button class="manage-btn d-md-none" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-candidate-name="{{ $candidate['name'] }}" data-candidate-position="{{ $candidate['position'] }}" data-candidate-status="{{ $candidate['status'] }}">Manage</button>
                    <div class="manage-btn-wrapper d-none d-md-block">
                        <button class="manage-btn" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-candidate-name="{{ $candidate['name'] }}" data-candidate-position="{{ $candidate['position'] }}" data-candidate-status="{{ $candidate['status'] }}">Manage</button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <!-- Update Application Status Modal -->
    <div class="modal fade status-modal" id="updateStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div>
                        <h5 class="modal-title">Update Application Status</h5>
                        <p class="modal-subtitle" id="modalCandidateInfo">Candidate Name - Position</p>
                    </div>
                    <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="updateStatusForm">
                        <div class="form-group">
                            <label class="form-label">Change Stage</label>
                            <div class="custom-select-wrapper">
                                <select class="custom-select" id="stageSelect">
                                    <option value="submitted">Submitted</option>
                                    <option value="under-review">Under Review</option>
                                    <option value="shortlisted">Shortlisted</option>
                                    <option value="interview">Interview Scheduled</option>
                                    <option value="offer-prepared">Offer Prepared</option>
                                    <option value="offer-accepted">Offer Accepted</option>
                                    <option value="verification">Verification Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                                <i class="fas fa-chevron-down select-arrow"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Add Comment</label>
                            <textarea class="custom-textarea" id="commentText" rows="3" placeholder="Add notes about this status change..."></textarea>
                            <small class="helper-text">This comment will be visible to the candidate and HR team</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-update" id="updateStatusBtn">Update Status</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle manage button clicks
        document.querySelectorAll('.manage-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const name = this.dataset.candidateName;
                const position = this.dataset.candidatePosition;
                const status = this.dataset.candidateStatus;
                
                // Update modal content with null checks
                const modalInfo = document.getElementById('modalCandidateInfo');
                const stageSelect = document.getElementById('stageSelect');
                const commentText = document.getElementById('commentText');
                
                if (modalInfo) modalInfo.textContent = name + ' - ' + position;
                if (stageSelect) stageSelect.value = status;
                if (commentText) commentText.value = '';
            });
        });
        
        // Handle update status button
        const updateStatusBtn = document.getElementById('updateStatusBtn');
        if (updateStatusBtn) {
            updateStatusBtn.addEventListener('click', function() {
                const stageSelect = document.getElementById('stageSelect');
                const commentText = document.getElementById('commentText');
                
                const stage = stageSelect ? stageSelect.value : '';
                const comment = commentText ? commentText.value : '';
                
                // Here you would typically send an AJAX request to update the status
                console.log('Updating status to:', stage, 'Comment:', comment);
                
                // Close the modal
                const updateStatusModal = document.getElementById('updateStatusModal');
                if (updateStatusModal && typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(updateStatusModal);
                    if (modal) modal.hide();
                }
                
                // Show success message (optional)
                alert('Status updated successfully!');
            });
        }
    </script>
</body>
</html>
