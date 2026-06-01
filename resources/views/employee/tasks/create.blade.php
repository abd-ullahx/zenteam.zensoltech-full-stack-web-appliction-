@extends('layouts.employee')

@section('title', 'My Daily Tasks')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">My Daily Tasks</h1>
            <p class="text-secondary small mb-0">Track your submitted tasks and their approval status.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold hover-lift" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="fas fa-plus me-2"></i>Create Task
            </button>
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
                            <th class="ps-4">Task Title</th>
                            <th>Description</th>
                            <th>Challenges</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <td class="ps-4 fw-bold small text-dark">{{ $task->title }}</td>
                            <td>
                                <div class="task-desc-cell small text-muted" title="{{ $task->description }}">{{ $task->description }}</div>
                            </td>
                            <td>
                                <div class="task-desc-cell small text-danger" title="{{ $task->challenges }}">{{ $task->challenges }}</div>
                            </td>
                            <td class="small text-muted">{{ \Carbon\Carbon::parse($task->date)->format('M d, Y') }}</td>
                            <td>
                                <span class="badge {{ $task->status === 'approved' ? 'bg-success text-success border-success' : 'bg-warning text-warning border-warning' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1 text-capitalize">
                                    {{ $task->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 70px; height: 70px;">
                                    <i class="fas fa-tasks fa-2x text-secondary opacity-25"></i>
                                </div>
                                <h5 class="fw-bold text-dark">No tasks submitted</h5>
                                <p class="text-secondary mx-auto mb-0" style="max-width: 400px;">You haven't submitted any tasks matching these filters yet. Click "Create Task" to add your daily progress.</p>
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

</div>

<!-- Create Task Modal -->
<div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="createTaskModalLabel">Add New Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('employee.tasks.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold text-dark small">Task Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3" id="title" name="title" maxlength="50" placeholder="e.g. Completed UI Design" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold text-dark small">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="description" name="description" rows="3" maxlength="255" placeholder="Detail the work done today..." required></textarea>
                    </div>
                    <div class="mb-1">
                        <label for="challenges" class="form-label fw-bold text-dark small">Challenges <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="challenges" name="challenges" rows="2" maxlength="255" placeholder="Any blockers or issues faced?" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 w-100 fw-bold shadow-sm hover-lift">Submit Task</button>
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
