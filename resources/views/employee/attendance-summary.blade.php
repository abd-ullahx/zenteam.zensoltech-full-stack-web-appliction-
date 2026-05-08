@extends('layouts.employee')

@section('title', 'Attendance Summary')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Attendance Summary</h1>
            @php
                $filterDate = \Carbon\Carbon::parse($month);
                $isCurrentMonth = $filterDate->format('Y-m') === now()->format('Y-m');
            @endphp
            <p class="text-secondary small mb-0">
                <i class="far fa-calendar-alt me-1 text-primary"></i>
                Reviewing records for <strong>{{ $filterDate->format('F Y') }}</strong>
                @if($isCurrentMonth)
                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary ms-2 border border-primary border-opacity-25 px-2">Current Month</span>
                @endif
            </p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.apply-manual-attendance') }}" class="btn btn-outline-primary rounded-pill px-4 shadow-sm hover-lift bg-white">
                <i class="fas fa-calendar-plus me-2"></i> Request Correction
            </a>
        </div>
    </div>

    <!-- Stats Grid & Filter Bar -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <!-- Worked Hours -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light shadow-sm">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Worked Hours</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ floor($totalWorkedHours) }}h {{ round(($totalWorkedHours - floor($totalWorkedHours)) * 60) }}m</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payroll Hours -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 hover-lift transition-all">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-green-light shadow-sm">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold text-uppercase tracking-wider mb-1">Payroll Hours</h6>
                        <div class="h4 fw-bold text-dark mb-0">{{ floor($totalPayrollHours) }}h {{ round(($totalPayrollHours - floor($totalPayrollHours)) * 60) }}m</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Column -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body py-2 px-3 d-flex align-items-center">
                    <form class="d-flex flex-grow-1 flex-column flex-sm-row align-items-start align-items-sm-center gap-2" method="GET" action="{{ route('employee.attendance-summary') }}">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <i class="fas fa-filter text-primary opacity-50 ms-1"></i>
                            <label class="text-secondary small fw-bold text-uppercase mb-0" style="white-space: nowrap;">Month Select:</label>
                            <input type="month" name="month" class="form-control form-control-sm border bg-light rounded-pill px-3 shadow-none" value="{{ $month }}">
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
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden animate__animated animate__fadeInUp mb-4" style="animation-delay: 0.2s">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr class="bg-light bg-opacity-50">
                        <th class="ps-4 py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0">Date</th>
                        <th class="py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0">Day</th>
                        <th class="py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0 text-center">Check In</th>
                        <th class="py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0 text-center">Break</th>
                        <th class="py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0 text-center">Check Out</th>
                        <th class="py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0">Worked Hrs</th>
                        <th class="py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0">Payroll Hrs</th>
                        <th class="pe-4 py-3 text-secondary extra-small fw-bold text-uppercase tracking-wider border-0 text-end">Status</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($processedAttendances as $attendance)
                    <tr class="transition-all hover-row">
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $attendance['date']->format('d M Y') }}</div>
                        </td>
                        <td>
                            <span class="text-secondary small">{{ $attendance['day_name'] }}</span>
                        </td>
                        <td class="text-center">
                            @if($attendance['check_in'])
                                <span class="badge bg-light text-dark fw-medium border rounded-pill px-2 py-1"><i class="far fa-clock text-primary me-1"></i>{{ $attendance['check_in'] }}</span>
                            @else
                                <span class="text-secondary opacity-50">--</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="text-secondary small fw-medium">{{ $attendance['break_duration'] }}m</span>
                        </td>
                        <td class="text-center">
                            @if($attendance['check_out'])
                                <span class="badge bg-light text-dark fw-medium border rounded-pill px-2 py-1"><i class="far fa-clock text-danger me-1"></i>{{ $attendance['check_out'] }}</span>
                            @else
                                <span class="text-secondary opacity-50">--</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-dark fw-bold small">{{ floor($attendance['hours']) }}h {{ round(($attendance['hours'] - floor($attendance['hours'])) * 60) }}m</div>
                        </td>
                        <td>
                            <div class="text-primary fw-bold small">{{ floor($attendance['payroll_hours']) }}h {{ round(($attendance['payroll_hours'] - floor($attendance['payroll_hours'])) * 60) }}m</div>
                        </td>
                        <td class="pe-4 text-end">
                            @if($attendance['status'] == 'weekend')
                                <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-1 border border-secondary border-opacity-25 small fw-bold">Weekend</span>
                            @elseif($attendance['status'] == 'absent')
                                <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-1 border border-danger border-opacity-25 small fw-bold">Absent</span>
                            @else
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-1 border border-success border-opacity-25 small fw-bold">Present</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="py-5">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px;">
                                    <i class="fas fa-calendar-times fa-3x text-secondary opacity-25"></i>
                                </div>
                                <h5 class="fw-bold text-dark">No records found</h5>
                                <p class="text-secondary">There are no attendance records available for the selected month.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Set notification context - marks attendance notifications as read automatically when viewing attendance page
    if (typeof window.notificationContext !== 'undefined') {
        window.notificationContext = { type: 'attendance', id: null, active: true };
    }
    
    /**
     * Reset filter to show current month's attendance
     */
    function resetFilter() {
        const clearBtn = document.querySelector('.clear-btn');
        clearBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        clearBtn.disabled = true;
        
        const url = new URL(window.location.href);
        url.searchParams.delete('month');
        window.location.href = url.toString();
    }
    
    /**
     * Validate month input before form submission
     */
    document.querySelector('form')?.addEventListener('submit', function(e) {
        const monthInput = document.querySelector('input[name="month"]');
        const filterBtn = document.querySelector('.filter-btn');
        
        if (!monthInput.value) {
            e.preventDefault();
            monthInput.value = new Date().toISOString().slice(0, 7);
        }
        
        filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Applying...';
        filterBtn.disabled = true;
    });
</script>
@endpush

<style>
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .hover-row:hover { background-color: rgba(79, 70, 229, 0.02) !important; cursor: default; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
</style>
