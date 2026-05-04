<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Apply Leave | ZenTeams</title>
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
                <h1 class="h3 fw-semibold mb-1">Apply Leave</h1>
            </div>

            <!-- Information Alert -->
            <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-3 mb-4" style="background-color: #E8F4FD !important;">
                <div class="d-flex gap-2">
                    <i class="fas fa-info-circle text-primary mt-1"></i>
                    <div>
                        <strong class="text-primary d-block mb-1">Information</strong>
                        <small class="text-secondary">Please ensure all leave applications are submitted at least 3 days in advance. Emergency leaves require proper documentation. Your leave request will be reviewed by your supervisor and HR department.</small>
                    </div>
                </div>
            </div>

            <!-- Apply Leave Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5 text-center">
                    <div class="mb-4">
                        <img src="https://img.freepik.com/free-vector/appointment-booking-concept-illustration_114360-448.jpg" alt="Apply Leave" class="rounded-circle" style="width: 180px; height: 180px; object-fit: cover; background: #F0F4FF;">
                    </div>
                    <h4 class="fw-semibold mb-2">Submit Your Leave Application</h4>
                    <p class="text-secondary mb-4">Click the button below to fill out and submit your leave application form</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#leaveModal">
                        <i class="fas fa-paper-plane me-2"></i> Apply for Leave
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Leave Application Modal -->
    <div class="modal fade" id="leaveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold">Leave Application Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="leaveApplicationForm" method="POST" action="{{ route('employee.apply-leave.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Leave Type <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="leave_type_id" required>
                                <option value="" selected disabled>Select leave type</option>
                                @foreach($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType->id }}">{{ $leaveType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-medium">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" name="start_date" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium">End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" name="end_date" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Reason <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-sm" name="reason" rows="3" placeholder="Please provide a reason for your leave..." required maxlength="1000"></textarea>
                            <small class="text-muted">Maximum 1000 characters</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="leaveApplicationForm" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.querySelector('input[name="start_date"]');
            const endDateInput = document.querySelector('input[name="end_date"]');
            const leaveForm = document.getElementById('leaveApplicationForm');
            
            // Update end date min when start date changes
            startDateInput.addEventListener('change', function() {
                endDateInput.min = this.value;
                if (endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            });
            
            // Form validation before submit
            leaveForm.addEventListener('submit', function(e) {
                const startDate = new Date(startDateInput.value);
                const endDate = new Date(endDateInput.value);
                
                if (endDate < startDate) {
                    e.preventDefault();
                    showToast('End date must be after or equal to start date.', 'error');
                    return false;
                }
                
                // Prevent double submission
                const submitBtn = document.querySelector('button[type="submit"]');
                if (submitBtn.disabled) {
                    e.preventDefault();
                    return false;
                }
                
                // Show loading state on submit button
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
