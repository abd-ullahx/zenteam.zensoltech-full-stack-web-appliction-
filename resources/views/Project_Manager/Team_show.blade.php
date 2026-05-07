<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | {{ $member->name }} - Intelligence Profile</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <!-- Back Action -->
            <div class="mb-4">
                <a href="{{ route('manager.team') }}" class="btn btn-outline-secondary pro-radius btn-sm px-3">
                    <i class="fas fa-arrow-left me-2"></i>Back to Team
                </a>
            </div>

            <!-- Profile Identity Header -->
            <div class="pro-table-container p-4 mb-4 bg-white">
                <div class="row align-items-center">
                    <div class="col-md-auto mb-3 mb-md-0">
                        @if($member->profile_photo)
                            <img src="{{ $member->profile_photo_url }}" alt="{{ $member->name }}" 
                                 class="rounded-circle border-pro" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center border-pro"
                                 style="width: 120px; height: 120px;">
                                <span class="fw-bold" style="font-size: 2.5rem;">
                                    {{ collect(explode(' ', $member->name))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md px-md-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <h1 class="pro-heading fs-2 mb-0">{{ $member->name }}</h1>
                            <span class="status-chip {{ $member->status === 'active' ? 'chip-active' : 'chip-planning' }}">
                                <span class="status-dot {{ $member->status === 'active' ? 'dot-active' : 'dot-inactive' }}"></span>
                                {{ ucfirst($member->status) }}
                            </span>
                        </div>
                        <p class="pro-text-muted mb-3 fs-6">
                            <i class="fas fa-id-card me-2"></i>{{ $member->employeeProfile?->position ?? 'Professional Resource' }}
                            <span class="mx-3 opacity-25">|</span>
                            <i class="fas fa-layer-group me-2"></i>{{ $member->employeeProfile?->department ?? 'Corporate' }}
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="stat-badge">
                                <i class="fas fa-fingerprint me-2 text-primary"></i>
                                <span class="fw-bold">UID: {{ $member->employeeProfile?->employee_id ?? 'N/A' }}</span>
                            </div>
                            <div class="stat-badge">
                                <i class="fas fa-calendar-check me-2 text-success"></i>
                                <span class="fw-bold">Joined: {{ $member->employeeProfile?->hire_date?->format('M Y') ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-auto mt-3 mt-md-0 text-md-end border-md-start ps-md-4">
                        <div class="pro-text-muted smaller mb-1">Operational Health</div>
                        <div class="pro-heading fs-3 text-success">98.2%</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Data Columns -->
                <div class="col-lg-8">
                    <!-- Project Allocations -->
                    <div class="pro-table-container mb-4">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="pro-heading mb-0">Active Initiatives</h6>
                            <span class="badge bg-light text-dark pro-radius px-3">{{ $member->projects->where('status', 'active')->count() }} Active</span>
                        </div>
                        <div class="p-3">
                            <div class="row g-3">
                                @forelse($member->projects->where('status', 'active') as $project)
                                    <div class="col-md-6">
                                        <div class="p-3 border pro-radius hover-bg-light transition-pro h-100">
                                            <div class="d-flex justify-content-between mb-2">
                                                <div class="fw-bold text-dark">{{ $project->name }}</div>
                                                <i class="fas fa-external-link-alt pro-text-muted smaller"></i>
                                            </div>
                                            <p class="pro-text-muted smaller mb-0">{{ Str::limit($project->description ?? 'Strategic project deployment.', 80) }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center py-4 pro-text-muted">
                                        <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                        No active project allocations
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Intelligence -->
                    <div class="pro-table-container mb-4">
                        <div class="p-3 border-bottom">
                            <h6 class="pro-heading mb-0">Attendance Intelligence (30D)</h6>
                        </div>
                        <div class="p-4">
                            <div class="row align-items-center">
                                <div class="col-md-4 text-center border-md-end">
                                    @php
                                        $attendance = $stats['attendance_30_days'];
                                        $rate = $attendance['attendance_rate'] ?? 0;
                                    @endphp
                                    <div class="d-inline-block position-relative mb-2">
                                        <div class="pro-heading fs-1 text-primary">{{ $rate }}%</div>
                                        <div class="pro-text-muted smaller">Resource Reliability</div>
                                    </div>
                                </div>
                                <div class="col-md-8 px-md-4">
                                    <div class="row g-3">
                                        <div class="col-4">
                                            <div class="pro-text-muted smaller">Present</div>
                                            <div class="pro-heading fs-5 text-success">{{ $attendance['present_days'] ?? 0 }}</div>
                                        </div>
                                        <div class="col-4">
                                            <div class="pro-text-muted smaller">Late</div>
                                            <div class="pro-heading fs-5 text-warning">{{ $attendance['late_days'] ?? 0 }}</div>
                                        </div>
                                        <div class="col-4">
                                            <div class="pro-text-muted smaller">Absent</div>
                                            <div class="pro-heading fs-5 text-danger">{{ ($attendance['total_days'] ?? 0) - ($attendance['present_days'] ?? 0) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact & Metadata -->
                <div class="col-lg-4">
                    <div class="pro-table-container mb-4">
                        <div class="p-3 border-bottom">
                            <h6 class="pro-heading mb-0">Contact & Security</h6>
                        </div>
                        <div class="p-3">
                            <div class="mb-4">
                                <label class="pro-form-label">Corporate Email</label>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="far fa-envelope pro-text-muted"></i>
                                    <a href="mailto:{{ $member->email }}" class="text-dark fw-semibold text-decoration-none">{{ $member->email }}</a>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="pro-form-label">Communication</label>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-phone pro-text-muted"></i>
                                    <span class="text-dark fw-semibold">{{ $member->phone ?? 'Unspecified' }}</span>
                                </div>
                            </div>
                            @if($member->employeeProfile?->address)
                                <div>
                                    <label class="pro-form-label">Operations Base</label>
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="fas fa-map-marker-alt pro-text-muted mt-1"></i>
                                        <span class="text-dark fw-semibold smaller">{{ $member->employeeProfile->address }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="pro-table-container">
                        <div class="p-3 border-bottom">
                            <h6 class="pro-heading mb-0">Recent Activity Log</h6>
                        </div>
                        <div class="p-3">
                            @foreach($recentAttendance->take(5) as $record)
                                <div class="d-flex gap-3 mb-3 pb-3 border-bottom last-border-0">
                                    <div class="bg-light pro-radius p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-clock pro-text-muted smaller"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark smaller">{{ $record->date->format('M d, Y') }}</div>
                                        <div class="pro-text-muted smaller">
                                            @if($record->check_in)
                                                <span class="text-success">IN: {{ $record->check_in->format('h:i A') }}</span>
                                                @if($record->check_out)
                                                    <span class="mx-1">/</span>
                                                    <span class="text-info">OUT: {{ $record->check_out->format('h:i A') }}</span>
                                                @endif
                                            @else
                                                <span class="text-danger">Log Deficit (Absent)</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
