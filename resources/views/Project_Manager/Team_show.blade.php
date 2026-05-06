<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | {{ $member->name }} - Profile</title>
    <style>
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        .stat-card { border-left: 4px solid; transition: transform 0.2s ease; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card.primary { border-left-color: #0d6efd; }
        .stat-card.success { border-left-color: #198754; }
        .stat-card.warning { border-left-color: #ffc107; }
        .stat-card.info { border-left-color: #0dcaf0; }
        .activity-timeline { position: relative; padding-left: 2rem; }
        .activity-timeline::before {
            content: '';
            position: absolute;
            left: 0.5rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }
        .activity-item {
            position: relative;
            padding-bottom: 1.5rem;
        }
        .activity-item::before {
            content: '';
            position: absolute;
            left: -1.6rem;
            top: 0.25rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #0d6efd;
            border: 2px solid white;
            box-shadow: 0 0 0 2px #0d6efd;
        }
        .task-priority { font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 4px; }
        .priority-high { background: #fee2e2; color: #991b1b; }
        .priority-medium { background: #fef3c7; color: #92400e; }
        .priority-low { background: #d1fae5; color: #065f46; }
        .attendance-calendar { display: grid; grid-template-columns: repeat(7, 1fr); gap: 0.5rem; }
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .day-present { background: #d1fae5; color: #065f46; }
        .day-late { background: #fef3c7; color: #92400e; }
        .day-absent { background: #fee2e2; color: #991b1b; }
        .day-leave { background: #dbeafe; color: #1e40af; }
        .day-weekend { background: #f3f4f6; color: #6b7280; }
        .project-card { transition: all 0.2s ease; }
        .project-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Back Button -->
            <div class="mb-3">
                <a href="{{ route('manager.team') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>Back to Team
                </a>
            </div>

            <!-- Profile Header -->
            <div class="profile-header">
                <div class="row align-items-center">
                    <div class="col-md-auto mb-3 mb-md-0">
                        @if($member->profile_photo)
                            <img src="{{ $member->profile_photo_url }}" alt="{{ $member->name }}" 
                                 class="rounded-circle border-4 border-white" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center"
                                 style="width: 120px; height: 120px;">
                                <span class="text-primary fw-bold" style="font-size: 3rem;">
                                    {{ collect(explode(' ', $member->name))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md">
                        <h2 class="fw-bold mb-1">{{ $member->name }}</h2>
                        <p class="mb-2 opacity-75">
                            <i class="fas fa-briefcase me-2"></i>{{ $member->employeeProfile?->position ?? 'N/A' }}
                            <span class="mx-2">|</span>
                            <i class="fas fa-building me-2"></i>{{ $member->employeeProfile?->department ?? 'N/A' }}
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-white text-primary">
                                <i class="fas fa-id-badge me-1"></i>{{ $member->employeeProfile?->employee_id ?? 'N/A' }}
                            </span>
                            @if($currentLeave)
                                <span class="badge bg-warning">
                                    <i class="fas fa-umbrella-beach me-1"></i>On Leave Until {{ $currentLeave->end_date->format('M d, Y') }}
                                </span>
                            @elseif($member->status === 'active')
                                <span class="badge bg-success">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>{{ ucfirst($member->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-auto mt-3 mt-md-0">
                        <div class="text-md-end">
                            <p class="mb-1 opacity-75 small">Member Since</p>
                            <p class="fw-semibold mb-0">{{ $member->employeeProfile?->hire_date?->format('M d, Y') ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card stat-card primary border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Active Projects</p>
                                    <h3 class="fw-bold mb-0">{{ $member->projects->where('status', 'active')->count() }}</h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-folder-open text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card stat-card success border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Department</p>
                                    <h3 class="fw-bold mb-0">{{ $member->employeeProfile?->department ?? 'N/A' }}</h3>
                                </div>
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-building text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card stat-card warning border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Position</p>
                                    <h3 class="fw-bold mb-0">{{ $member->employeeProfile?->position ?? 'N/A' }}</h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-briefcase text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card stat-card info border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted small mb-1">Status</p>
                                    <h3 class="fw-bold mb-0 text-capitalize">{{ $member->status }}</h3>
                                </div>
                                <div class="bg-info bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-user text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Projects Section -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="fw-bold mb-0"><i class="fas fa-folder me-2 text-primary"></i>Active Projects</h5>
                        </div>
                        <div class="card-body">
                            @forelse($member->projects->where('status', 'active') as $project)
                                <div class="project-card p-3 border rounded mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $project->name }}</h6>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                {{ $project->status }}
                                            </span>
                                        </div>
                                        <span class="text-muted small">{{ $project->start_date?->format('M d, Y') ?? 'No start date' }}</span>
                                    </div>
                                    <p class="text-muted small mb-0">{{ $project->description ?? 'No description available' }}</p>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-2"></i>
                                    <p class="mb-0">No active projects</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Activity Summary -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="fw-bold mb-0"><i class="fas fa-chart-line me-2 text-primary"></i>Activity Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-chart-line fa-2x mb-2"></i>
                                <p class="mb-0">Task tracking has been disabled</p>
                                <small class="text-muted">Focus is now on team management and attendance</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Contact Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="fw-bold mb-0"><i class="fas fa-address-card me-2 text-primary"></i>Contact Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="text-muted small">Email</label>
                                <p class="mb-0">
                                    <a href="mailto:{{ $member->email }}" class="text-decoration-none">
                                        <i class="far fa-envelope me-2"></i>{{ $member->email }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Phone</label>
                                <p class="mb-0">
                                    <i class="fas fa-phone me-2"></i>{{ $member->phone ?? 'N/A' }}
                                </p>
                            </div>
                            @if($member->employeeProfile?->address)
                                <div class="mb-3">
                                    <label class="text-muted small">Address</label>
                                    <p class="mb-0">
                                        <i class="fas fa-map-marker-alt me-2"></i>{{ $member->employeeProfile->address }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Attendance Stats -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="fw-bold mb-0"><i class="fas fa-clock me-2 text-primary"></i>Attendance (30 Days)</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $attendance = $stats['attendance_30_days'];
                                $rate = $attendance['attendance_rate'] ?? 0;
                            @endphp
                            <div class="text-center mb-4">
                                <div class="position-relative d-inline-block">
                                    <svg width="120" height="120" class="circular-chart">
                                        <circle cx="60" cy="60" r="54" fill="none" stroke="#e9ecef" stroke-width="8"/>
                                        <circle cx="60" cy="60" r="54" fill="none" stroke="{{ $rate >= 90 ? '#28a745' : ($rate >= 75 ? '#ffc107' : '#dc3545') }}" 
                                                stroke-width="8" stroke-dasharray="{{ $rate * 3.4 }}, 340" 
                                                transform="rotate(-90 60 60)"/>
                                    </svg>
                                    <div class="position-absolute top-50 start-50 translate-middle">
                                        <span class="fs-4 fw-bold">{{ $rate }}%</span>
                                    </div>
                                </div>
                                <p class="text-muted small mt-2 mb-0">Attendance Rate</p>
                            </div>
                            <div class="row text-center g-2">
                                <div class="col-4">
                                    <div class="p-2 bg-success bg-opacity-10 rounded">
                                        <p class="fw-bold mb-0 text-success">{{ $attendance['present_days'] ?? 0 }}</p>
                                        <small class="text-muted">Present</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 bg-warning bg-opacity-10 rounded">
                                        <p class="fw-bold mb-0 text-warning">{{ $attendance['late_days'] ?? 0 }}</p>
                                        <small class="text-muted">Late</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 bg-danger bg-opacity-10 rounded">
                                        <p class="fw-bold mb-0 text-danger">{{ ($attendance['total_days'] ?? 0) - ($attendance['present_days'] ?? 0) }}</p>
                                        <small class="text-muted">Absent</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Attendance -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt me-2 text-primary"></i>Recent Activity</h5>
                        </div>
                        <div class="card-body">
                            <div class="activity-timeline">
                                @foreach($recentAttendance->take(5) as $attendance)
                                    <div class="activity-item">
                                        <p class="fw-semibold mb-1">{{ $attendance->date->format('M d, Y') }}</p>
                                        <p class="text-muted small mb-0">
                                            @if($attendance->check_in)
                                                <i class="fas fa-sign-in-alt me-1 text-success"></i>
                                                In: {{ $attendance->check_in->format('h:i A') }}
                                                @if($attendance->check_in->format('H:i') > '09:15')
                                                    <span class="badge bg-warning ms-1">Late</span>
                                                @endif
                                            @else
                                                <i class="fas fa-times-circle me-1 text-danger"></i>Absent
                                            @endif
                                        </p>
                                        @if($attendance->check_out)
                                            <p class="text-muted small mb-0">
                                                <i class="fas fa-sign-out-alt me-1 text-info"></i>
                                                Out: {{ $attendance->check_out->format('h:i A') }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
