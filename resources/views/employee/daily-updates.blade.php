<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Updates | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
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

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3" style="background: #DBEAFE;">
                        <small class="d-block mb-1" style="color: #2563EB;">Total Updates</small>
                        <h3 class="fw-bold mb-0" style="color: #2563EB;">{{ $dailyUpdateStats['total_updates'] }}</h3>
                        <small class="text-secondary">Last 30 days</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3" style="background: #F3E8FF;">
                        <small class="d-block mb-1" style="color: #7C3AED;">Total Hours</small>
                        <h3 class="fw-bold mb-0" style="color: #7C3AED;">{{ $dailyUpdateStats['total_hours'] }}</h3>
                        <small class="text-secondary">Hours logged</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3" style="background: #D1FAE5;">
                        <small class="d-block mb-1" style="color: #059669;">Avg Hours/Day</small>
                        <h3 class="fw-bold mb-0" style="color: #059669;">{{ $dailyUpdateStats['avg_hours_per_day'] }}</h3>
                        <small class="text-secondary">Average productivity</small>
                    </div>
                </div>
            </div>

            <!-- Daily Update Cards -->
            <div class="row g-3">
                <!-- Update 1 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 update-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="fw-semibold mb-0">Friday, March 27, 2026</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: #DBEAFE; color: #2563EB; font-size: 0.7rem;">8 hours</span>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDailyUpdateModal" onclick="setEditData('Friday, March 27, 2026', '8', 'Worked on performance review documentation. Conducted team meetings and reviewed code changes for the authentication module.', 'Performance review docs 60% complete, Code review completed', 'None')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteUpdate(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Activities:</h6>
                                <p class="text-secondary small mb-0">Worked on performance review documentation. Conducted team meetings and reviewed code changes for the authentication module.</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Tasks Completed:</h6>
                                <p class="text-secondary small mb-0">Performance review docs 60% complete, Code review completed</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Challenges:</h6>
                                <p class="text-secondary small mb-0">None</p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-secondary">Submitted: Mar 27, 2026 5:30 PM</small>
                        </div>
                    </div>
                </div>

                <!-- Update 2 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 update-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="fw-semibold mb-0">Thursday, March 26, 2026</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: #DBEAFE; color: #2563EB; font-size: 0.7rem;">7.5 hours</span>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDailyUpdateModal" onclick="setEditData('Thursday, March 26, 2026', '7.5', 'Attended project planning meeting. Updated project documentation and fixed bugs in the leave management system.', 'Documentation updated, 3 bugs fixed', 'Required additional information for documentation sections')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteUpdate(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Activities:</h6>
                                <p class="text-secondary small mb-0">Attended project planning meeting. Updated project documentation and fixed bugs in the leave management system.</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Tasks Completed:</h6>
                                <p class="text-secondary small mb-0">Documentation updated, 3 bugs fixed</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Challenges:</h6>
                                <p class="text-secondary small mb-0">Required additional information for documentation sections</p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-secondary">Submitted: Mar 26, 2026 6:00 PM</small>
                        </div>
                    </div>
                </div>

                <!-- Update 3 -->
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 update-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="fw-semibold mb-0">Wednesday, March 25, 2026</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: #DBEAFE; color: #2563EB; font-size: 0.7rem;">8 hours</span>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDailyUpdateModal" onclick="setEditData('Wednesday, March 25, 2026', '8', 'Database optimization work. Improved query performance and conducted load testing.', 'Query optimization completed, Load testing report submitted', 'Initial load test showed performance issues, resolved after optimization')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteUpdate(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Activities:</h6>
                                <p class="text-secondary small mb-0">Database optimization work. Improved query performance and conducted load testing.</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Tasks Completed:</h6>
                                <p class="text-secondary small mb-0">Query optimization completed, Load testing report submitted</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold small mb-2" style="color: #2563EB;">Challenges:</h6>
                                <p class="text-secondary small mb-0">Initial load test showed performance issues, resolved after optimization</p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-secondary">Submitted: Mar 25, 2026 5:45 PM</small>
                        </div>
                    </div>
                </div>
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
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="addDate" value="2026-03-25">
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Hours Worked <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="addHours" value="8" min="0" max="24" step="0.5">
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Activities <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="addActivities" rows="3" placeholder="Describe your activities today..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Tasks Completed <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="addTasks" rows="2" placeholder="List completed tasks..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Challenges / Blockers</label>
                        <textarea class="form-control" id="addChallenges" rows="2" placeholder="Any challenges faced..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveDailyUpdate()">Save Update</button>
                </div>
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
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="editDate">
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Hours Worked <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="editHours" min="0" max="24" step="0.5">
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Activities <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="editActivities" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Tasks Completed <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="editTasks" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small mb-1">Challenges / Blockers</label>
                        <textarea class="form-control" id="editChallenges" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveEditUpdate()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setEditData(date, hours, activities, tasks, challenges) {
            document.getElementById('editDate').value = formatDateForInput(date);
            document.getElementById('editHours').value = hours;
            document.getElementById('editActivities').value = activities;
            document.getElementById('editTasks').value = tasks;
            document.getElementById('editChallenges').value = challenges;
        }

        function formatDateForInput(dateStr) {
            const dateMap = {
                'Friday, March 27, 2026': '2026-03-27',
                'Thursday, March 26, 2026': '2026-03-26',
                'Wednesday, March 25, 2026': '2026-03-25'
            };
            return dateMap[dateStr] || '2026-03-25';
        }

        function saveDailyUpdate() {
            const date = document.getElementById('addDate').value;
            const hours = document.getElementById('addHours').value;
            const activities = document.getElementById('addActivities').value;
            const tasks = document.getElementById('addTasks').value;
            const challenges = document.getElementById('addChallenges').value;
            
            if (!date || !hours || !activities || !tasks) {
                alert('Please fill in all required fields');
                return;
            }
            
            console.log('Daily update saved:', { date, hours, activities, tasks, challenges });
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('addDailyUpdateModal'));
            modal.hide();
            
            document.getElementById('addDate').value = '';
            document.getElementById('addHours').value = '';
            document.getElementById('addActivities').value = '';
            document.getElementById('addTasks').value = '';
            document.getElementById('addChallenges').value = '';
        }

        function saveEditUpdate() {
            const date = document.getElementById('editDate').value;
            const hours = document.getElementById('editHours').value;
            const activities = document.getElementById('editActivities').value;
            const tasks = document.getElementById('editTasks').value;
            const challenges = document.getElementById('editChallenges').value;
            
            console.log('Daily update edited:', { date, hours, activities, tasks, challenges });
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('editDailyUpdateModal'));
            modal.hide();
        }

        function deleteUpdate(btn) {
            if (confirm('Are you sure you want to delete this update?')) {
                btn.closest('.col-12').remove();
            }
        }
    </script>
    <style>
        .update-card {
            transition: box-shadow 0.3s ease;
        }
        .update-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
</body>
</html>
