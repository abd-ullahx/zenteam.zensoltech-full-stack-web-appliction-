<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Mark Attendance</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="fs-2 fw-bold text-dark mb-1">Mark Attendance</h1>
                <p class="text-muted mb-0">Record attendance for your team members</p>
            </div>

            <div class="row">
                <!-- Mark Attendance Form -->
                <div class="col-md-6 col-lg-5">
                    <div class="card border-0 shadow">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Mark Attendance</h5>

                            <form id="attendanceForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Select Employee</label>
                                    <select name="user_id" class="form-select" required>
                                        <option value="">Choose employee...</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}">
                                                {{ $employee->name }} - {{ $employee->employeeProfile?->department ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Check In</label>
                                        <input type="time" name="check_in" class="form-control">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Check Out</label>
                                        <input type="time" name="check_out" class="form-control">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="present">Present</option>
                                        <option value="late">Late</option>
                                        <option value="absent">Absent</option>
                                        <option value="half_day">Half Day</option>
                                        <option value="leave">Leave</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Notes (Optional)</label>
                                    <textarea name="notes" rows="3" class="form-control" placeholder="Add any notes about this attendance record..."></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-check me-2"></i>Mark Attendance
                                    </button>
                                    <a href="{{ route('manager.attendance.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Recent Attendance -->
                <div class="col-md-6 col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0">Today's Attendance</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light text-muted text-uppercase small">
                                        <tr>
                                            <th class="py-3 px-4">Employee</th>
                                            <th class="py-3 px-4">Check In</th>
                                            <th class="py-3 px-4">Check Out</th>
                                            <th class="py-3 px-4">Status</th>
                                            <th class="py-3 px-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="todayAttendance">
                                        <!-- Will be populated via AJAX -->
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load today's attendance
        function loadTodayAttendance() {
            fetch('/project_manager/attendance?start_date={{ now()->format("Y-m-d") }}&end_date={{ now()->format("Y-m-d") }}')
                .then(response => response.text())
                .then(html => {
                    // Extract table data from the response (this is a simplified approach)
                    // In production, you'd want a dedicated API endpoint
                    console.log('Attendance data loaded');
                })
                .catch(error => console.error('Error:', error));
        }

        // Handle form submission
        document.getElementById('attendanceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Marking...';
            
            fetch('/project_manager/attendance/store', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    
                    this.parentElement.insertBefore(alertDiv, this);
                    this.reset();
                    
                    // Reload today's attendance
                    setTimeout(() => loadTodayAttendance(), 1000);
                    
                    // Remove alert after 5 seconds
                    setTimeout(() => alertDiv.remove(), 5000);
                } else {
                    // Show error message
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <i class="fas fa-exclamation-circle me-2"></i>${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    
                    this.parentElement.insertBefore(alertDiv, this);
                    
                    // Remove alert after 5 seconds
                    setTimeout(() => alertDiv.remove(), 5000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>An error occurred. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                this.parentElement.insertBefore(alertDiv, this);
                
                // Remove alert after 5 seconds
                setTimeout(() => alertDiv.remove(), 5000);
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });

        // Load attendance on page load
        document.addEventListener('DOMContentLoaded', loadTodayAttendance);
    </script>
</body>
</html>