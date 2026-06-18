@extends('layouts.employee')

@section('title', 'File a Complaint - ZenTeams')

@section('content')
<div class="container-lg py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i> File a Complaint</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('employee.complaints.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Complaint Type *</label>
                            <select class="form-select @error('complaint_type') is-invalid @enderror" name="complaint_type" required>
                                <option value="">-- Select Type --</option>
                                <option value="salary">💰 Salary Issues</option>
                                <option value="attendance">🕐 Attendance Issues</option>
                                <option value="behavior">👤 Inappropriate Behavior</option>
                                <option value="harassment">🚨 Harassment</option>
                                <option value="workload">📊 Excessive Workload</option>
                                <option value="management">👔 Management Issues</option>
                                <option value="other">❓ Other</option>
                            </select>
                            @error('complaint_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Against Whom? (Optional)</label>
                            <select class="form-select @error('respondent_id') is-invalid @enderror" name="respondent_id">
                                <option value="">-- Select Person --</option>
                                @foreach($managers as $manager)
                                <option value="{{ $manager->id }}">{{ $manager->name }} (Manager)</option>
                                @endforeach
                                @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }} (Employee)</option>
                                @endforeach
                            </select>
                            @error('respondent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Priority Level *</label>
                            <div class="d-flex gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="priority1" name="priority" value="1" required checked>
                                    <label class="form-check-label" for="priority1">
                                        🟢 Low
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="priority2" name="priority" value="2" required>
                                    <label class="form-check-label" for="priority2">
                                        🟡 Medium
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="priority3" name="priority" value="3" required>
                                    <label class="form-check-label" for="priority3">
                                        🔴 High
                                    </label>
                                </div>
                            </div>
                            @error('priority')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description of Complaint *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      name="description" rows="6" placeholder="Please describe your complaint in detail..."
                                      required minlength="20" maxlength="2000">{{ old('description') }}</textarea>
                            <small class="text-muted">Minimum 20 characters, maximum 2000</small>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Supporting Evidence (Optional)</label>
                            <input type="file" class="form-control @error('evidence') is-invalid @enderror" 
                                   name="evidence" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                            <small class="text-muted">Max file size: 5MB (PDF, DOC, DOCX, JPG, PNG)</small>
                            @error('evidence')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Confidentiality:</strong> Your complaint will be reviewed by HR and kept confidential. You will receive updates as the investigation progresses.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i> Submit Complaint
                            </button>
                            <a href="{{ route('employee.complaints.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
