@extends('layouts.hr')

@section('title', 'Manual Attendance Requests — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Manual Attendance Requests</h2>
            <p class="page-subtitle">Review and approve manual attendance corrections</p>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-3">
            <form action="{{ route('hr.manual-requests') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by employee name or ID..." value="{{ request('search') }}">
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
        <div class="col-6 col-lg-4">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-list-check"></i></div>
                <div class="stat-value-hr">{{ $stats['total'] }}</div>
                <div class="stat-label-hr">Total Requests</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-orange"><i class="fas fa-clock-rotate-left"></i></div>
                <div class="stat-value-hr">{{ $stats['pending'] }}</div>
                <div class="stat-label-hr">Pending Review</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-green"><i class="fas fa-check-double"></i></div>
                <div class="stat-value-hr">{{ $stats['approved'] }}</div>
                <div class="stat-label-hr">Approved</div>
            </div>
        </div>
    </div>

    <!-- Requests List -->
    <div class="manual-requests-container">
        @forelse($manualRequests as $index => $request)
            @php
                $statusColor = match($request->status) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'warning'
                };
                $user = $request->user;
                $name = $user->name ?? 'Unknown';
                $initials = collect(explode(' ', $name))->map(fn($n) => $n[0] ?? '')->take(2)->join('');
                $colors = ['#4f46e5', '#0891b2', '#059669', '#d97706', '#dc2626', '#7c3aed', '#db2777'];
                $colorIndex = crc32($name) % count($colors);
                $avatarColor = $colors[abs($colorIndex)];
            @endphp
            <div class="card border-0 shadow-sm mb-3 animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.05 }}s">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px; background: {{ $avatarColor }}; font-weight: 600;">
                                    {{ strtoupper($initials) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $name }}</h6>
                                    <div class="text-muted small">{{ $user->employeeProfile->employee_id ?? 'N/A' }}</div>
                                    <span class="badge bg-light text-primary border border-primary-subtle mt-1">Manual Correction</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="text-center text-md-start">
                                <div class="text-muted small mb-1">Requested Correction</div>
                                <div class="fw-semibold">{{ \Carbon\Carbon::parse($request->request_date)->format('d M Y') }}</div>
                                <div class="small text-primary fw-bold">
                                    <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($request->requested_check_in)->format('h:i A') }} - {{ $request->requested_check_out ? \Carbon\Carbon::parse($request->requested_check_out)->format('h:i A') : '--' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="text-muted small mb-1">Reason</div>
                            <div class="text-truncate small" title="{{ $request->reason }}" style="max-width: 250px;">
                                {{ $request->reason }}
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 text-end">
                            @if($request->status === 'pending')
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-success px-3" data-bs-toggle="modal" data-bs-target="#approveModal{{ $request->id }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger px-3" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $request->id }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @else
                                <span class="badge bg-{{ $statusColor }} px-3 py-2">
                                    {{ ucfirst($request->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clock text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No requests found</h5>
                    <p class="text-secondary">All manual corrections have been processed.</p>
                </div>
            </div>
        @endforelse

        @if($manualRequests->hasPages())
            <div class="mt-4">
                {{ $manualRequests->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('modals')
    @foreach($manualRequests as $request)
        @if($request->status === 'pending')
            <!-- Approve Modal -->
            <div class="modal fade" id="approveModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-check-circle fa-3x text-success"></i>
                            </div>
                            <h5 class="fw-bold">Approve Correction?</h5>
                            <p class="text-muted small">Confirm approval for <strong>{{ $request->user->name }}</strong> for {{ \Carbon\Carbon::parse($request->request_date)->format('d M Y') }}.</p>
                            <div class="d-flex gap-2 justify-content-center mt-4">
                                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ route('hr.attendance-corrections.approve', $request->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success px-4">Confirm</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reject Modal -->
            <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-times-circle fa-3x text-danger"></i>
                            </div>
                            <h5 class="fw-bold">Reject Request?</h5>
                            <p class="text-muted small">Are you sure you want to reject this correction request from <strong>{{ $request->user->name }}</strong>?</p>
                            <div class="d-flex gap-2 justify-content-center mt-4">
                                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ route('hr.attendance-corrections.reject', $request->id) }}" method="POST">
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
