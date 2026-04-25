<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Job Postings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard" id="jobPostingsPage">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Job Postings</h2>
                    <p class="text-secondary mb-0">Manage open positions and recruitment</p>
                </div>
                <div>
                    <button class="btn-primary-job" data-bs-toggle="modal" data-bs-target="#createJobModal">
                        <i class="fas fa-plus"></i> Create Job
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card-job">
                        <div class="stat-number text-dark">{{ $stats['total'] ?? 0 }}</div>
                        <div class="stat-label-small">Total Jobs</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-job">
                        <div class="stat-number text-success">{{ $stats['open'] ?? 0 }}</div>
                        <div class="stat-label-small">Open</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-job">
                        <div class="stat-number text-danger">{{ $stats['closed'] ?? 0 }}</div>
                        <div class="stat-label-small">Closed</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-job">
                        <div class="stat-number text-warning">{{ $stats['on_hold'] ?? 0 }}</div>
                        <div class="stat-label-small">On Hold</div>
                    </div>
                </div>
            </div>

            <!-- Job Postings Table Container -->
            <div class="job-postings-container">
                <!-- Search and Filter Bar -->
                <div class="job-search-bar">
                    <div class="job-search-input-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" id="jobSearchInput" class="job-search-input" placeholder="Search by title, location..." value="{{ $filters['search'] ?? '' }}">
                    </div>
                    <select id="statusFilter" class="job-filter-select">
                        <option value="all" {{ ($filters['status'] ?? 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ ($filters['status'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select id="departmentFilter" class="job-filter-select">
                        <option value="all" {{ ($filters['department'] ?? 'all') === 'all' ? 'selected' : '' }}>All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ ($filters['department'] ?? '') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    <select id="employmentTypeFilter" class="job-filter-select">
                        <option value="all" {{ ($filters['employment_type'] ?? 'all') === 'all' ? 'selected' : '' }}>All Types</option>
                        @foreach($employmentTypes as $key => $label)
                            <option value="{{ $key }}" {{ ($filters['employment_type'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-primary-job" onclick="applyFilters()" style="padding: 10px 20px; border-radius: 8px; border: none; font-size: 14px;">
                        <i class="fas fa-search me-2"></i>Search
                    </button>
                </div>

                <!-- Job Postings Table -->
                <table class="job-postings-table">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Applications</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobPostings as $job)
                            <tr>
                                <td>
                                    <div class="job-title-cell">
                                        <span class="job-title-main">{{ $job->title }}</span>
                                        <div class="job-title-meta">
                                            <span><i class="fas fa-building"></i> {{ $job->department }}</span>
                                            <span><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</span>
                                            @if($job->salary_range)
                                                <span><i class="fas fa-dollar-sign"></i> {{ $job->salary_range }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="employment-badge employment-{{ $job->employment_type }}">
                                        {{ $employmentTypes[$job->employment_type] ?? ucfirst(str_replace('_', ' ', $job->employment_type)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge-job status-{{ $job->status }}">
                                        {{ $statuses[$job->status] ?? ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="applications-count">
                                        <span class="applications-total">{{ $job->applications_count }}</span>
                                        @if($job->pending_applications_count > 0)
                                            <span class="applications-pending">({{ $job->pending_applications_count }} pending)</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="job-actions">
                                        <button class="btn-job-action edit" data-bs-toggle="tooltip" title="Edit Job" onclick="jobPostingsManager.editJob({{ $job->id }})">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <button class="btn-job-action toggle" data-bs-toggle="modal" data-bs-target="#toggleStatusModal{{ $job->id }}">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                        <button class="btn-job-action" data-bs-toggle="tooltip" title="Duplicate Job" onclick="jobPostingsManager.duplicateJob({{ $job->id }})">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        <button class="btn-job-action delete" data-bs-toggle="modal" data-bs-target="#deleteJobModal{{ $job->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Toggle Status Confirmation Modal -->
                            <div class="modal fade" id="toggleStatusModal{{ $job->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                                    <div class="modal-content" style="border: none; border-radius: 16px;">
                                        <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                                            <h5 class="modal-title fw-bold">Change Job Status?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="padding: 20px 24px;">
                                            <p class="text-muted mb-0">Are you sure you want to change the status of <strong>{{ $job->title }}</strong>? Current status: <span class="status-badge-job status-{{ $job->status }}">{{ $statuses[$job->status] ?? ucfirst($job->status) }}</span></p>
                                        </div>
                                        <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 10px;">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cancel</button>
                                            <button type="button" class="btn" style="background: #3b82f6; color: white; border-radius: 8px; padding: 10px 20px;" onclick="jobPostingsManager.toggleJobStatus({{ $job->id }})" data-bs-dismiss="modal">Yes, Change Status</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Job Confirmation Modal -->
                            <div class="modal fade" id="deleteJobModal{{ $job->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                                    <div class="modal-content" style="border: none; border-radius: 16px;">
                                        <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                                            <h5 class="modal-title fw-bold text-danger">Delete Job?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="padding: 20px 24px;">
                                            <p class="text-muted mb-0">Are you sure you want to delete <strong>{{ $job->title }}</strong>? This action cannot be undone.</p>
                                        </div>
                                        <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 10px;">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cancel</button>
                                            <button type="button" class="btn" style="background: #ef4444; color: white; border-radius: 8px; padding: 10px 20px;" onclick="jobPostingsManager.performDeleteJob({{ $job->id }})" data-bs-dismiss="modal">Yes, Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="job-empty-state">
                                        <i class="fas fa-briefcase"></i>
                                        <h5>No job postings found</h5>
                                        <p>Create your first job posting to start recruiting.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                @if($jobPostings->hasPages())
                    <div class="job-pagination">
                        <div class="pagination-info">
                            Showing {{ $jobPostings->firstItem() }} - {{ $jobPostings->lastItem() }} of {{ $jobPostings->total() }} jobs
                        </div>
                        <div class="pagination-links">
                            {{ $jobPostings->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Create Job Modal -->
    <div class="modal fade modal-job" id="createJobModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle text-primary me-2"></i>Create New Job Posting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createJobForm">
                    <div class="modal-body">
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Job Title <span class="required">*</span></label>
                                <input type="text" name="title" class="form-input-job" placeholder="e.g., Senior Software Engineer" required maxlength="255">
                                <div class="form-error" data-field="title"></div>
                                <div class="char-counter"><span id="titleCount">0</span>/255</div>
                            </div>
                            <div class="form-group-job">
                                <label class="form-label-job">Department <span class="required">*</span></label>
                                <select name="department" class="form-select-job" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}">{{ $dept }}</option>
                                    @endforeach
                                </select>
                                <div class="form-error" data-field="department"></div>
                            </div>
                        </div>
                        <div class="form-group-job">
                            <label class="form-label-job">Description <span class="required">*</span> <span class="char-limit">(min 50 chars)</span></label>
                            <textarea name="description" class="form-textarea-job" placeholder="Enter job description..." required minlength="50" maxlength="5000" rows="4"></textarea>
                            <div class="form-error" data-field="description"></div>
                            <div class="char-counter"><span id="descCount">0</span>/5000 (min 50)</div>
                        </div>
                        <div class="form-group-job">
                            <label class="form-label-job">Requirements <span class="required">*</span> <span class="char-limit">(min 20 chars)</span></label>
                            <textarea name="requirements" class="form-textarea-job" placeholder="Enter job requirements..." required minlength="20" maxlength="3000" rows="3"></textarea>
                            <div class="form-error" data-field="requirements"></div>
                            <div class="char-counter"><span id="reqCount">0</span>/3000 (min 20)</div>
                        </div>
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Location <span class="required">*</span></label>
                                <input type="text" name="location" class="form-input-job" placeholder="e.g., New York, NY or Remote" required maxlength="100">
                                <div class="form-error" data-field="location"></div>
                                <div class="char-counter"><span id="locCount">0</span>/100</div>
                            </div>
                            <div class="form-group-job">
                                <label class="form-label-job">Salary (Rs) <span class="optional">(Optional)</span></label>
                                <input type="number" name="salary" class="form-input-job" placeholder="e.g., 50000" min="0" max="99999999">
                                <div class="form-error" data-field="salary"></div>
                                <div class="form-hint">Leave empty if negotiable</div>
                            </div>
                        </div>
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Employment Type <span class="required">*</span></label>
                                <select name="employment_type" class="form-select-job" required>
                                    <option value="">Select Type</option>
                                    @foreach($employmentTypes as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="form-error" data-field="employment_type"></div>
                            </div>
                        </div>
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Status <span class="required">*</span></label>
                                <select name="status" class="form-select-job" required>
                                    <option value="">Select Status</option>
                                    @foreach($statuses as $key => $label)
                                        <option value="{{ $key }}" {{ $key === 'open' ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="form-error" data-field="status"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-primary-job" data-original-text="Create Job Posting">
                            <i class="fas fa-save me-2"></i>Create Job Posting
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Job Modal -->
    <div class="modal fade modal-job" id="editJobModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit text-primary me-2"></i>Edit Job Posting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editJobForm">
                    <div class="modal-body">
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Job Title <span class="required">*</span></label>
                                <input type="text" name="title" class="form-input-job" required maxlength="255">
                                <div class="form-error" data-field="title"></div>
                                <div class="char-counter"><span id="editTitleCount">0</span>/255</div>
                            </div>
                            <div class="form-group-job">
                                <label class="form-label-job">Department <span class="required">*</span></label>
                                <select name="department" class="form-select-job" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}">{{ $dept }}</option>
                                    @endforeach
                                </select>
                                <div class="form-error" data-field="department"></div>
                            </div>
                        </div>
                        <div class="form-group-job">
                            <label class="form-label-job">Description <span class="required">*</span> <span class="char-limit">(min 50 chars)</span></label>
                            <textarea name="description" class="form-textarea-job" required minlength="50" maxlength="5000" rows="4"></textarea>
                            <div class="form-error" data-field="description"></div>
                            <div class="char-counter"><span id="editDescCount">0</span>/5000 (min 50)</div>
                        </div>
                        <div class="form-group-job">
                            <label class="form-label-job">Requirements <span class="required">*</span> <span class="char-limit">(min 20 chars)</span></label>
                            <textarea name="requirements" class="form-textarea-job" required minlength="20" maxlength="3000" rows="3"></textarea>
                            <div class="form-error" data-field="requirements"></div>
                            <div class="char-counter"><span id="editReqCount">0</span>/3000 (min 20)</div>
                        </div>
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Location <span class="required">*</span></label>
                                <input type="text" name="location" class="form-input-job" required maxlength="100">
                                <div class="form-error" data-field="location"></div>
                                <div class="char-counter"><span id="editLocCount">0</span>/100</div>
                            </div>
                            <div class="form-group-job">
                                <label class="form-label-job">Salary (Rs) <span class="optional">(Optional)</span></label>
                                <input type="number" name="salary" class="form-input-job" min="0" max="99999999">
                                <div class="form-error" data-field="salary"></div>
                                <div class="form-hint">Leave empty if negotiable</div>
                            </div>
                        </div>
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Employment Type <span class="required">*</span></label>
                                <select name="employment_type" class="form-select-job" required>
                                    <option value="">Select Type</option>
                                    @foreach($employmentTypes as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="form-error" data-field="employment_type"></div>
                            </div>
                        </div>
                        <div class="form-row-job">
                            <div class="form-group-job">
                                <label class="form-label-job">Status <span class="required">*</span></label>
                                <select name="status" class="form-select-job" required>
                                    <option value="">Select Status</option>
                                    @foreach($statuses as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="form-error" data-field="status"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-primary-job" data-original-text="Save Changes">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Applications Modal -->
    <div class="modal fade modal-job" id="applicationsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-users text-primary me-2"></i>Job Applications</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="applicationsModalBody">
                    <!-- Dynamic content loaded via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/shared/ui-utils.js') }}"></script>
    <script>
        // Search functionality - submit on Enter key
        document.getElementById('jobSearchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyFilters();
            }
        });

        // Apply filters function
        function applyFilters() {
            const search = document.getElementById('jobSearchInput').value;
            const status = document.getElementById('statusFilter').value;
            const department = document.getElementById('departmentFilter').value;
            const employmentType = document.getElementById('employmentTypeFilter').value;

            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (status && status !== 'all') params.append('status', status);
            if (department && department !== 'all') params.append('department', department);
            if (employmentType && employmentType !== 'all') params.append('employment_type', employmentType);

            window.location.href = '{{ route('hr.job-postings') }}?' + params.toString();
        }
    </script>
</body>
</html>
