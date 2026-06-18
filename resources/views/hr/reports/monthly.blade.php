@extends('layouts.hr')

@section('title', 'Monthly Progress Reports')

@section('content')
<div class="animate__animated animate__fadeIn p-4">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Monthly Progress Reports</h3>
            <p class="text-secondary small mb-0">Manage employee evaluations, complaints, and HR responses.</p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ==================== PENDING COMPLAINTS SECTION ==================== --}}
    @if($pendingComplaints->count() > 0)
    <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-5 border-danger animate__animated animate__fadeIn">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger bg-opacity-10" style="width:48px; height:48px;">
                    <i class="fas fa-exclamation-triangle text-danger fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-danger mb-0">
                        {{ $pendingComplaints->count() }} Pending Complaint{{ $pendingComplaints->count() > 1 ? 's' : '' }} Awaiting HR Response
                    </h5>
                    <p class="text-muted small mb-0">These employees have disputed their monthly evaluation. Respond to resolve the complaint.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bg-white rounded-3 overflow-hidden">
                    <thead class="bg-danger bg-opacity-10 text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Report Month</th>
                            <th>Complaint Filed</th>
                            <th>Complaint Preview</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingComplaints as $complaint)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="emp-avatar-sm">
                                        @if($complaint->employee && $complaint->employee->profile_photo)
                                            <img src="{{ $complaint->employee->profile_photo_url }}" alt="Profile">
                                        @else
                                            {{ substr($complaint->employee->name ?? '?', 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold small">{{ $complaint->employee->name ?? 'Unknown' }}</div>
                                        <div class="text-muted" style="font-size:0.72rem">{{ $complaint->employee->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $complaint->report_month)->format('F Y') }}</td>
                            <td class="small text-muted">{{ \Carbon\Carbon::parse($complaint->complained_at)->format('d M Y') }}</td>
                            <td>
                                <span class="small text-dark" style="max-width:200px; display:inline-block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $complaint->complaint }}">
                                    {{ $complaint->complaint }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('hr.reports.monthly.show', $complaint->id) }}" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm">
                                    <i class="fas fa-reply me-1"></i> Respond
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4 d-flex align-items-center gap-2">
        <i class="fas fa-check-double fa-lg"></i>
        <div>
            <strong>No pending complaints!</strong> All employee complaints have been addressed.
        </div>
    </div>
    @endif

    {{-- ==================== EVALUATED REPORTS SECTION ==================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-file-alt me-2 text-primary"></i>Evaluated Monthly Reports</h5>

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('hr.reports.monthly.index') }}" id="filterForm" class="mb-4">
                <div class="row g-3 align-items-end">
                    {{-- Employee Search --}}
                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-uppercase text-secondary mb-1">Search Employee</label>
                        <div class="filter-search-wrapper">
                            <span class="filter-search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            </span>
                            <input
                                type="text"
                                name="search"
                                class="form-control filter-search-input"
                                placeholder="Type name or email..."
                                autocomplete="off"
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>

                    {{-- Month Picker --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase text-secondary mb-1">Report Month</label>
                        <input
                            type="month"
                            name="month"
                            class="form-control"
                            style="height:42px; border-radius:0.5rem; border: 1.5px solid #dee2e6;"
                            value="{{ request('month') }}"
                        >
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-3 flex-grow-1 fw-bold shadow-sm" style="height:42px;">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                        <a href="{{ route('hr.reports.monthly.index') }}" class="btn btn-light border rounded-3 fw-bold shadow-sm" style="height:42px; min-width:42px;" title="Reset">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>

            {{-- Results Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Report Month</th>
                            <th>Avg Score</th>
                            <th>Reading / Writing</th>
                            <th>Listening</th>
                            <th>Professional</th>
                            <th>Interpersonal</th>
                            <th>Work Habits</th>
                            <th>Evaluated By</th>
                            <th>Complaint</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        @php
                            $avg = round($report->total_marks / 5, 1);
                            $scoreClass = $avg >= 9 ? 'score-exceptional' : ($avg >= 7 ? 'score-good' : ($avg >= 5 ? 'score-average' : 'score-below'));
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="emp-avatar-sm" style="width:36px;height:36px;">
                                        @if($report->employee && $report->employee->profile_photo)
                                            <img src="{{ $report->employee->profile_photo_url }}" alt="Profile">
                                        @else
                                            {{ substr($report->employee->name ?? '?', 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold small">{{ $report->employee->name ?? 'Unknown' }}</div>
                                        <div class="text-muted" style="font-size:0.72rem">{{ $report->employee->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $report->report_month)->format('F Y') }}</td>
                            <td>
                                <span class="badge {{ $scoreClass }} px-3 py-2 rounded-pill fw-bold" style="font-size:0.82rem">
                                    {{ $avg }} / 10
                                </span>
                            </td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->reading_writing_marks }}/10</span></td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->listening_communication_marks }}/10</span></td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->professional_career_marks }}/10</span></td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->interpersonal_teamwork_marks }}/10</span></td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->basic_work_habits_marks }}/10</span></td>
                            <td>
                                <div class="small fw-semibold">{{ $report->manager->name ?? 'Unknown' }}</div>
                            </td>
                            <td>
                                @if($report->complaint && !$report->hr_response)
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2 py-1">
                                        <i class="fas fa-exclamation-circle me-1"></i> Pending
                                    </span>
                                @elseif($report->complaint && $report->hr_response)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">
                                        <i class="fas fa-check-circle me-1"></i> Resolved
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('hr.reports.monthly.show', $report->id) }}" class="btn btn-sm btn-outline-primary rounded-sm">
                                    View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="fas fa-file-alt fa-3x mb-3 opacity-25"></i>
                                <h5>No evaluated reports found.</h5>
                                <p class="small">No records match the selected filters. Reports appear here after managers evaluate them.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if(method_exists($reports, 'hasPages') && $reports->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $reports->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>

<style>
    .hover-lift { transition: all 0.3s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }

    /* Filter Search Styles */
    .filter-search-wrapper { position: relative; }
    .filter-search-input {
        padding-left: 38px;
        border-radius: 0.5rem;
        border: 1.5px solid #dee2e6;
        height: 42px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .filter-search-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        outline: none;
    }
    .filter-search-icon {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    /* Score badge colors */
    .score-exceptional { background: #d1fae5; color: #065f46; }
    .score-good        { background: #dbeafe; color: #1e40af; }
    .score-average     { background: #fef3c7; color: #92400e; }
    .score-below       { background: #fee2e2; color: #991b1b; }

    /* Employee avatar */
    .emp-avatar-sm {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; color: #3b82f6; font-size: 0.82rem;
        flex-shrink: 0; overflow: hidden;
    }
    .emp-avatar-sm img { width: 100%; height: 100%; object-fit: cover; }
</style>
@endsection
