@extends('layouts.hr')

@section('title', 'Complaint Review - ZenTeams')

@section('content')
<div class="container-lg py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Complaint Details</h4>
                    <a href="{{ route('hr.complaints.index') }}" class="btn btn-sm btn-light">Back</a>
                </div>
                
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Filed By</p>
                            <h6>{{ $complaint->complainant->name }} ({{ ucfirst($complaint->complainant_role) }})</h6>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p class="text-muted small mb-1">Status</p>
                            <span class="badge 
                                {{ $complaint->status === 'pending' ? 'bg-warning' : '' }}
                                {{ $complaint->status === 'under_review' ? 'bg-info' : '' }}
                                {{ $complaint->status === 'resolved' ? 'bg-success' : '' }}
                            " style="font-size: 1.1rem;">
                                {{ ucfirst($complaint->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Complaint Type</p>
                            <h6>{{ ucfirst(str_replace('_', ' ', $complaint->complaint_type)) }}</h6>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Priority</p>
                            <h6>
                                @if($complaint->priority == 3)
                                    <span class="badge bg-danger">🔴 High</span>
                                @elseif($complaint->priority == 2)
                                    <span class="badge bg-warning">🟡 Medium</span>
                                @else
                                    <span class="badge bg-success">🟢 Low</span>
                                @endif
                            </h6>
                        </div>
                    </div>

                    @if($complaint->respondent_id)
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Against</p>
                        <h6>{{ $complaint->respondent->name ?? 'N/A' }}</h6>
                    </div>
                    @endif

                    <hr>

                    <div class="mb-4">
                        <p class="text-muted small mb-1">Complaint Description</p>
                        <div class="alert alert-light border p-3">
                            {!! nl2br(e($complaint->description)) !!}
                        </div>
                    </div>

                    @if($complaint->evidence)
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Supporting Evidence</p>
                        <a href="{{ route('hr.complaints.download', $complaint->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                            <i class="fas fa-download me-2"></i> View / Download File
                        </a>
                    </div>
                    @endif

                    <hr>

                    @if($complaint->hr_response)
                    <div class="alert alert-success border">
                        <strong>Resolution Status:</strong> {{ ucfirst($complaint->status) }}<br>
                        <strong>Resolved On:</strong> {{ $complaint->resolved_at->format('M d, Y') }}<br><br>
                        <strong>Response:</strong><br>
                        {!! nl2br(e($complaint->hr_response)) !!}
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This complaint has not been reviewed yet.
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if($complaint->status !== 'resolved' && $complaint->status !== 'closed')
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Assign to Staff</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.complaints.assign', $complaint->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Assign to HR Staff</label>
                            <select class="form-select form-select-sm @error('hr_assigned_to') is-invalid @enderror" name="hr_assigned_to" required>
                                <option value="">-- Select Staff --</option>
                                @foreach($staff as $person)
                                    <option value="{{ $person->id }}" {{ $complaint->hr_assigned_to == $person->id ? 'selected' : '' }}>
                                        {{ $person->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hr_assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-sm btn-info w-100">Assign</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Send Response</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.complaints.respond', $complaint->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Your Response</label>
                            <textarea class="form-control form-control-sm @error('hr_response') is-invalid @enderror" 
                                      name="hr_response" rows="5" placeholder="Type your response..." 
                                      required minlength="20" maxlength="2000">{{ old('hr_response') }}</textarea>
                            @error('hr_response')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Resolution Status</label>
                            <select class="form-select form-select-sm @error('status') is-invalid @enderror" name="status" required>
                                <option value="">-- Select Status --</option>
                                <option value="resolved">✅ Resolved</option>
                                <option value="closed">🔒 Closed</option>
                                <option value="rejected">❌ Rejected</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-sm btn-success w-100">Send Response</button>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <p class="mb-0"><strong>This complaint has been resolved.</strong></p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
