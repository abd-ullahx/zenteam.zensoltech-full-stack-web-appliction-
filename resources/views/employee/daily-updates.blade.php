<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daily Updates | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('employee.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Daily Updates</h1>
                    <p class="text-secondary">Track and submit your daily work activities</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDailyUpdateModal">
                    <i class="fas fa-plus me-1"></i> Add Daily Update
                </button>
            </div>

            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3" style="background: #DBEAFE;">
                        <small class="d-block mb-1" style="color: #2563EB;">Total Updates</small>
                        <h3 class="fw-bold mb-0" style="color: #2563EB;">{{ $dailyUpdateStats['total_updates'] ?? 0 }}</h3>
                        <small class="text-secondary">Last 30 days</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3" style="background: #F3E8FF;">
                        <small class="d-block mb-1" style="color: #7C3AED;">Total Hours</small>
                        <h3 class="fw-bold mb-0" style="color: #7C3AED;">{{ $dailyUpdateStats['total_hours'] ?? 0 }}</h3>
                        <small class="text-secondary">Hours logged</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3" style="background: #D1FAE5;">
                        <small class="d-block mb-1" style="color: #059669;">Avg Hours/Day</small>
                        <h3 class="fw-bold mb-0" style="color: #059669;">{{ $dailyUpdateStats['avg_hours_per_day'] ?? 0 }}</h3>
                        <small class="text-secondary">Average productivity</small>
                    </div>
                </div>
            </div>

            <!-- Daily Update Cards -->
            <div class="row g-3">
                @forelse($dailyUpdates ?? [] as $update)
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 update-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="fw-semibold mb-0">{{ $update->date ? \Carbon\Carbon::parse($update->date)->format('l, F d, Y') : 'N/A' }}</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: #DBEAFE; color: #2563EB; font-size: 0.7rem;">{{ $update->hours_worked }} hours</span>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm edit-btn" 
                                    data-id="{{ $update->id }}" 
                                    data-date="{{ $update->date }}" 
                                    data-hours="{{ $update->hours_worked }}" 
                                    data-notes="{{ base64_encode($update->notes ?? '') }}" 
                                    data-tasks="{{ base64_encode($update->tasks_completed ?? '') }}" 
                                    data-challenges="{{ base64_encode($update->challenges ?? '') }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editDailyUpdateModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm delete-btn" 
                                    data-id="{{ $update->id }}" 
                                    data-date="{{ $update->date }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteConfirmModal">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Activities:</h6>
                                <p class="text-secondary small mb-0">{!! nl2br(e($update->notes)) ?: 'No activities recorded' !!}</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Tasks Completed:</h6>
                                <p class="text-secondary small mb-0">{!! nl2br(e($update->tasks_completed)) ?: 'No tasks recorded' !!}</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Challenges:</h6>
                                <p class="text-secondary small mb-0">{!! nl2br(e($update->challenges)) ?: 'None' !!}</p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-secondary">Submitted: {{ $update->created_at ? $update->created_at->format('M d, Y h:i A') : 'N/A' }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 text-center">
                        <i class="fas fa-clipboard-list text-secondary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-secondary">No Daily Updates</h5>
                        <p class="text-muted mb-0">You haven't submitted any daily updates yet. Click "Add Daily Update" to get started.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Add Daily Update Modal -->
    <div class="modal fade" id="addDailyUpdateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add Daily Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('employee.daily-updates.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Hours Worked <span class="text-danger">*</span></label>
                            <input type="number" name="hours_worked" class="form-control @error('hours_worked') is-invalid @enderror" value="{{ old('hours_worked', 8) }}" min="0" max="24" step="0.5" required oninput="if(this.value < 0) this.value = 0;">
                            @error('hours_worked')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Activities <span class="text-danger">*</span></label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Describe your activities today..." minlength="5" maxlength="1000" required>{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Tasks Completed <span class="text-danger">*</span></label>
                            <textarea name="tasks_completed" class="form-control @error('tasks_completed') is-invalid @enderror" rows="2" placeholder="List completed tasks..." minlength="1" maxlength="1000" required>{{ old('tasks_completed') }}</textarea>
                            @error('tasks_completed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Challenges / Blockers</label>
                            <textarea name="challenges" class="form-control" rows="2" placeholder="Any challenges faced..." maxlength="1000">{{ old('challenges') }}</textarea>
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

    <!-- Edit Daily Update Modal -->
    <div class="modal fade" id="editDailyUpdateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Daily Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <input type="hidden" id="editId" name="id">
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Date <span class="text-danger">*</span></label>
                            <input type="date" id="editDate" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Hours Worked <span class="text-danger">*</span></label>
                            <input type="number" id="editHours" name="hours_worked" class="form-control" min="0" max="24" step="0.5" required oninput="if(this.value < 0) this.value = 0;">
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Activities <span class="text-danger">*</span></label>
                            <textarea id="editActivities" name="notes" class="form-control" rows="3" minlength="5" maxlength="1000" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Tasks Completed <span class="text-danger">*</span></label>
                            <textarea id="editTasks" name="tasks_completed" class="form-control" rows="2" minlength="1" maxlength="1000" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small mb-1">Challenges / Blockers</label>
                            <textarea id="editChallenges" name="challenges" class="form-control" rows="2" maxlength="1000"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-trash-alt text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <p class="mb-1">Are you sure you want to delete this daily update?</p>
                    <p class="text-secondary small mb-0" id="deleteDateDisplay"></p>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set notification context - marks daily update notifications as read automatically
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'daily_update', id: null, active: true };
        }
        
        // Handle edit button clicks
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('editId').value = this.dataset.id;
                document.getElementById('editDate').value = this.dataset.date;
                document.getElementById('editHours').value = this.dataset.hours;
                document.getElementById('editActivities').value = atob(this.dataset.notes || '');
                document.getElementById('editTasks').value = atob(this.dataset.tasks || '');
                document.getElementById('editChallenges').value = atob(this.dataset.challenges || '');
                
                // Update form action URL
                document.getElementById('editForm').action = '/employee/daily-updates/' + this.dataset.id;
            });
        });

        // Handle delete button clicks
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const date = this.dataset.date;
                const id = this.dataset.id;
                
                // Display the date in the modal
                document.getElementById('deleteDateDisplay').textContent = 'Date: ' + date;
                
                // Update form action URL
                document.getElementById('deleteForm').action = '/employee/daily-updates/' + id;
            });
        });
    </script>
    <style>
        .update-card {
            transition: box-shadow 0.3s ease;
        }
        .update-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
    @stack('scripts')
</body>
</html>
