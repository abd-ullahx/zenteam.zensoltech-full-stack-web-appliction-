@extends('layouts.employee')

@section('title', 'My Complaints - ZenTeams')

@section('content')
<div class="container-lg py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="h3 fw-bold mb-0">My Complaints</h1>
            <a href="{{ route('employee.complaints.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> File New Complaint
            </a>
        </div>
    </div>

    @if($complaints->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Filed On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($complaints as $complaint)
                <tr>
                    <td><span class="badge bg-info">{{ ucfirst($complaint->complaint_type) }}</span></td>
                    <td>{{ Str::limit($complaint->description, 50) }}</td>
                    <td>
                        <span class="badge 
                            {{ $complaint->status === 'pending' ? 'bg-warning' : '' }}
                            {{ $complaint->status === 'under_review' ? 'bg-info' : '' }}
                            {{ $complaint->status === 'resolved' ? 'bg-success' : '' }}
                            {{ $complaint->status === 'closed' ? 'bg-secondary' : '' }}
                            {{ $complaint->status === 'rejected' ? 'bg-danger' : '' }}
                        ">
                            {{ ucfirst($complaint->status) }}
                        </span>
                    </td>
                    <td>
                        @if($complaint->priority == 3)
                            <span class="badge bg-danger">🔴 High</span>
                        @elseif($complaint->priority == 2)
                            <span class="badge bg-warning">🟡 Medium</span>
                        @else
                            <span class="badge bg-success">🟢 Low</span>
                        @endif
                    </td>
                    <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('employee.complaints.show', $complaint->id) }}" class="btn btn-sm btn-outline-primary">
                            View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $complaints->links() }}
    </div>
    @else
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
        <p class="mb-0">No complaints filed yet.</p>
    </div>
    @endif
</div>
@endsection
