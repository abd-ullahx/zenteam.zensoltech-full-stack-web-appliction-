<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Employee Daily Tasks</title>
    <style>
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
        .transition-all { transition: all 0.3s ease; }
        .tracking-wider { letter-spacing: 0.05em; }

        .emp-avatar-sm {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #3b82f6; font-size: 0.82rem;
            flex-shrink: 0; overflow: hidden;
        }
        .emp-avatar-sm img { width: 100%; height: 100%; object-fit: cover; }

        .task-desc-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Animation for the checkmark transition */
        .btn-approve-task.approved {
            background-color: #198754;
            color: white;
            border-color: #198754;
            pointer-events: none;
            animation: pulseCheck 0.5s ease;
        }
        
        @keyframes pulseCheck {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-manager">
    @include('Project_Manager.header')
    
    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <div class="animate__animated animate__fadeIn">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Employee Daily Tasks</h1>
            <p class="text-secondary small mb-0">Review and approve daily tasks submitted by your team members.</p>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <form id="taskFilterForm" class="row g-3 align-items-end" method="GET" action="{{ route('manager.tasks.index') }}">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Search Employee</label>
                <input type="text" class="form-control rounded-3 border-light shadow-sm" name="employee_search" value="{{ request('employee_search') }}" placeholder="Type name...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Date</label>
                <input type="date" class="form-control rounded-3 border-light shadow-sm" name="date" value="{{ request('date', date('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Status</label>
                <select class="form-select rounded-3 border-light shadow-sm" name="status">
                    <option value="" {{ request('status') == '' ? 'selected' : '' }}>All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Ok)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-3 flex-grow-1 shadow-sm fw-bold hover-lift">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
                <a href="{{ route('manager.tasks.index') }}" class="btn btn-light border rounded-3 shadow-sm fw-bold hover-lift" title="Reset Filters">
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
                            <th class="ps-4">Employee</th>
                            <th>Task Title</th>
                            <th>Description</th>
                            <th>Challenges</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr class="task-row" data-id="{{ $task->id }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="emp-avatar-sm">
                                        @if($task->user && $task->user->profile_photo)
                                            <img src="{{ $task->user->profile_photo_url }}" alt="Profile">
                                        @else
                                            <i class="fas fa-user-tie" style="font-size: 0.8rem;"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold small">{{ $task->user->name ?? 'Unknown Employee' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-semibold small">{{ $task->title }}</td>
                            <td>
                                <div class="task-desc-cell small text-muted" title="{{ $task->description }}">{{ $task->description }}</div>
                            </td>
                            <td>
                                <div class="task-desc-cell small text-danger" title="{{ $task->challenges }}">{{ $task->challenges }}</div>
                            </td>
                            <td class="small text-muted">{{ \Carbon\Carbon::parse($task->date)->format('M d, Y') }}</td>
                            <td>
                                <span class="badge {{ $task->status === 'approved' ? 'bg-success text-success border-success' : 'bg-warning text-warning border-warning' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1 task-status-badge text-capitalize">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                @if($task->status === 'pending')
                                    <button class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold btn-approve-task" data-id="{{ $task->id }}">
                                        <i class="fas fa-check-circle me-1"></i> Ok
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-success rounded-pill px-3 fw-bold disabled" disabled>
                                        <i class="fas fa-check me-1"></i> Approved
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-tasks fa-3x mb-3 opacity-25"></i>
                                <h5>No tasks found.</h5>
                                <p class="small">No tasks match the selected filters.</p>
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

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const approveButtons = document.querySelectorAll('.btn-approve-task');
    
    approveButtons.forEach(button => {
        button.addEventListener('click', function() {
            const taskId = this.getAttribute('data-id');
            const btn = this;
            
            // UI Feedback during request
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
            btn.classList.add('disabled');
            
            fetch(`/project_manager/tasks/${taskId}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    btn.classList.remove('btn-outline-success', 'disabled');
                    btn.classList.add('approved');
                    btn.innerHTML = '<i class="fas fa-check me-1"></i> Approved';
                    
                    const row = btn.closest('.task-row');
                    const badge = row.querySelector('.task-status-badge');
                    if (badge) {
                        badge.className = 'badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 task-status-badge text-capitalize';
                        badge.innerText = 'approved';
                    }
                    
                    if(typeof showToast === 'function') {
                        showToast(data.message, 'success');
                    }
                } else {
                    btn.innerHTML = originalHtml;
                    btn.classList.remove('disabled');
                    alert(data.message || 'Something went wrong');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerHTML = originalHtml;
                btn.classList.remove('disabled');
                alert('Network error occurred.');
            });
        });
    });
});
</script>
</body>
</html>
