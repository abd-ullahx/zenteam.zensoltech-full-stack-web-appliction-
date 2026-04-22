{{--
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Tasks | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">My Tasks</h1>
                <p class="text-secondary">View and update tasks assigned by Project Manager</p>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #F3E8FF;">
                        <small class="d-block mb-1" style="color: #7C3AED;">Total Tasks</small>
                        <h3 class="fw-bold mb-0" style="color: #7C3AED;">{{ $taskStats['total'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #FEF3C7;">
                        <small class="d-block mb-1" style="color: #D97706;">Pending</small>
                        <h3 class="fw-bold mb-0" style="color: #D97706;">{{ $taskStats['pending'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #DBEAFE;">
                        <small class="d-block mb-1" style="color: #2563EB;">In Progress</small>
                        <h3 class="fw-bold mb-0" style="color: #2563EB;">{{ $taskStats['in_progress'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #D1FAE5;">
                        <small class="d-block mb-1" style="color: #059669;">Completed</small>
                        <h3 class="fw-bold mb-0" style="color: #059669;">{{ $taskStats['completed'] }}</h3>
                    </div>
                </div>
            </div>

            <!-- Task Cards -->
            <div class="row g-3">
                @forelse($tasks as $task)
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 task-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-tasks text-primary"></i>
                                </div>
                                <h5 class="fw-semibold mb-0">{{ $task->title }}</h5>
                                <span class="badge rounded-pill px-2 py-1" style="background: {{ $task->status === 'completed' ? '#D1FAE5' : ($task->status === 'in_progress' ? '#DBEAFE' : '#FEF3C7') }}; color: {{ $task->status === 'completed' ? '#059669' : ($task->status === 'in_progress' ? '#2563EB' : '#D97706') }}; font-size: 0.7rem;">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#updateTaskModal{{ $task->id }}">
                                Update Task
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">{{ $task->description }}</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> {{ $task->project?->createdBy?->name ?? 'Unknown' }} - Project Manager</span>
                            <span><i class="far fa-clock me-1"></i> Due: {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('M d, Y') : 'No deadline' }}</span>
                            <span class="badge rounded-pill px-2 py-1" style="background: {{ ($task->priority ?? 'medium') === 'high' ? '#FEE2E2' : (($task->priority ?? 'medium') === 'medium' ? '#FEF3C7' : '#DBEAFE') }}; color: {{ ($task->priority ?? 'medium') === 'high' ? '#DC2626' : (($task->priority ?? 'medium') === 'medium' ? '#D97706' : '#2563EB') }}; font-size: 0.7rem;">Priority: {{ ucfirst($task->priority ?? 'Medium') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary">Progress</small>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar" style="width: {{ $task->progress ?? 0 }}%; background: {{ ($task->progress ?? 0) == 100 ? '#10B981' : (($task->progress ?? 0) >= 50 ? '#2563EB' : '#F59E0B') }};"></div>
                            </div>
                            <small class="fw-medium" style="color: {{ ($task->progress ?? 0) == 100 ? '#10B981' : (($task->progress ?? 0) >= 50 ? '#2563EB' : '#F59E0B') }};">{{ $task->progress ?? 0 }}%</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 text-center">
                        <i class="fas fa-clipboard-list text-secondary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-secondary">No Tasks Assigned</h5>
                        <p class="text-muted mb-0">You don't have any tasks assigned yet. Check back later or contact your manager.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Update Task Modals - One per task -->
    @foreach($tasks as $task)
    <div class="modal fade" id="updateTaskModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form action="{{ route('tasks.update-progress', $task) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Update Task Progress</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Task</label>
                            <p class="fw-semibold mb-0">{{ $task->title }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Status</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Progress: <span>{{ $task->progress ?? 0 }}%</span></label>
                            <input type="range" name="progress" class="form-range" min="0" max="100" value="{{ $task->progress ?? 0 }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Update Notes</label>
                            <textarea name="notes" class="form-control" rows="4" placeholder="Enter your progress notes or comments..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set notification context - marks task notifications as read automatically when viewing tasks page
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'task', id: null, active: true };
        }
    </script>
    <style>
        .task-card {
            transition: box-shadow 0.3s ease;
        }
        .task-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
    @stack('scripts')
</body>
</html>
--}}
