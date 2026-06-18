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

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 animate__animated animate__fadeIn" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 animate__animated animate__fadeIn" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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
                            <i class="fas fa-search me-2"></i>Search / Submit
                        </button>
                        <a href="{{ route('employee.reports.monthly.index') }}" class="btn btn-light border rounded-3 fw-bold shadow-sm" style="height:42px; min-width:42px;" title="Reset">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Selected Month Result / Actions --}}
    @if($filtersApplied)
        <div class="card border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">Evaluation Status for {{ \Carbon\Carbon::parse($reportMonth)->format('F Y') }}</h5>
            </div>
            <div class="card-body p-4">
                @if($report)
                    @if($report->status === 'evaluated')
                        <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center mb-4">
                            <i class="fas fa-check-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Monthly Evaluation Completed!</h6>
                                <p class="small mb-0">Your manager <strong>{{ $report->manager->name ?? 'Manager' }}</strong> has evaluated your report. Average Score: <strong>{{ round($report->total_marks / 5, 1) }} / 10</strong></p>
                            </div>
                        </div>
                        <div class="text-start">
                            <a href="{{ route('employee.reports.monthly.show', $report->id) }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-eye me-2"></i>View Evaluation Breakdown & Feedback
                            </a>
                        </div>
                    @else
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center mb-4">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Monthly Report Submitted</h6>
                                <p class="small mb-0">Your monthly report has been submitted to <strong>{{ $report->manager->name ?? 'your manager' }}</strong>. Awaiting evaluation.</p>
                            </div>
                        </div>
                        
                        <h6 class="fw-bold text-dark mt-4 mb-3">Submitted Tasks for this Month</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="p-2">Date</th>
                                        <th class="p-2">Task Title</th>
                                        <th class="p-2">Description</th>
                                        <th class="p-2">Challenges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        [$y, $m] = explode('-', $reportMonth);
                                        $submittedTasks = \App\Models\DailyTask::where('user_id', Auth::id())
                                            ->whereYear('date', $y)
                                            ->whereMonth('date', $m)
                                            ->orderBy('date', 'asc')
                                            ->get();
                                    @endphp
                                    @forelse($submittedTasks as $t)
                                        <tr>
                                            <td class="p-2" style="white-space: nowrap;">{{ \Carbon\Carbon::parse($t->date)->format('M d, Y') }}</td>
                                            <td class="p-2 fw-bold">{{ $t->title }}</td>
                                            <td class="p-2">{{ $t->description }}</td>
                                            <td class="p-2 text-danger">{{ $t->challenges }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted p-3">No daily tasks found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                @else
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center mb-4">
                        <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Report Not Yet Submitted</h6>
                            <p class="small mb-0">You have not submitted a monthly progress report for {{ \Carbon\Carbon::parse($reportMonth)->format('F Y') }} yet.</p>
                        </div>
                    </div>

                    @if($tasks->isNotEmpty())
                        <div class="border rounded-3 p-3 bg-light mb-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Ready to submit?</h6>
                                    <p class="small text-muted mb-0">There are <strong>{{ $tasks->count() }} daily tasks</strong> recorded for {{ \Carbon\Carbon::parse($reportMonth)->format('F Y') }}. These will be grouped and sent to your project manager.</p>
                                </div>
                                <form action="{{ route('employee.reports.monthly.submit') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="report_month" value="{{ $reportMonth }}">
                                    <button type="submit" class="btn btn-success fw-bold rounded-pill px-4 shadow-sm hover-lift">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Monthly Report
                                    </button>
                                </form>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-3">Tasks in this Month's Report</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="p-2">Date</th>
                                        <th class="p-2">Task Title</th>
                                        <th class="p-2">Description</th>
                                        <th class="p-2">Challenges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $t)
                                        <tr>
                                            <td class="p-2" style="white-space: nowrap;">{{ \Carbon\Carbon::parse($t->date)->format('M d, Y') }}</td>
                                            <td class="p-2 fw-bold">{{ $t->title }}</td>
                                            <td class="p-2">{{ $t->description }}</td>
                                            <td class="p-2 text-danger">{{ $t->challenges }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-tasks fa-2x mb-2 opacity-50"></i>
                            <p class="small mb-0">No daily tasks recorded for this month. You must add daily tasks on the <a href="{{ route('employee.tasks.create') }}">My Daily Tasks</a> page before you can submit a monthly report.</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif

    {{-- Report History Listing --}}
    <div class="d-flex justify-content-between align-items-center mb-3 mt-5">
        <h5 class="fw-bold text-dark mb-0">Evaluation History</h5>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Report Month</th>
                            <th>Status</th>
                            <th>Avg Score</th>
                            <th>Reviewed By</th>
                            <th>Submitted On</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $rep)
                        @php
                            $avg = $rep->status === 'evaluated' ? round($rep->total_marks / 5, 1) : null;
                            $scoreClass = $avg ? ($avg >= 9 ? 'score-exceptional' : ($avg >= 7 ? 'score-good' : ($avg >= 5 ? 'score-average' : 'score-below'))) : '';
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm" style="width: 36px; height: 36px;">
                                        <i class="fas fa-calendar-check text-primary"></i>
                                    </div>
                                    <span class="fw-bold small">{{ \Carbon\Carbon::createFromFormat('Y-m', $rep->report_month)->format('F Y') }}</span>
                                </div>
                            </td>
                            <td>
                                @if($rep->status === 'evaluated')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 text-capitalize">Evaluated</span>
                                @else
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3 py-1 text-capitalize">Awaiting Review</span>
                                @endif
                            </td>
                            <td>
                                @if($avg !== null)
                                    <span class="badge {{ $scoreClass }} px-3 py-2 rounded-pill fw-bold" style="font-size:0.82rem">
                                        {{ $avg }} / 10
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $rep->manager->name ?? 'Unknown' }}</div>
                            </td>
                            <td class="small text-muted">{{ $rep->created_at->format('M d, Y') }}</td>
                            <td class="text-end pe-4">
                                @if($rep->status === 'evaluated')
                                    <a href="{{ route('employee.reports.monthly.show', $rep->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        View
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 disabled" disabled>Pending</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-file-alt fa-3x mb-3 opacity-25"></i>
                                <h5>No Reports Found</h5>
                                <p class="small">You haven't submitted any progress reports yet.</p>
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
