<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Leaves | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('employee.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">My Leaves</h1>
            </div>

            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E6F7F0 0%, #F0FDF4 100%);">
                        <div class="card-body p-3">
                            <small class="text-success d-block mb-1">Leave Balance</small>
                            <h3 class="fw-bold text-success mb-0">{{ $leaveRequests->where('status', 'approved')->sum('requested_days') }} Days</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E8F4FD 0%, #F0F9FF 100%);">
                        <div class="card-body p-3">
                            <small class="text-primary d-block mb-1">Leave Taken</small>
                            <h3 class="fw-bold text-primary mb-0">{{ $leaveRequests->where('status', 'approved')->count() }} Requests</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #F3E8FD 0%, #FAF5FF 100%);">
                        <div class="card-body p-3">
                            <small class="text-purple d-block mb-1" style="color: #7C3AED;">Pending</small>
                            <h3 class="fw-bold mb-0" style="color: #7C3AED;">{{ $leaveRequests->where('status', 'pending')->count() }} Requests</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Request Cards -->
            @forelse($leaveRequests as $leave)
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-calendar-check text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">{{ $leave->leaveType->name ?? 'Leave' }}</h5>
                                <small class="text-secondary">Applied on {{ $leave->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'pending' ? 'warning' : 'danger') }} bg-opacity-10 text-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'pending' ? 'warning' : 'danger') }}">
                            <i class="fas fa-{{ $leave->status === 'approved' ? 'check-circle' : ($leave->status === 'pending' ? 'clock' : 'times-circle') }} me-1"></i> {{ ucfirst($leave->status) }}
                        </span>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Start Date</small>
                            <span class="fw-medium">{{ \Carbon\Carbon::parse($leave->start_date)->format('F d, Y') }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">End Date</small>
                            <span class="fw-medium">{{ \Carbon\Carbon::parse($leave->end_date)->format('F d, Y') }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Total Days</small>
                            <span class="fw-medium">{{ $leave->requested_days }} days</span>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 p-3">
                        <small class="text-secondary d-block mb-1">Reason</small>
                        <p class="mb-0">{{ $leave->reason }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <div class="text-muted">
                        <i class="fas fa-calendar-xmark fa-3x mb-3 text-secondary opacity-50"></i>
                        <p>No leave requests found.</p>
                        <a href="{{ route('employee.apply-leave') }}" class="btn btn-primary">Apply for Leave</a>
                    </div>
                </div>
            </div>
            @endforelse

            <!-- Pagination -->
            @if($leaveRequests->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $leaveRequests->links() }}
            </div>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set notification context - marks leave notifications as read automatically when viewing leaves page
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'leave', id: null, active: true };
        }
    </script>
    @stack('scripts')
</body>
</html>
