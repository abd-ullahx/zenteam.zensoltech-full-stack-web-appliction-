@extends('layouts.employee')

@section('title', 'Complaint Details - ZenTeams')

@section('content')
<div class="container-lg py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Complaint Details</h4>
                    <a href="{{ route('employee.complaints.index') }}" class="btn btn-sm btn-light">Back</a>
                </div>
                
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Filed On</p>
                            <h6>{{ $complaint->created_at->format('M d, Y \a\t h:i A') }}</h6>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p class="text-muted small mb-1">Status</p>
                            <span class="badge 
                                {{ $complaint->status === 'pending' ? 'bg-warning' : '' }}
                                {{ $complaint->status === 'under_review' ? 'bg-info' : '' }}
                                {{ $complaint->status === 'resolved' ? 'bg-success' : '' }}
                                {{ $complaint->status === 'closed' ? 'bg-secondary' : '' }}
                                {{ $complaint->status === 'rejected' ? 'bg-danger' : '' }}
                            " style="font-size: 1.1rem;">
                                {{ ucfirst($complaint->status) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <p class="text-muted small mb-1">Type of Complaint</p>
                        <h6>{{ ucfirst(str_replace('_', ' ', $complaint->complaint_type)) }}</h6>
                    </div>

                    @if($complaint->respondent_id)
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Against</p>
                        <h6>{{ $complaint->respondent->name ?? 'N/A' }}</h6>
                    </div>
                    @endif

                    <div class="mb-4">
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

                    <hr>

                    <div class="mb-4">
                        <p class="text-muted small mb-1">Your Description</p>
                        <div class="alert alert-light border p-3">
                            {!! nl2br(e($complaint->description)) !!}
                        </div>
                    </div>

                    @if($complaint->evidence)
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Supporting Evidence</p>
                        <a href="{{ asset('storage/' . $complaint->evidence) }}" class="btn btn-sm btn-outline-secondary" download>
                            <i class="fas fa-download me-2"></i> Download File
                        </a>
                    </div>
                    @endif

                    @if($complaint->hr_response)
                    <hr>
                    <div class="mb-4">
                        <p class="text-muted small mb-1">HR Response</p>
                        <div class="alert alert-info border">
                            <strong>Assigned to:</strong> {{ $complaint->hrAssignedTo->name ?? 'N/A' }}<br>
                            <strong>Resolution Date:</strong> {{ $complaint->resolved_at ? $complaint->resolved_at->format('M d, Y') : 'Pending' }}<br><br>
                            {!! nl2br(e($complaint->hr_response)) !!}
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-spinner fa-spin me-2"></i>
                        Your complaint is being reviewed by HR. You will receive updates soon.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
