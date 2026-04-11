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
                <div class="d-flex gap-2 flex-shrink-0">
                    <button class="btn-export">
                        <i class="fas fa-download me-2"></i><span class="d-none d-sm-inline">Export</span>
                    </button>
                    <button class="btn-add">
                        <i class="fas fa-plus me-2"></i><span class="d-none d-sm-inline">Add</span><span class="d-sm-none">Add</span>
                    </button>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="mb-4">
                <div class="search-bar mb-3">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" class="search-input" placeholder="Search candidates by name or position...">
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            All Status <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <ul class="dropdown-menu status-dropdown-menu">
                            <li><div class="dropdown-item status-dropdown-item active"><span class="status-dot" style="background: #9ca3af;"></span>All Status</div></li>
                            <li><div class="dropdown-item status-dropdown-item"><span class="status-dot" style="background: #3b82f6;"></span>New</div></li>
                            <li><div class="dropdown-item status-dropdown-item"><span class="status-dot" style="background: #f59e0b;"></span>Under Review</div></li>
                            <li><div class="dropdown-item status-dropdown-item"><span class="status-dot" style="background: #22c55e;"></span>Shortlisted</div></li>
                            <li><div class="dropdown-item status-dropdown-item"><span class="status-dot" style="background: #8b5cf6;"></span>Interview</div></li>
                            <li><div class="dropdown-item status-dropdown-item"><span class="status-dot" style="background: #ef4444;"></span>Rejected</div></li>
                        </ul>
                    </div>
                    <button class="filter-btn">
                        <i class="fas fa-sliders-h me-2"></i>More Filters
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-dark">6</div>
                        <div class="stat-label-small">Total Candidates</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-success">2</div>
                        <div class="stat-label-small">Shortlisted</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-primary">1</div>
                        <div class="stat-label-small">In Interview</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-candidate">
                        <div class="stat-number text-warning">1</div>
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
                        <div class="col-experience">Experience</div>
                        <div class="col-location">Location</div>
                        <div class="col-date">Applied Date</div>
                        <div class="col-status">Status</div>
                        <div class="col-rating">Rating</div>
                        <div class="col-actions">Actions</div>
                    </div>
                </div>

                @php
                    $candidates = [
                        ['name' => 'Sarah Johnson', 'email' => 'sarah.j@email.com', 'initials' => 'SJ', 'color' => '#8b5cf6', 'position' => 'Senior Software Engineer', 'experience' => '5 years', 'location' => 'San Francisco, CA', 'date' => '2026-02-15', 'status' => 'shortlisted', 'rating' => 4.5],
                        ['name' => 'Michael Chen', 'email' => 'michael.c@email.com', 'initials' => 'MC', 'color' => '#3b82f6', 'position' => 'Product Manager', 'experience' => '7 years', 'location' => 'New York, NY', 'date' => '2026-02-14', 'status' => 'interview', 'rating' => 4.8],
                        ['name' => 'Emma Wilson', 'email' => 'emma.w@email.com', 'initials' => 'EW', 'color' => '#10b981', 'position' => 'UX Designer', 'experience' => '4 years', 'location' => 'Austin, TX', 'date' => '2026-02-18', 'status' => 'under-review', 'rating' => 4.3],
                        ['name' => 'David Brown', 'email' => 'david.b@email.com', 'initials' => 'DB', 'color' => '#f59e0b', 'position' => 'DevOps Engineer', 'experience' => '6 years', 'location' => 'Seattle, WA', 'date' => '2026-02-17', 'status' => 'shortlisted', 'rating' => 4.6],
                        ['name' => 'Lisa Anderson', 'email' => 'lisa.a@email.com', 'initials' => 'LA', 'color' => '#ef4444', 'position' => 'Data Scientist', 'experience' => '3 years', 'location' => 'Boston, MA', 'date' => '2026-02-20', 'status' => 'new', 'rating' => 4.2],
                        ['name' => 'James Martinez', 'email' => 'james.m@email.com', 'initials' => 'JM', 'color' => '#6366f1', 'position' => 'Marketing Manager', 'experience' => '5 years', 'location' => 'Chicago, IL', 'date' => '2026-02-12', 'status' => 'rejected', 'rating' => 3.8],
                    ];
                @endphp

                @foreach($candidates as $candidate)
                    <div class="candidate-row">
                        <div class="col-candidate d-flex align-items-center">
                            <div class="candidate-avatar" style="background: {{ $candidate['color'] }};">
                                {{ $candidate['initials'] }}
                            </div>
                            <div class="candidate-info">
                                <h6>{{ $candidate['name'] }}</h6>
                                <p>{{ $candidate['email'] }}</p>
                            </div>
                        </div>
                        <div class="col-position table-col d-flex align-items-center">
                            <span class="text-dark">{{ $candidate['position'] }}</span>
                        </div>
                        <div class="col-experience table-col d-flex align-items-center">
                            <span class="text-muted">{{ $candidate['experience'] }}</span>
                        </div>
                        <div class="col-location table-col d-flex align-items-center">
                            <span class="text-muted">{{ $candidate['location'] }}</span>
                        </div>
                        <div class="col-date table-col d-flex align-items-center">
                            <span class="text-muted">{{ $candidate['date'] }}</span>
                        </div>
                        <div class="col-status table-col d-flex align-items-center">
                            <span class="status-badge status-{{ $candidate['status'] }}">
                                {{ str_replace('-', ' ', $candidate['status']) }}
                            </span>
                        </div>
                        <div class="col-rating table-col d-flex align-items-center">
                            <span class="rating-stars">
                                <i class="fas fa-star"></i> {{ $candidate['rating'] }}
                            </span>
                        </div>
                        <div class="col-actions">
                            <button class="action-btn"><i class="fas fa-eye"></i></button>
                            <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                        </div>
                    </div>
                @endforeach
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
