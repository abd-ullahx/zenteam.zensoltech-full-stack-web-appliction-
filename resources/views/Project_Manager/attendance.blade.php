<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Team Attendance</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="fs-2 fw-bold text-dark mb-1">Team Attendance</h1>
                <p class="text-muted mb-0">Monitor and manage your team's attendance records</p>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <!-- Total Hours -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Total Hours</div>
                                <div class="stat-value">{{ $statistics['total_hours'] }}</div>
                                <small class="text-muted">Selected period</small>
                            </div>
                            <div class="text-primary">
                                <i class="far fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Present Days -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Present Days</div>
                                <div class="stat-value">{{ $statistics['present_days'] }}</div>
                                <small class="text-muted">On time</small>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Late Days -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Late Days</div>
                                <div class="stat-value text-warning">{{ $statistics['late_days'] }}</div>
                                <small class="text-muted">After 9:15 AM</small>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Rate -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Attendance Rate</div>
                                <div class="stat-value text-success">{{ $statistics['attendance_rate'] }}%</div>
                                <small class="text-muted">Selected period</small>
                            </div>
                            <div class="text-success">
                                <i class="far fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <!-- Attendance Records Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Attendance Records</h5>
                    <span class="badge bg-secondary">{{ $attendances->total() }} records</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light text-muted text-uppercase small">
                                <tr>
                                    <th class="py-3 px-4">Employee</th>
                                    <th class="py-3 px-4">Date</th>
                                    <th class="py-3 px-4">Check In</th>
                                    <th class="py-3 px-4">Check Out</th>
                                    <th class="py-3 px-4">Hours</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $attendance)
                                    @php
                                        $hours = $attendance->check_in && $attendance->check_out 
                                            ? $attendance->check_in->diffInHours($attendance->check_out) 
                                            : 0;
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center">
                                                @if($attendance->user->profile_photo)
                                                    <img src="{{ $attendance->user->profile_photo_url }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                                        {{ collect(explode(' ', $attendance->user->name))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $attendance->user->name }}</div>
                                                    <small class="text-muted">{{ $attendance->user->employeeProfile?->department ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">{{ $attendance->date->format('M d, Y') }}</td>
                                        <td class="py-3 px-4">{{ $attendance->check_in?->format('h:i A') ?? '-' }}</td>
                                        <td class="py-3 px-4">{{ $attendance->check_out?->format('h:i A') ?? '-' }}</td>
                                        <td class="py-3 px-4 fw-medium">{{ $hours > 0 ? $hours . ' hrs' : '-' }}</td>
                                        <td class="py-3 px-4">
                                            @switch($attendance->status)
                                                @case('present')
                                                    <span class="badge bg-success-subtle text-success rounded-pill">
                                                        <i class="fas fa-circle small me-1"></i>Present
                                                    </span>
                                                    @break
                                                @case('late')
                                                    <span class="badge bg-warning-subtle text-warning rounded-pill">
                                                        <i class="fas fa-circle small me-1"></i>Late
                                                    </span>
                                                    @break
                                                @case('absent')
                                                    <span class="badge bg-danger-subtle text-danger rounded-pill">
                                                        <i class="fas fa-circle small me-1"></i>Absent
                                                    </span>
                                                    @break
                                                @case('half_day')
                                                    <span class="badge bg-info-subtle text-info rounded-pill">
                                                        <i class="fas fa-circle small me-1"></i>Half Day
                                                    </span>
                                                    @break
                                                @case('leave')
                                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">
                                                        <i class="fas fa-circle small me-1"></i>Leave
                                                    </span>
                                                    @break
                                                @default
                                                    <span class="badge bg-light text-dark rounded-pill">Unknown</span>
                                            @endswitch
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="btn-group btn-group-sm">
                                                @if(!$attendance->check_out && $attendance->date->isToday())
                                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="checkOut({{ $attendance->id }})">
                                                        <i class="fas fa-sign-out-alt"></i>
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="viewDetails({{ $attendance->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-8">
                                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No attendance records found</h5>
                                            <p class="text-muted">Try adjusting your filters or mark attendance for your team members.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($attendances->hasPages())
                    <div class="card-footer bg-white border-top">
                        {{ $attendances->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function checkOut(attendanceId) {
            if (confirm('Are you sure you want to check out this employee?')) {
                fetch(`/project_manager/attendance/check-out`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        attendance_id: attendanceId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error occurred');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error occurred');
                });
            }
        }
        
        function viewDetails(attendanceId) {
            // Implementation for viewing attendance details
            console.log('View details for attendance:', attendanceId);
        }
    </script>
</body>
</html>