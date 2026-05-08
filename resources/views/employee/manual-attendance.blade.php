@extends('layouts.employee')

@section('title', 'My Manual Attendance')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Manual Attendance</h1>
            @php
                $isAllMonths = empty($month);
                $filterLabel = $isAllMonths ? 'All Months' : \Carbon\Carbon::parse($month)->format('F Y');
                $isCurrentMonth = !$isAllMonths && \Carbon\Carbon::parse($month)->format('Y-m') === now()->format('Y-m');
            @endphp
            <p class="text-secondary small mb-0">
                <i class="far fa-calendar-alt me-1 text-primary"></i>
                Records for <strong>{{ $filterLabel }}</strong>
                @if($isCurrentMonth)
                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary ms-2 border border-primary border-opacity-25 px-2 small">Current Month</span>
                @endif
            </p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.apply-manual-attendance') }}" class="btn btn-primary rounded-pill px-4 shadow-sm hover-lift">
                <i class="fas fa-plus me-2"></i> New Request
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    @php
        $totalRequests = $manualAttendanceRequests->count();
        $pendingRequests = $manualAttendanceRequests->where('status', 'pending')->count();
        $approvedRequests = $manualAttendanceRequests->where('status', 'approved')->count();
        $rejectedRequests = $manualAttendanceRequests->where('status', 'rejected')->count();
    @endphp
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <!-- Total -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light shadow-sm">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Total</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $totalRequests }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-light shadow-sm">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Pending</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $pendingRequests }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approved -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-green-light shadow-sm">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Approved</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $approvedRequests }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejected -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger-light shadow-sm">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Rejected</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ $rejectedRequests }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card-body py-2 px-3">
            <form id="filterForm" action="{{ route('employee.manual-attendance') }}" method="GET" class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2">
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <i class="fas fa-filter text-primary opacity-50 ms-1"></i>
                    <label class="text-secondary small fw-bold text-uppercase mb-0" style="white-space: nowrap;">Month View:</label>
                    <input type="month" name="month" id="monthInput" class="form-control form-control-sm border bg-light rounded-pill px-3 shadow-none" value="{{ $month ?? now()->format('Y-m') }}" style="max-width: 200px;">
                </div>
                <div class="d-flex gap-2 ms-sm-auto">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold filter-btn">
                        Apply Filter
                    </button>
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3 fw-bold clear-btn" onclick="resetFilter()">
                        <i class="fas fa-redo-alt me-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Requests List -->
    <div class="attendance-list animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
        <h5 class="fw-bold text-dark mb-3 px-1">Recent Requests</h5>
        
        @forelse($manualAttendanceRequests as $request)
        <div class="card border-0 shadow-sm rounded-4 mb-3 hover-lift transition-all overflow-hidden bg-white">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-4">
                    <!-- Date & Status -->
                    <div class="d-flex align-items-center gap-3" style="min-width: 200px;">
                        <div class="date-badge-modern text-center bg-primary bg-opacity-10 rounded-4 p-2 shadow-sm" style="min-width: 64px;">
                            <span class="d-block fw-bold text-primary fs-4 lh-1">{{ $request->request_date ? \Carbon\Carbon::parse($request->request_date)->format('d') : 'N/A' }}</span>
                            <span class="text-primary extra-small fw-bold text-uppercase">{{ $request->request_date ? \Carbon\Carbon::parse($request->request_date)->format('M') : '' }}</span>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="fw-bold text-dark mb-0">Attendance Correction</h6>
                                <span class="badge rounded-pill px-2 py-1 bg-{{ $request->status === 'approved' ? 'success' : ($request->status === 'pending' ? 'warning' : 'danger') }} bg-opacity-10 text-{{ $request->status === 'approved' ? 'success' : ($request->status === 'pending' ? 'warning' : 'danger') }} border border-{{ $request->status === 'approved' ? 'success' : ($request->status === 'pending' ? 'warning' : 'danger') }} border-opacity-25 small fw-bold">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </div>
                            <p class="text-secondary small mb-0"><i class="fas fa-tag me-1 opacity-50"></i> {{ str_replace('_', ' ', ucfirst($request->attendance_type)) }}</p>
                        </div>
                    </div>

                    <!-- Time Info -->
                    <div class="d-flex flex-wrap align-items-center gap-4 flex-grow-1 px-lg-4 border-lg-start">
                        <div class="d-flex flex-column">
                            <span class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Check-In Time</span>
                            <span class="text-dark fw-bold"><i class="far fa-clock text-primary me-2"></i>{{ $request->requested_check_in ? \Carbon\Carbon::parse($request->requested_check_in)->format('h:i A') : '--:--' }}</span>
                        </div>
                        <div class="d-none d-lg-block">
                            <i class="fas fa-arrow-right text-muted opacity-25"></i>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Check-Out Time</span>
                            <span class="text-dark fw-bold"><i class="far fa-clock text-danger me-2"></i>{{ $request->requested_check_out ? \Carbon\Carbon::parse($request->requested_check_out)->format('h:i A') : '--:--' }}</span>
                        </div>
                        <div class="ms-lg-auto d-flex flex-column" style="max-width: 300px;">
                            <span class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Stated Reason</span>
                            <span class="text-dark small text-truncate d-inline-block">{{ $request->reason }}</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex align-items-center gap-3 ms-auto ms-lg-0 border-top pt-3 border-lg-top-0 pt-lg-0">
                        @if($request->status === 'pending')
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold hover-lift bg-white shadow-sm"
                            data-id="{{ $request->id }}"
                            data-date="{{ $request->request_date }}"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal">
                            <i class="fas fa-trash-alt me-1 small"></i> Cancel
                        </button>
                        @endif
                        <span class="text-muted extra-small fw-bold text-uppercase tracking-wider bg-light px-2 py-1 rounded">#ID-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 100px; height: 100px;">
                    <i class="fas fa-calendar-times fa-4x text-secondary opacity-25"></i>
                </div>
                <h4 class="fw-bold text-dark">No requests found</h4>
                <p class="text-secondary mx-auto" style="max-width: 400px;">You haven't submitted any manual attendance requests for the selected period.</p>
                <a href="{{ route('employee.apply-manual-attendance') }}" class="btn btn-primary rounded-pill px-4 mt-2">
                    Submit Request
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle mx-auto d-flex align-items-center justify-content-center shadow-sm" style="width: 72px; height: 72px; border: 4px solid white;">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-dark mb-2">Cancel Request?</h5>
                <p class="text-secondary small mb-4" id="deleteDateDisplay">This action will remove your pending attendance request.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-pill w-100 fw-bold py-2" data-bs-dismiss="modal">Go Back</button>
                    <form id="deleteForm" method="POST" class="w-100">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill w-100 fw-bold py-2 shadow-sm">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Set notification context
    if (typeof window.notificationContext !== 'undefined') {
        window.notificationContext = { type: 'attendance', id: null, active: true };
    }
    
    /**
     * Reset filter
     */
    function resetFilter() {
        const clearBtn = document.querySelector('.clear-btn');
        clearBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        clearBtn.disabled = true;
        
        const now = new Date();
        const currentMonth = now.toISOString().slice(0, 7);
        const url = new URL(window.location.href);
        url.searchParams.set('month', currentMonth);
        window.location.href = url.toString();
    }
    
    /**
     * Filter Loading
     */
    document.getElementById('filterForm')?.addEventListener('submit', function(e) {
        const filterBtn = document.querySelector('.filter-btn');
        filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Filtering...';
        filterBtn.disabled = true;
    });
    
    // Delete Handler
    document.querySelectorAll('[data-bs-target="#deleteConfirmModal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const date = this.dataset.date;
            const id = this.dataset.id;
            
            const dateObj = new Date(date);
            const formattedDate = dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const display = document.getElementById('deleteDateDisplay');
            if (display) display.textContent = 'Are you sure you want to cancel the request for ' + formattedDate + '?';
            
            const form = document.getElementById('deleteForm');
            if (form) form.action = '/employee/manual-attendance/' + id;
        });
    });
</script>
@endpush

<style>
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .date-badge-modern { transition: transform 0.2s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
    @media (min-width: 992px) {
        .border-lg-start { border-left: 1px solid rgba(0,0,0,0.05) !important; }
    }
</style>
