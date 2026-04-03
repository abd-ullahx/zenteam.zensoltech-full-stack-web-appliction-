<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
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
                        <h3 class="fw-bold mb-0" style="color: #7C3AED;">5</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #FEF3C7;">
                        <small class="d-block mb-1" style="color: #D97706;">Pending</small>
                        <h3 class="fw-bold mb-0" style="color: #D97706;">1</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #DBEAFE;">
                        <small class="d-block mb-1" style="color: #2563EB;">In Progress</small>
                        <h3 class="fw-bold mb-0" style="color: #2563EB;">3</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #D1FAE5;">
                        <small class="d-block mb-1" style="color: #059669;">Completed</small>
                        <h3 class="fw-bold mb-0" style="color: #059669;">1</h3>
                    </div>
                </div>
            </div>

            <!-- Task Cards -->
            <div class="row g-3">
                <!-- Task 1 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 task-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-tasks text-primary"></i>
                                </div>
                                <h5 class="fw-semibold mb-0">Complete Q1 Performance Review</h5>
                                <span class="badge rounded-pill px-2 py-1" style="background: #DBEAFE; color: #2563EB; font-size: 0.7rem;">In Progress</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#updateTaskModal" onclick="setTaskData('Complete Q1 Performance Review', 60, 'in-progress')">
                                Update Task
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">Review all team members' performance metrics and prepare comprehensive reports for Q1 2026.</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> Sarah Johnson - Project Manager</span>
                            <span><i class="far fa-clock me-1"></i> Due: Mar 31, 2026</span>
                            <span class="badge rounded-pill px-2 py-1" style="background: #FEE2E2; color: #DC2626; font-size: 0.7rem;">Priority: High</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary">Progress</small>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar" style="width: 60%; background: #2563EB;"></div>
                            </div>
                            <small class="fw-medium" style="color: #2563EB;">60%</small>
                        </div>
                    </div>
                </div>

                <!-- Task 2 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 task-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-file-alt text-primary"></i>
                                </div>
                                <h5 class="fw-semibold mb-0">Update Project Documentation</h5>
                                <span class="badge rounded-pill px-2 py-1" style="background: #DBEAFE; color: #2563EB; font-size: 0.7rem;">In Progress</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#updateTaskModal" onclick="setTaskData('Update Project Documentation', 30, 'in-progress')">
                                Update Task
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">Update all technical documentation for the Employee Management System including API docs and user guides.</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> Michael Chen - Project Manager</span>
                            <span><i class="far fa-clock me-1"></i> Due: Apr 5, 2026</span>
                            <span class="badge rounded-pill px-2 py-1" style="background: #FEF3C7; color: #D97706; font-size: 0.7rem;">Priority: Medium</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary">Progress</small>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar" style="width: 30%; background: #F59E0B;"></div>
                            </div>
                            <small class="fw-medium" style="color: #F59E0B;">30%</small>
                        </div>
                    </div>
                </div>

                <!-- Task 3 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 task-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #ECFDF5;">
                                    <i class="fas fa-code text-success"></i>
                                </div>
                                <h5 class="fw-semibold mb-0">Code Review - Authentication Module</h5>
                                <span class="badge rounded-pill px-2 py-1" style="background: #D1FAE5; color: #059669; font-size: 0.7rem;">Completed</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#updateTaskModal" onclick="setTaskData('Code Review - Authentication Module', 100, 'completed')">
                                Update Task
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">Review the new authentication module implementation and provide feedback on security measures.</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> Sarah Johnson - Project Manager</span>
                            <span><i class="far fa-clock me-1"></i> Due: Mar 18, 2026</span>
                            <span class="badge rounded-pill px-2 py-1" style="background: #FEE2E2; color: #DC2626; font-size: 0.7rem;">Priority: High</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary">Progress</small>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar" style="width: 100%; background: #10B981;"></div>
                            </div>
                            <small class="fw-medium" style="color: #10B981;">100%</small>
                        </div>
                    </div>
                </div>

                <!-- Task 4 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 task-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #FEF3C7;">
                                    <i class="fas fa-database text-warning"></i>
                                </div>
                                <h5 class="fw-semibold mb-0">Database Migration Planning</h5>
                                <span class="badge rounded-pill px-2 py-1" style="background: #FEF3C7; color: #D97706; font-size: 0.7rem;">Pending</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#updateTaskModal" onclick="setTaskData('Database Migration Planning', 0, 'pending')">
                                Update Task
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">Plan and document the database migration strategy for moving to the new cloud infrastructure.</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> Robert Williams - Project Manager</span>
                            <span><i class="far fa-clock me-1"></i> Due: Apr 10, 2026</span>
                            <span class="badge rounded-pill px-2 py-1" style="background: #FEF3C7; color: #D97706; font-size: 0.7rem;">Priority: Medium</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary">Progress</small>
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar" style="width: 0%; background: #9CA3AF;"></div>
                            </div>
                            <small class="fw-medium" style="color: #9CA3AF;">0%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Update Task Modal -->
    <div class="modal fade" id="updateTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Update Task Progress</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Task</label>
                        <p class="fw-semibold mb-0" id="modalTaskName">Complete Q1 Performance Review</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Status</label>
                        <select class="form-select" id="modalStatus">
                            <option value="pending">Pending</option>
                            <option value="in-progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Progress: <span id="progressValue">60%</span></label>
                        <input type="range" class="form-range" id="progressSlider" min="0" max="100" value="60">
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Update Notes</label>
                        <textarea class="form-control" id="updateNotes" rows="4" placeholder="Enter your progress notes or comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveTaskUpdate()">Save Update</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setTaskData(taskName, progress, status) {
            document.getElementById('modalTaskName').textContent = taskName;
            document.getElementById('progressSlider').value = progress;
            document.getElementById('progressValue').textContent = progress + '%';
            document.getElementById('modalStatus').value = status;
            document.getElementById('updateNotes').value = '';
        }

        document.getElementById('progressSlider').addEventListener('input', function() {
            document.getElementById('progressValue').textContent = this.value + '%';
        });

        function saveTaskUpdate() {
            const progress = document.getElementById('progressSlider').value;
            const status = document.getElementById('modalStatus').value;
            const notes = document.getElementById('updateNotes').value;
            
            // Here you would typically send data to server
            console.log('Task updated:', { progress, status, notes });
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('updateTaskModal'));
            modal.hide();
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
</body>
</html>
