@extends('layouts.employee')

@section('title', 'My Daily Tasks')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">My Daily Tasks</h1>
            <p class="text-secondary small mb-0">Submit your daily progress. Each task is automatically included in your monthly report.</p>
        </div>
        <div class="animate__animated animate__fadeInRight d-flex gap-2">
            <a href="{{ route('employee.reports.monthly.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold hover-lift">
                <i class="fas fa-chart-line me-2"></i>Monthly Reports
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold hover-lift" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="fas fa-plus me-2"></i>Add Today's Task
            </button>
        </div>
    </div>

    <!-- Workflow Info Banner -->
    <div class="card border-0 rounded-4 mb-4 animate__animated animate__fadeInUp" style="background: linear-gradient(135deg, #0a1c2f 0%, #1e3a5f 100%); animation-delay: 0.05s">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center text-white">
                <div class="col-auto">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-white bg-opacity-10" style="width:48px;height:48px;">
                        <i class="fas fa-info-circle fa-lg text-white"></i>
                    </div>
                </div>
                <div class="col">
                    <h6 class="fw-bold mb-1 text-white">How the Workflow Works</h6>
                    <div class="d-flex flex-wrap gap-3 small text-white-50">
                        <span><i class="fas fa-check-circle text-success me-1"></i> <strong class="text-white">1.</strong> Submit daily task</span>
                        <span class="text-white-50">→</span>
                        <span><i class="fas fa-thumbs-up text-primary me-1"></i> <strong class="text-white">2.</strong> Manager reviews & acknowledges</span>
                        <span class="text-white-50">→</span>
                        <span><i class="fas fa-file-alt text-warning me-1"></i> <strong class="text-white">3.</strong> Submit monthly report</span>
                        <span class="text-white-50">→</span>
                        <span><i class="fas fa-star text-info me-1"></i> <strong class="text-white">4.</strong> Manager evaluates & gives marks</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <form method="GET" action="{{ route('employee.tasks.create') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Date</label>
                <input type="date" class="form-control rounded-3 border-light shadow-sm" name="date" value="{{ request('date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Month</label>
                <select class="form-select rounded-3 border-light shadow-sm" name="month">
                    <option value="">All Months</option>
                    @for($i=1; $i<=12; $i++)
                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark rounded-3 flex-grow-1 shadow-sm fw-bold hover-lift" style="background-color: #0A1C2F;">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
                <a href="{{ route('employee.tasks.create') }}" class="btn btn-light border rounded-3 shadow-sm fw-bold hover-lift" title="Reset Filters">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Tasks Table -->
    <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Task Title</th>
                            <th>Description</th>
                            <th>Challenges</th>
                            <th>Status</th>
                            <th>Manager's Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <td class="ps-4 small text-muted fw-semibold">{{ \Carbon\Carbon::parse($task->date)->format('M d, Y') }}</td>
                            <td class="fw-bold small text-dark">{{ $task->title }}</td>
                            <td>
                                <div class="task-desc-cell small text-muted" title="{{ $task->description }}">{{ $task->description }}</div>
                            </td>
                            <td>
                                <div class="task-desc-cell small text-danger" title="{{ $task->challenges }}">{{ $task->challenges }}</div>
                            </td>
                            <td>
                                @if($task->status === 'approved')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                        <i class="fas fa-check-circle me-1"></i> Approved
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-1">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($task->is_liked)
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded px-2 py-1">
                                        <i class="fas fa-thumbs-up me-1"></i>Acknowledged
                                    </span>
                                @elseif($task->manager_comment)
                                    <div class="small text-dark bg-light rounded-3 px-2 py-1 border" style="max-width: 220px; font-size:0.8rem;">
                                        <i class="fas fa-comment-dots text-secondary me-1"></i>
                                        <span title="{{ $task->manager_comment }}">{{ mb_strlen($task->manager_comment) > 60 ? mb_substr($task->manager_comment, 0, 60) . '...' : $task->manager_comment }}</span>
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">Awaiting manager response...</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 70px; height: 70px;">
                                    <i class="fas fa-tasks fa-2x text-secondary opacity-25"></i>
                                </div>
                                <h5 class="fw-bold text-dark">No tasks submitted</h5>
                                <p class="text-secondary mx-auto mb-3" style="max-width: 400px;">You haven't submitted any tasks matching these filters yet. Click "Add Today's Task" to add your daily progress.</p>
                                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                                    <i class="fas fa-plus me-2"></i>Add Today's Task
                                </button>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($tasks->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $tasks->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

    <!-- Monthly Report CTA -->
    @php
        $currentMonth = now()->format('Y-m');
        $thisMonthTasks = $tasks->filter(function($t) { return now()->format('Y-m') === \Carbon\Carbon::parse($t->date)->format('Y-m'); });
        $approvedTasks = $thisMonthTasks->filter(fn($t) => $t->status === 'approved');
    @endphp
    @if($tasks->count() > 0)
    <div class="card border-0 shadow-sm rounded-4 mt-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s; border-left: 4px solid #0a1c2f !important;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1"><i class="fas fa-file-chart-line me-2 text-primary"></i>Ready to Submit Monthly Report?</h6>
                    <p class="text-muted small mb-0">
                        Once the month ends, submit your monthly report. Your project manager will then evaluate your performance and assign marks.
                    </p>
                </div>
                <a href="{{ route('employee.reports.monthly.index') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm hover-lift flex-shrink-0">
                    <i class="fas fa-paper-plane me-2"></i>Go to Monthly Reports
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Create Task Modal -->
<div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="createTaskModalLabel">Add Today's Daily Task</h5>
                    <p class="text-muted small mb-0">{{ now()->format('l, F d, Y') }}</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('employee.tasks.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold text-dark small">Task Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3" id="title" name="title" maxlength="50" placeholder="e.g. Completed UI Design for Dashboard" required>
                        <div class="form-text text-muted">Max 50 characters</div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold text-dark small">What did you accomplish? <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="description" name="description" rows="3" maxlength="255" placeholder="Describe the work you did today in detail..." required></textarea>
                    </div>
                    <div class="mb-1">
                        <label for="challenges" class="form-label fw-bold text-dark small">Challenges / Blockers <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="challenges" name="challenges" rows="2" maxlength="255" placeholder="Any issues you faced? (Write 'None' if no challenges)" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm hover-lift">
                        <i class="fas fa-paper-plane me-2"></i>Submit Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
    .transition-all { transition: all 0.3s ease; }
    .tracking-wider { letter-spacing: 0.05em; }
    .task-desc-cell {
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .form-control:focus, .form-select:focus {
        border-color: #0A1C2F;
        box-shadow: 0 0 0 0.25rem rgba(10, 28, 47, 0.1);
    }
</style>
@endsection
