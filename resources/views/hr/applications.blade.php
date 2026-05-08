@extends('layouts.hr')

@section('title', 'Candidate Management — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Candidate Management</h2>
            <p class="page-subtitle">Manage and track all job applicants</p>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-3">
            <form action="{{ route('hr.applications') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by name, email or position..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Status</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>New</option>
                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="shortlisted" {{ request('status') == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="interview_scheduled" {{ request('status') == 'interview_scheduled' ? 'selected' : '' }}>Interview</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="date_filter" class="form-select" onchange="this.form.submit()">
                        <option value="">All Time</option>
                        <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Applied Today</option>
                        <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week</option>
                        <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month</option>
                    </select>
                </div>
                <div class="col-12 col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-users"></i></div>
                <div class="stat-value-hr">{{ $stats['total'] ?? 0 }}</div>
                <div class="stat-label-hr">Total Candidates</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-green"><i class="fas fa-user-check"></i></div>
                <div class="stat-value-hr">{{ $stats['shortlisted'] ?? 0 }}</div>
                <div class="stat-label-hr">Shortlisted</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-purple"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-value-hr">{{ $stats['interview'] ?? 0 }}</div>
                <div class="stat-label-hr">In Interview</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-orange"><i class="fas fa-hourglass-half"></i></div>
                <div class="stat-value-hr">{{ $stats['under_review'] ?? 0 }}</div>
                <div class="stat-label-hr">Under Review</div>
            </div>
        </div>
    </div>

    <!-- Candidates Table -->
    <div class="card border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Candidate</th>
                            <th>Position</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $index => $application)
                            @php
                                $candidate = $application->candidate;
                                $job = $application->jobPosition;
                                $nameParts = explode(' ', $candidate->name ?? 'N A');
                                $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                                $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1'];
                                $color = $colors[$index % count($colors)];
                            @endphp
                            <tr onclick="window.location.href='{{ route('hr.applications.show', $application->id) }}'" style="cursor: pointer;">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 40px; height: 40px; background: {{ $color }}; font-weight: 600; font-size: 14px;">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $candidate->name }}</h6>
                                            <small class="text-muted">{{ $candidate->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $job->title ?? 'N/A' }}</td>
                                <td>{{ $candidate->phone ?? 'N/A' }}</td>
                                <td>{{ Str::limit($candidate->candidateProfile?->current_address ?? 'N/A', 30) }}</td>
                                <td>{{ $application->applied_at?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-{{ $application->status == 'rejected' ? 'danger' : ($application->status == 'shortlisted' ? 'success' : ($application->status == 'interview_scheduled' ? 'purple' : 'info')) }}" style="font-weight: 500; font-size: 11px; padding: 6px 12px; text-transform: capitalize;">
                                        {{ str_replace('_', ' ', $application->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('hr.applications.show', $application->id) }}" class="btn btn-sm btn-light border" title="View Details"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-users text-muted fa-3x mb-3"></i>
                                        <h5 class="text-muted">No applications found</h5>
                                        <p class="text-secondary">Try adjusting your filters or search criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($applications->hasPages())
            <div class="card-footer bg-white border-top-0 py-3">
                {{ $applications->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .bg-purple { background-color: #8b5cf6 !important; }
    .table-hover tbody tr:hover { background-color: #f8fafc; }
</style>
@endpush
