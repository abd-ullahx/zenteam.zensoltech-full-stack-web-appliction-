<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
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
    <script src="{{ asset('js/hr.js') }}"></script>
    <script>
        // Search functionality - submit on Enter key only
        document.querySelector('.search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.closest('form').submit();
            }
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
        /**
         * Initialize CandidateManager with PHP data
         * CandidateManager class is defined in hr.js
         */
        const applicationsData = @json($applicationsData);

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            if (window.candidateManager) {
                window.candidateManager.setData(applicationsData);
            }
        });

        /**
         * Wrapper function for opening candidate modal
         * Delegates to CandidateManager in hr.js
         */
        function openCandidateModal(index) {
            if (window.candidateManager) {
                window.candidateManager.openCandidateModal(index);
            } else {
                console.error('CandidateManager not loaded');
                showToast('Error: Candidate manager not initialized. Please refresh the page.', 'error');
            }
        }
    </script>
</body>
</html>
