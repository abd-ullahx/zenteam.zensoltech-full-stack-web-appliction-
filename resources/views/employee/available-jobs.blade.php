<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Available Jobs | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <style>
        /* Page Header */
        .page-header {
            padding: 2rem 0;
            margin-bottom: 1.5rem;
        }
        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.375rem;
        }
        .page-header p {
            color: #6b7280;
            font-size: 1rem;
            margin: 0;
        }
        
        /* Stats Cards - Like HR Page */
        .stats-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-box {
            background: white;
            border-radius: 16px;
            padding: 1.5rem 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
            min-width: 140px;
            flex: 1;
            max-width: 200px;
        }
        .stat-box .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #111827;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        .stat-box .stat-number.open {
            color: #059669;
        }
        .stat-box .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }
        
        /* Job Cards */
        .job-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .job-card:hover {
            border-color: #d1d5db;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .job-card-header {
            padding: 1.25rem;
            display: flex;
            gap: 0.875rem;
            border-bottom: 1px solid #f3f4f6;
        }
        .job-icon {
            width: 48px;
            height: 48px;
            background: #f3f4f6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .job-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.25rem;
            line-height: 1.4;
        }
        .job-department {
            font-size: 0.875rem;
            color: #6b7280;
        }
        .job-body {
            padding: 1rem 1.25rem;
            flex: 1;
        }
        .job-description {
            color: #4b5563;
            font-size: 0.9375rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }
        .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.75rem;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.8125rem;
            color: #4b5563;
        }
        .meta-badge i {
            font-size: 0.75rem;
            color: #9ca3af;
        }
        .meta-badge.salary {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857;
            font-weight: 600;
        }
        .job-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .posted-date {
            font-size: 0.8125rem;
            color: #9ca3af;
        }
        .apply-btn {
            padding: 0.5rem 1.25rem;
            font-size: 0.9375rem;
            font-weight: 500;
            border-radius: 8px;
            white-space: nowrap;
        }
        .applied-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: #d1fae5;
            color: #065f46;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            white-space: nowrap;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border: 2px dashed #e5e7eb;
            border-radius: 16px;
        }
        .empty-state-icon {
            width: 72px;
            height: 72px;
            background: #f3f4f6;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.75rem;
            color: #9ca3af;
        }
        .empty-state h4 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        .empty-state p {
            color: #6b7280;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Available Jobs</h1>
                <p>Browse and apply for open positions</p>
            </div>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-number">{{ $jobs->count() }}</div>
                    <div class="stat-label">Open Jobs</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number open">{{ count($appliedJobs) }}</div>
                    <div class="stat-label">Applied</div>
                </div>
            </div>
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Job Grid -->
            <div class="row g-4">
                @forelse($jobs as $job)
                    <div class="col-md-6 col-lg-4">
                        <div class="job-card">
                            <div class="job-card-header">
                                <div class="job-icon">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div>
                                    <h3 class="job-title">{{ $job->title }}</h3>
                                    <span class="job-department">{{ $job->department ?? 'General' }}</span>
                                </div>
                            </div>
                            
                            <div class="job-body">
                                <p class="job-description">{{ Str::limit($job->description, 100) }}</p>
                                
                                <div class="job-meta">
                                    <span class="meta-badge">
                                        <i class="fas fa-map-marker-alt"></i>{{ $job->location }}
                                    </span>
                                    <span class="meta-badge">
                                        <i class="fas fa-clock"></i>{{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}
                                    </span>
                                    @if($job->salary)
                                        <span class="meta-badge salary">
                                            PKR {{ number_format($job->salary) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="job-footer">
                                <span class="posted-date">{{ $job->created_at->diffForHumans() }}</span>
                                @if(in_array($job->id, $appliedJobs))
                                    <span class="applied-badge">
                                        <i class="fas fa-check"></i>Applied
                                    </span>
                                @else
                                    <a href="{{ route('employee.apply-jobs', $job->id) }}" class="btn btn-primary apply-btn">
                                        View Details
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <h4>No Jobs Available</h4>
                            <p>There are currently no open positions. Please check back later.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set notification context
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'job_application', id: null, active: true };
        }
    </script>
    @stack('scripts')
</body>
</html>
