@extends('layouts.employee')

@section('title', 'My Leaves')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">My Leaves</h1>
            <p class="text-secondary small mb-0">Track and manage your leave applications and history.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.apply-leave') }}" class="btn btn-primary rounded-pill px-4 shadow-sm hover-lift">
                <i class="fas fa-plus me-2"></i> Apply New Leave
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <!-- Total Days Taken -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-green-light shadow-sm">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Days Taken</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $leaveRequests->where('status', 'approved')->sum('requested_days') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Requests -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light shadow-sm">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Total Requests</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $leaveRequests->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-light shadow-sm">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Pending</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $leaveRequests->where('status', 'pending')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Request List -->
    <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <h5 class="fw-bold text-dark mb-3 px-1">Recent Requests</h5>
        
        @forelse($leaveRequests as $leave)
        <div class="card border-0 shadow-sm rounded-4 mb-3 hover-lift transition-all overflow-hidden">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 rounded-4 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 54px; height: 54px;">
                            <i class="fas fa-calendar-alt text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $leave->leaveType->name ?? 'Leave' }}</h5>
                            <p class="text-secondary small mb-0"><i class="far fa-clock me-1"></i> Applied on {{ $leave->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <div class="ms-md-auto text-end">
                        <span class="badge rounded-pill px-3 py-2 bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'pending' ? 'warning' : 'danger') }} bg-opacity-10 text-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'pending' ? 'warning' : 'danger') }} border border-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'pending' ? 'warning' : 'danger') }} border-opacity-25">
                            <i class="fas fa-{{ $leave->status === 'approved' ? 'check-circle' : ($leave->status === 'pending' ? 'clock' : 'times-circle') }} me-1"></i> {{ ucfirst($leave->status) }}
                        </span>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="d-flex flex-column">
                            <span class="text-secondary small text-uppercase tracking-tighter fw-bold mb-1">Start Date</span>
                            <span class="text-dark fw-bold">{{ \Carbon\Carbon::parse($leave->start_date)->format('F d, Y') }}</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex flex-column">
                            <span class="text-secondary small text-uppercase tracking-tighter fw-bold mb-1">End Date</span>
                            <span class="text-dark fw-bold">{{ \Carbon\Carbon::parse($leave->end_date)->format('F d, Y') }}</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex flex-column">
                            <span class="text-secondary small text-uppercase tracking-tighter fw-bold mb-1">Total Days</span>
                            <span class="text-dark fw-bold">{{ $leave->requested_days }} Days</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex flex-column">
                            <span class="text-secondary small text-uppercase tracking-tighter fw-bold mb-1">Reference ID</span>
                            <span class="text-dark fw-bold">#LV-{{ str_pad($leave->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-light bg-opacity-50 rounded-4 p-3 border">
                    <div class="d-flex align-items-start gap-2">
                        <i class="fas fa-quote-left text-secondary opacity-25 mt-1"></i>
                        <div>
                            <span class="text-secondary small fw-bold text-uppercase d-block mb-1">Reason for Leave</span>
                            <p class="text-dark mb-0">{{ $leave->reason }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5 text-center">
                <div class="py-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px;">
                        <i class="fas fa-calendar-xmark fa-3x text-secondary opacity-25"></i>
                    </div>
                    <h5 class="fw-bold text-dark">No leave requests found</h5>
                    <p class="text-secondary">You haven't submitted any leave requests yet.</p>
                    <a href="{{ route('employee.apply-leave') }}" class="btn btn-primary rounded-pill px-4 mt-2">
                        Apply Now
                    </a>
                </div>
            </div>
        </div>
        @endforelse

        <!-- Pagination -->
        @if($leaveRequests->hasPages())
        <div class="d-flex justify-content-center mt-4 pb-4">
            {{ $leaveRequests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Set notification context - marks leave notifications as read automatically when viewing leaves page
    if (typeof window.notificationContext !== 'undefined') {
        window.notificationContext = { type: 'leave', id: null, active: true };
    }
</script>
@endpush

<style>
    .tracking-tighter { letter-spacing: -0.02em; }
    .tracking-wider { letter-spacing: 0.05em; }
    .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
</style>
