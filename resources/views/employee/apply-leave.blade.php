@extends('layouts.employee')

@section('title', 'Apply Leave')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="mb-4 animate__animated animate__fadeInLeft">
        <h1 class="h3 fw-bold mb-1 text-dark">Apply Leave</h1>
        <p class="text-secondary small">Request time off and manage your leave applications.</p>
    </div>

    <!-- Important Information Alert -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s; background: rgba(79, 70, 229, 0.05);">
        <div class="card-body p-3 d-flex align-items-start gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <strong class="text-primary d-block mb-1">Leave Policy Guidelines</strong>
                <p class="text-secondary small mb-0">Please submit your leave requests at least 3 days in advance. Emergency leaves require immediate notification to your supervisor. All requests are subject to approval by HR and management.</p>
            </div>
        </div>
    </div>

    <!-- Main Application Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card-body p-5 text-center">
            <!-- Illustration/Image -->
            <div class="mb-4">
                <div class="bg-primary bg-opacity-10 rounded-circle mx-auto d-flex align-items-center justify-content-center shadow-sm" style="width: 140px; height: 140px; border: 4px solid white;">
                    <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=200&h=200&fit=crop" alt="Apply Leave" class="rounded-circle shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>

            <!-- Title and Description -->
            <h4 class="fw-bold text-dark mb-2">Submit Your Leave Application</h4>
            <p class="text-secondary small mb-4">Click the button below to open the application form.<br>Make sure to specify the leave type and duration correctly.</p>

            <!-- Apply Button -->
            <button class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm hover-lift transition-all" data-bs-toggle="modal" data-bs-target="#leaveModal">
                <i class="fas fa-paper-plane me-2"></i>Apply for Leave
            </button>
        </div>
    </div>
</div>

<!-- Leave Application Modal -->
<div class="modal fade" id="leaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold text-dark">Leave Application Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="leaveApplicationForm" method="POST" action="{{ route('employee.apply-leave.store') }}">
                    @csrf
                    
                    <!-- Leave Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Leave Type <span class="text-danger">*</span></label>
                        <select class="form-select rounded-3 @error('leave_type_id') is-invalid @enderror" name="leave_type_id" required shadow-none>
                            <option value="" selected disabled>Select leave type</option>
                            @foreach($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->id }}" {{ old('leave_type_id') == $leaveType->id ? 'selected' : '' }}>{{ $leaveType->name }}</option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dates Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Start Date <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="far fa-calendar-alt text-secondary"></i></span>
                                <input type="date" class="form-control rounded-end-3 border-start-0 @error('start_date') is-invalid @enderror" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}">
                            </div>
                            @error('start_date')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">End Date <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="far fa-calendar-check text-secondary"></i></span>
                                <input type="date" class="form-control rounded-end-3 border-start-0 @error('end_date') is-invalid @enderror" name="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}">
                            </div>
                            @error('end_date')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Reason -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Reason for Leave <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3 @error('reason') is-invalid @enderror" name="reason" rows="4" placeholder="Briefly explain the reason for your leave request..." required maxlength="1000">{{ old('reason') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted" id="charCount">0/1000 characters</small>
                            @error('reason')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-pill w-50 fw-bold py-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill w-50 fw-bold py-2 shadow-sm" id="submitBtn">
                            <i class="fas fa-paper-plane me-2"></i>Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDateInput = document.querySelector('input[name="start_date"]');
        const endDateInput = document.querySelector('input[name="end_date"]');
        const reasonTextarea = document.querySelector('textarea[name="reason"]');
        const charCount = document.getElementById('charCount');
        const leaveForm = document.getElementById('leaveApplicationForm');
        const submitBtn = document.getElementById('submitBtn');

        // Character count for reason
        if (reasonTextarea) {
            reasonTextarea.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length}/1000 characters`;
                if (length > 1000) {
                    charCount.classList.add('text-danger');
                } else {
                    charCount.classList.remove('text-danger');
                }
            });
        }
        
        // Update end date min when start date changes
        if (startDateInput && endDateInput) {
            startDateInput.addEventListener('change', function() {
                endDateInput.min = this.value;
                if (endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            });
        }
        
        // Form validation and loading state
        if (leaveForm) {
            leaveForm.addEventListener('submit', function(e) {
                const startDate = new Date(startDateInput.value);
                const endDate = new Date(endDateInput.value);
                
                if (endDate < startDate) {
                    e.preventDefault();
                    alert('End date must be after or equal to start date.');
                    return false;
                }
                
                // Prevent double submission
                if (submitBtn.disabled) {
                    e.preventDefault();
                    return false;
                }
                
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            });
        }

        // Show modal if there are validation errors
        @if($errors->any())
            var myModal = new bootstrap.Modal(document.getElementById('leaveModal'));
            myModal.show();
        @endif
    });
</script>
@endpush

<style>
    .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
    .form-control:focus, .form-select:focus { border-color: #4F46E5; box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.1); }
</style>
