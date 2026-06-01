@extends('layouts.employee')

@section('title', 'Monthly Report')

@section('content')
<div class="animate__animated animate__fadeIn">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Monthly Progress Reports</h3>
            <p class="text-secondary small mb-0">Search by month to view your evaluation records.</p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('employee.reports.monthly.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    {{-- Month Picker --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-secondary mb-1">Report Month</label>
                        <input
                            type="month"
                            name="report_month"
                            class="form-control"
                            style="height:42px; border-radius:0.5rem; border: 1.5px solid #dee2e6;"
                            value="{{ request('report_month') }}"
                        >
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-3 flex-grow-1 fw-bold shadow-sm" style="height:42px;">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="{{ route('employee.reports.monthly.index') }}" class="btn btn-light border rounded-3 fw-bold shadow-sm" style="height:42px; min-width:42px;" title="Reset">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Results --}}
    @if(!$filtersApplied)
    {{-- Default empty state --}}
    <div class="empty-state-box">
        <div class="empty-state-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        </div>
        <h5 class="fw-bold text-muted">Search to view your reports</h5>
        <p class="text-muted small">Select a month above and click <strong>Search</strong> to view your evaluation report.</p>
    </div>

    @else
    {{-- Results Table --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Report Month</th>
                            <th>Avg Score</th>
                            <th>Reading / Writing</th>
                            <th>Listening</th>
                            <th>Professional</th>
                            <th>Interpersonal</th>
                            <th>Work Habits</th>
                            <th>Reviewed By</th>
                            <th>Issued On</th>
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
                                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm" style="width: 36px; height: 36px;">
                                        <i class="fas fa-calendar-check text-primary"></i>
                                    </div>
                                    <span class="fw-bold small">{{ \Carbon\Carbon::createFromFormat('Y-m', $report->report_month)->format('F Y') }}</span>
                                </div>
                            </td>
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
                            <td class="small text-muted">{{ $report->created_at->format('M d, Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('employee.reports.monthly.show', $report->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                    View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fas fa-file-alt fa-3x mb-3 opacity-25"></i>
                                <h5>No Evaluation Found</h5>
                                <p class="small">We couldn't find a progress report for the selected time period.</p>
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
    @endif
</div>

<style>
    .hover-lift { transition: all 0.3s ease; }
    .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }
    .transition-all { transition: all 0.3s ease; }

    /* Score badge colors */
    .score-exceptional { background: #d1fae5; color: #065f46; }
    .score-good        { background: #dbeafe; color: #1e40af; }
    .score-average     { background: #fef3c7; color: #92400e; }
    .score-below       { background: #fee2e2; color: #991b1b; }

    /* Empty state */
    .empty-state-box {
        border: 2px dashed #e2e8f0;
        border-radius: 1rem;
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state-icon {
        width: 72px; height: 72px;
        background: #f1f5f9;
        border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 16px;
    }
</style>
@endsection
