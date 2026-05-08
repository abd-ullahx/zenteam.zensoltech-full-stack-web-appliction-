@extends('layouts.employee')

@section('title', 'Manual Attendance Request')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Attendance Correction</h1>
            <p class="text-secondary small mb-0">Request manual adjustments for missed clock-in/out entries.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.manual-attendance') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                <i class="fas fa-history me-2"></i> Request History
            </a>
        </div>
    </div>

    <!-- Instruction Card -->
    <div class="card border-0 shadow-sm rounded-5 bg-white mb-4 overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <div class="card-body p-4 d-flex align-items-center gap-3">
            <div class="stat-icon bg-warning text-white shadow-sm flex-shrink-0" style="width: 50px; height: 50px;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <h6 class="fw-bold text-dark mb-1">Policy Reminder</h6>
                <p class="text-secondary small mb-0">Manual entries are subject to audit. Please ensure you provide accurate timings and a valid justification for the correction.</p>
            </div>
        </div>
    </div>

    <!-- Application Illustration Card -->
    <div class="card border-0 shadow-sm rounded-5 overflow-hidden bg-white mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card-body p-5 text-center">
            <div class="mb-4 position-relative d-inline-block">
                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 140px; height: 140px; border: 6px solid white;">
                    <i class="fas fa-fingerprint text-primary fs-1 animate__animated animate__pulse animate__infinite"></i>
                </div>
                <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-4 border-white d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
                    <i class="fas fa-plus text-white small"></i>
                </div>
            </div>

            <h4 class="fw-bold text-dark mb-2">New Correction Request</h4>
            <p class="text-secondary small mb-4 mx-auto" style="max-width: 400px;">
                Is your attendance log missing an entry? Use the form below to submit a formal correction request to HR.
            </p>

            <button class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm hover-lift" data-bs-toggle="modal" data-bs-target="#manualAttendanceModal">
                <i class="fas fa-calendar-check me-2"></i> Start Application
            </button>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="manualAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-light border-0 px-4 py-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary text-white" style="width: 40px; height: 40px;">
                        <i class="fas fa-edit small"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark">Correction Form</h5>
                        <p class="text-secondary extra-small mb-0 text-uppercase tracking-wider">Attendance Verification</p>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-xl-5">
                <form action="{{ route('employee.apply-manual-attendance.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Correction Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="far fa-calendar-alt text-primary"></i></span>
                            <input type="date" name="date" class="form-control bg-light border-0 rounded-end-3 py-2 px-3 @error('date') is-invalid @enderror" required>
                        </div>
                        @error('date') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Request Category <span class="text-danger">*</span></label>
                        <select name="attendance_type" class="form-select bg-light border-0 rounded-3 py-2 px-3 @error('attendance_type') is-invalid @enderror" required>
                            <option value="" disabled selected>Select category...</option>
                            <option value="missed_check_in">Missed Check-in</option>
                            <option value="missed_check_out">Missed Check-out</option>
                            <option value="missed_both">Missed Full Shift</option>
                        </select>
                        @error('attendance_type') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Check-In <span class="text-danger">*</span></label>
                            <input type="time" name="check_in_time" class="form-control bg-light border-0 rounded-3 py-2 px-3 @error('check_in_time') is-invalid @enderror" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Check-Out <span class="text-danger">*</span></label>
                            <input type="time" name="check_out_time" class="form-control bg-light border-0 rounded-3 py-2 px-3 @error('check_out_time') is-invalid @enderror" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Justification <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control bg-light border-0 rounded-4 py-3 px-3 @error('reason') is-invalid @enderror" rows="4" placeholder="Briefly explain why you couldn't use the biometric system..." required></textarea>
                    </div>

                    <div class="p-3 rounded-4 bg-danger bg-opacity-05 border border-danger border-opacity-10 mb-4">
                        <p class="extra-small text-danger mb-0">
                            <i class="fas fa-info-circle me-1"></i> Fraudulent entries will be flagged and reported to HR Management.
                        </p>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm hover-lift">Submit Correction</button>
                        <button type="button" class="btn btn-light rounded-pill py-2 fw-bold" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            new bootstrap.Modal(document.getElementById('manualAttendanceModal')).show();
        });
    @endif
</script>
@endpush

<style>
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .bg-danger-opacity-05 { background-color: rgba(239, 68, 68, 0.05); }
    .stat-icon { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
</style>
