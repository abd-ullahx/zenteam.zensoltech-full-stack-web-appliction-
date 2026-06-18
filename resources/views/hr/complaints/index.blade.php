@extends('layouts.hr')

@section('title', 'Complaints Management - ZenTeams')

@section('content')
<div class="container-lg py-4">
    <h1 class="h3 fw-bold mb-4">Complaints Management</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('hr.complaints.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Priority</label>
                    <select class="form-select" name="priority">
                        <option value="">All Priorities</option>
                        <option value="1" {{ request('priority') === '1' ? 'selected' : '' }}>🟢 Low</option>
                        <option value="2" {{ request('priority') === '2' ? 'selected' : '' }}>🟡 Medium</option>
                        <option value="3" {{ request('priority') === '3' ? 'selected' : '' }}>🔴 High</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Filed By</label>
                    <select class="form-select" name="complainant_role">
                        <option value="">All Users</option>
                        <option value="employee" {{ request('complainant_role') === 'employee' ? 'selected' : '' }}>Employees</option>
                        <option value="manager" {{ request('complainant_role') === 'manager' ? 'selected' : '' }}>Managers</option>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('hr.complaints.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if($complaints->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Filed By</th>
                    <th>Type</th>
                    <th>Against</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Assigned To</th>
                    <th>Filed On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($complaints as $complaint)
                <tr>
                    <td>
                        {{ $complaint->complainant->name ?? 'N/A' }}<br>
                        <small class="text-muted">({{ ucfirst($complaint->complainant_role) }})</small>
                    </td>
                    <td><span class="badge bg-info">{{ ucfirst($complaint->complaint_type) }}</span></td>
                    <td>{{ $complaint->respondent->name ?? '-' }}</td>
                    <td>
                        <span class="badge 
                            {{ $complaint->status === 'pending' ? 'bg-warning' : '' }}
                            {{ $complaint->status === 'under_review' ? 'bg-info' : '' }}
                            {{ $complaint->status === 'resolved' ? 'bg-success' : '' }}
                            {{ $complaint->status === 'closed' ? 'bg-secondary' : '' }}
                        ">
                            {{ ucfirst($complaint->status) }}
                        </span>
                    </td>
                    <td>
                        @if($complaint->priority == 3)
                            🔴 High
                        @elseif($complaint->priority == 2)
                            🟡 Medium
                        @else
                            🟢 Low
                        @endif
                    </td>
                    <td>{{ $complaint->hrAssignedTo->name ?? 'Unassigned' }}</td>
                    <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('hr.complaints.show', $complaint->id) }}" class="btn btn-sm btn-outline-primary">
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
        <i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i>
        <p class="mb-0">No complaints found.</p>
    </div>
    @endif
</div>
@endsection
