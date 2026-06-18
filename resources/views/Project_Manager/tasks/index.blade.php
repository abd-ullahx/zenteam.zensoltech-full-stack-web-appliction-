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
    <title>Employee Daily Tasks - ZenTeams</title>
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

        .workflow-step {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
        }
        .step-badge {
            width: 22px; height: 22px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; font-weight: 700;
            flex-shrink: 0;
        }
        
        /* Toast notification */
        #toastNotification {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            min-width: 280px;
        }
    </style>
</head>
<body class="bg-manager">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <div class="animate__animated animate__fadeIn">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark">Employee Daily Tasks</h1>
            <p class="text-secondary small mb-0">Review daily tasks submitted by your team. Acknowledge or comment on each task.</p>
        </div>
        <a href="{{ route('manager.reports.progress') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold hover-lift">
            <i class="fas fa-chart-line me-2"></i>Monthly Evaluations
        </a>
    </div>

    <!-- Workflow Banner -->
    <div class="card border-0 rounded-4 mb-4 text-white" style="background: linear-gradient(135deg, #0a1c2f 0%, #1a3a5f 100%);">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-auto d-none d-md-block">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-white bg-opacity-10" style="width:48px;height:48px;">
                        <i class="fas fa-tasks fa-lg text-white"></i>
                    </div>
                </div>
                <div class="col">
                    <h6 class="fw-bold mb-2 text-white">Manager Action Guide</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="workflow-step text-white-50">
                            <div class="step-badge text-white">1</div>
                            <span>Employee submits daily task</span>
                        </div>
                        <span class="text-white-50 d-none d-md-inline">→</span>
                        <div class="workflow-step text-white-50">
                            <div class="step-badge text-white">2</div>
                            <span><strong class="text-white">👍 Like</strong> = auto "Noted & Acknowledged"</span>
                        </div>
                        <span class="text-white-50 d-none d-md-inline">→</span>
                        <div class="workflow-step text-white-50">
                            <div class="step-badge text-white">3</div>
                            <span><strong class="text-white">💬 Comment</strong> = send custom message</span>
                        </div>
                        <span class="text-white-50 d-none d-md-inline">→</span>
                        <div class="workflow-step text-white-50">
                            <div class="step-badge text-white">4</div>
                            <span>Task auto-added to employee's monthly report</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    @php
        $totalToday = $tasks->total();
        $pendingToday = $tasks->getCollection()->where('status', 'pending')->count();
        $approvedToday = $tasks->getCollection()->where('status', 'approved')->count();
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100">
                <div class="fs-2 fw-black text-dark">{{ $totalToday }}</div>
                <div class="small text-muted">Total Tasks (Today's View)</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100 border-start border-warning border-3">
                <div class="fs-2 fw-black text-warning">{{ $pendingToday }}</div>
                <div class="small text-muted">Pending Review</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100 border-start border-success border-3">
                <div class="fs-2 fw-black text-success">{{ $approvedToday }}</div>
                <div class="small text-muted">Acknowledged</div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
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
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending Review</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Acknowledged</option>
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
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Task</th>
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
                            <td class="fw-semibold small">
                                <div>{{ $task->title }}</div>
                                <div id="feedback-badge-{{ $task->id }}" class="text-xs text-muted mt-1 font-normal {{ $task->manager_comment ? '' : 'd-none' }}" style="font-size: 0.75rem;">
                                    @if($task->is_liked)
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded px-2 py-0.5">
                                            <i class="fas fa-thumbs-up me-1" id="feedback-like-{{ $task->id }}"></i>
                                            <span id="feedback-text-{{ $task->id }}">Acknowledged.</span>
                                        </span>
                                    @elseif($task->manager_comment)
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded px-2 text-wrap text-start">
                                            <i class="fas fa-comment me-1"></i>
                                            <span id="feedback-text-{{ $task->id }}">{{ $task->manager_comment }}</span>
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded px-2">
                                            <i class="fas fa-thumbs-up text-primary me-1 d-none" id="feedback-like-{{ $task->id }}"></i>
                                            <span id="feedback-text-{{ $task->id }}">{{ $task->manager_comment }}</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="task-desc-cell small text-muted" title="{{ $task->description }}">{{ $task->description }}</div>
                            </td>
                            <td>
                                <div class="task-desc-cell small text-danger" title="{{ $task->challenges }}">{{ $task->challenges }}</div>
                            </td>
                            <td class="small text-muted">{{ \Carbon\Carbon::parse($task->date)->format('M d, Y') }}</td>
                            <td>
                                <span class="badge {{ $task->status === 'approved' ? 'bg-success text-success border-success' : 'bg-warning text-warning border-warning' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1 task-status-badge text-capitalize">
                                    {{ $task->status === 'approved' ? '✓ Acknowledged' : '⏳ Pending' }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div id="action-buttons-{{ $task->id }}" class="d-flex gap-1 justify-content-end align-items-center">
                                    @if($task->status === 'pending')
                                        <button class="btn btn-sm btn-primary rounded-pill px-2 fw-bold btn-like-task" data-id="{{ $task->id }}" title="Like & Auto-acknowledge with 'Acknowledged'">
                                            <i class="fas fa-thumbs-up me-1"></i> Like
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 fw-bold btn-comment-toggle" data-id="{{ $task->id }}" title="Write a custom comment/message to the employee">
                                            <i class="fas fa-comment me-1"></i> Message
                                        </button>
                                    @else
                                        <span class="text-success small fw-bold">
                                            @if($task->is_liked)
                                                <i class="fas fa-thumbs-up me-1"></i> Liked
                                            @else
                                                <i class="fas fa-check-circle me-1"></i> Messaged
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                <div class="comment-form-container mt-2 d-none text-start" id="comment-form-{{ $task->id }}" style="min-width: 220px;">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control comment-input rounded-start" placeholder="Type your message..." id="comment-input-{{ $task->id }}" maxlength="1000">
                                        <button class="btn btn-primary btn-submit-comment" type="button" data-id="{{ $task->id }}">Send</button>
                                    </div>
                                    <div class="form-text text-muted" style="font-size:0.7rem;">This message will be sent to the employee as feedback.</div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-tasks fa-3x mb-3 opacity-25"></i>
                                <h5>No tasks found for selected filters.</h5>
                                <p class="small mb-0">Try changing the date or status filter above.</p>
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

    <!-- Toast Notification -->
    <div id="toastNotification" class="toast align-items-center text-white border-0 d-none" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastBody">
                Action completed successfully.
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" id="toastClose"></button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showToast(message, type) {
    const toast = document.getElementById('toastNotification');
    const toastBody = document.getElementById('toastBody');
    if (toast && toastBody) {
        toastBody.textContent = message;
        toast.className = `toast align-items-center text-white border-0 ${type === 'success' ? 'bg-success' : 'bg-danger'}`;
        toast.classList.remove('d-none');
        setTimeout(() => toast.classList.add('d-none'), 3500);
    }
}

document.getElementById('toastClose')?.addEventListener('click', () => {
    document.getElementById('toastNotification').classList.add('d-none');
});

document.addEventListener('DOMContentLoaded', function() {
    // 1. Handle Like action
    const likeButtons = document.querySelectorAll('.btn-like-task');
    likeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const taskId = this.getAttribute('data-id');
            const btn = this;
            
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>...';
            btn.classList.add('disabled');
            
            fetch(`/project_manager/tasks/${taskId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update Action buttons container
                    const actionContainer = document.getElementById(`action-buttons-${taskId}`);
                    if (actionContainer) {
                        actionContainer.innerHTML = '<span class="text-success small fw-bold"><i class="fas fa-thumbs-up me-1"></i> Liked</span>';
                    }
                    
                    // Hide comment form
                    const commentForm = document.getElementById(`comment-form-${taskId}`);
                    if (commentForm) commentForm.classList.add('d-none');

                    // Update Status Badge
                    const row = btn.closest('tr');
                    const badge = row.querySelector('.task-status-badge');
                    if (badge) {
                        badge.className = 'badge bg-success text-success border-success bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1 task-status-badge text-capitalize';
                        badge.innerText = '✓ Acknowledged';
                    }
                    
                    // Update/Show Feedback Badge
                    const feedbackBadge = document.getElementById(`feedback-badge-${taskId}`);
                    const feedbackText = document.getElementById(`feedback-text-${taskId}`);
                    if (feedbackBadge) {
                        feedbackBadge.classList.remove('d-none');
                        feedbackBadge.innerHTML = `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded px-2 py-0.5"><i class="fas fa-thumbs-up me-1"></i> <span>Noted and Acknowledged.</span></span>`;
                    }

                    showToast('✅ Task liked and employee notified!', 'success');
                } else {
                    btn.innerHTML = originalHtml;
                    btn.classList.remove('disabled');
                    showToast(data.message || 'Something went wrong', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerHTML = originalHtml;
                btn.classList.remove('disabled');
                showToast('Network error occurred.', 'danger');
            });
        });
    });

    // 2. Toggle Comment input
    const commentToggles = document.querySelectorAll('.btn-comment-toggle');
    commentToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const taskId = this.getAttribute('data-id');
            const form = document.getElementById(`comment-form-${taskId}`);
            if (form) {
                form.classList.toggle('d-none');
                if (!form.classList.contains('d-none')) {
                    const input = document.getElementById(`comment-input-${taskId}`);
                    if (input) input.focus();
                }
            }
        });
    });

    // 3. Submit Custom Comment/Message
    const commentSubmitButtons = document.querySelectorAll('.btn-submit-comment');
    commentSubmitButtons.forEach(submitBtn => {
        submitBtn.addEventListener('click', function() {
            const taskId = this.getAttribute('data-id');
            const input = document.getElementById(`comment-input-${taskId}`);
            const commentVal = input ? input.value.trim() : '';
            const btn = this;
            
            if (!commentVal) {
                showToast('Please type a message/comment.', 'danger');
                return;
            }
            
            const originalText = btn.innerText;
            btn.innerText = '...';
            btn.disabled = true;
            
            fetch(`/project_manager/tasks/${taskId}/comment`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ comment: commentVal })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update Action buttons container
                    const actionContainer = document.getElementById(`action-buttons-${taskId}`);
                    if (actionContainer) {
                        actionContainer.innerHTML = '<span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Messaged</span>';
                    }
                    
                    // Hide comment form
                    const commentForm = document.getElementById(`comment-form-${taskId}`);
                    if (commentForm) commentForm.classList.add('d-none');

                    // Update Status Badge
                    const row = btn.closest('tr');
                    const badge = row.querySelector('.task-status-badge');
                    if (badge) {
                        badge.className = 'badge bg-success text-success border-success bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1 task-status-badge text-capitalize';
                        badge.innerText = '✓ Acknowledged';
                    }
                    
                    // Update/Show Feedback Badge
                    const feedbackBadge = document.getElementById(`feedback-badge-${taskId}`);
                    if (feedbackBadge) {
                        feedbackBadge.classList.remove('d-none');
                        feedbackBadge.innerHTML = `<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded px-2 text-wrap text-start"><i class="fas fa-comment me-1"></i> <span>${commentVal}</span></span>`;
                    }

                    showToast('✅ Message sent to employee!', 'success');
                } else {
                    btn.innerText = originalText;
                    btn.disabled = false;
                    showToast(data.message || 'Something went wrong', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerText = originalText;
                btn.disabled = false;
                showToast('Network error occurred.', 'danger');
            });
        });
    });
});
</script>
</body>
</html>
