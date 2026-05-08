@extends('layouts.hr')

@section('title', 'Leave Management — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Leave Management</h2>
            <p class="page-subtitle">Review and manage employee leave applications</p>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-3">
            <form action="{{ route('hr.leaves') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by employee name, ID or department..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Requests</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-12 col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
        <div class="col-6 col-lg-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-value-hr">{{ $stats['total'] }}</div>
                <div class="stat-label-hr">Total Requests</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-orange"><i class="fas fa-clock"></i></div>
                <div class="stat-value-hr">{{ $stats['pending'] }}</div>
                <div class="stat-label-hr">Pending</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value-hr">{{ $stats['approved'] }}</div>
                <div class="stat-label-hr">Approved</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-red"><i class="fas fa-times-circle"></i></div>
                <div class="stat-value-hr">{{ $stats['rejected'] }}</div>
                <div class="stat-label-hr">Rejected</div>
            </div>
        </div>
    </div>

    <!-- Leave Requests List -->
    <div class="leave-requests-container">
        @forelse($leaveRequests as $index => $leave)
            @php
                $statusColor = match($leave->status) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'warning'
                };
                $name = $leave->user->name ?? 'Unknown';
                $nameParts = explode(' ', $name);
                $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                $avatarColors = ['#4f46e5', '#0891b2', '#059669', '#d97706', '#dc2626', '#7c3aed', '#db2777'];
                $color = $avatarColors[abs(crc32($name)) % count($avatarColors)];
                $empId = $leave->user->employeeProfile->employee_id ?? 'N/A';
                $department = $leave->user->employeeProfile->department ?? 'N/A';
                $leaveTypeName = $leave->leaveType->name ?? 'Leave';
                $fromDate = $leave->start_date ? $leave->start_date->format('d M Y') : 'N/A';
                $toDate = $leave->end_date ? $leave->end_date->format('d M Y') : 'N/A';
                $duration = ($leave->days_requested ?? 1) . ' day' . (($leave->days_requested ?? 1) > 1 ? 's' : '');
                $appliedOn = $leave->created_at ? $leave->created_at->format('d M Y') : 'N/A';
            @endphp
            <div class="card border-0 shadow-sm mb-3 animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.05 }}s">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px; background: {{ $color }}; font-weight: 600; flex-shrink: 0;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $name }}</h6>
                                    <div class="text-muted small">{{ $empId }} • {{ $department }}</div>
                                    <span class="badge bg-light text-primary border border-primary-subtle mt-1">{{ $leaveTypeName }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="row text-center text-md-start">
                                <div class="col-6 border-end">
                                    <div class="text-muted small mb-1">From</div>
                                    <div class="fw-semibold">{{ $fromDate }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small mb-1">To</div>
                                    <div class="fw-semibold">{{ $toDate }}</div>
                                </div>
                            </div>
                            <div class="text-center text-md-start mt-1">
                                <small class="text-secondary fw-semibold"><i class="fas fa-hourglass-half me-1"></i> {{ $duration }}</small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="text-muted small mb-1">Reason</div>
                            <div class="text-truncate" title="{{ $leave->reason }}" style="max-width: 250px;">
                                {{ $leave->reason ?? 'No reason provided' }}
                            </div>
                            <div class="small text-muted mt-1">Applied: {{ $appliedOn }}</div>
                        </div>
                        <div class="col-lg-2 col-md-6 text-end">
                            @if($leave->status === 'pending')
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-success px-3" data-bs-toggle="modal" data-bs-target="#approveModal{{ $leave->id }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger px-3" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @else
                                <span class="badge bg-{{ $statusColor }} px-3 py-2">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
                <div class="card-body text-center py-5">
                    <i class="fas fa-calendar-times text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No leave requests found</h5>
                    <p class="text-secondary">All applications have been processed.</p>
                </div>
            </div>
        @endforelse

        @if($leaveRequests->hasPages())
            <div class="mt-4">
                {{ $leaveRequests->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('modals')
    @foreach($leaveRequests as $leave)
        @if($leave->status === 'pending')
            @php
                $lName = $leave->user->name ?? 'Unknown';
                $lDuration = ($leave->days_requested ?? 1) . ' day' . (($leave->days_requested ?? 1) > 1 ? 's' : '');
            @endphp
            <!-- Approve Modal -->
            <div class="modal fade" id="approveModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-check-circle fa-3x text-success"></i>
                            </div>
                            <h5 class="fw-bold">Approve Leave?</h5>
                            <p class="text-muted small">Confirm approval for <strong>{{ $lName }}</strong> for {{ $lDuration }}.</p>
                            <div class="d-flex gap-2 justify-content-center mt-4">
                                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ route('hr.leaves.approve', $leave->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success px-4">Confirm</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reject Modal -->
            <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-times-circle fa-3x text-danger"></i>
                            </div>
                            <h5 class="fw-bold">Reject Leave?</h5>
                            <p class="text-muted small">Are you sure you want to reject this request from <strong>{{ $lName }}</strong>?</p>
                            <div class="d-flex gap-2 justify-content-center mt-4">
                                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ route('hr.leaves.reject', $leave->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger px-4">Reject</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection
