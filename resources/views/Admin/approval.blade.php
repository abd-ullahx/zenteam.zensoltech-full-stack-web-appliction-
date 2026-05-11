<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Zen Teams | Approvals</title>
    <style>
        .nav-tabs .nav-link {
            color: #64748b;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 1rem 1.5rem;
            transition: all 0.2s;
        }
        .nav-tabs .nav-link:hover {
            color: #317764;
            border-bottom-color: rgba(49, 119, 100, 0.3);
        }
        .nav-tabs .nav-link.active {
            color: #317764;
            background: transparent;
            border-bottom: 2px solid #317764;
        }
    </style>
</head>
<body class="bg-dashboard-premium">
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header & Search -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 animate__animated animate__fadeInDown">
                <div class="mb-3 mb-md-0">
                    <h1 class="h3 fw-bold text-dark mb-1">Approvals</h1>
                    <p class="text-secondary mb-0">Review and manage employee requests</p>
                </div>
                <form action="{{ route('admin.approval') }}" method="GET" class="d-flex shadow-sm rounded-pill" style="max-width: 400px; width: 100%;">
                    <div class="input-group input-group-premium bg-white rounded-pill overflow-hidden">
                        <span class="input-group-text bg-transparent border-0 pe-1"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-0 ps-2 shadow-none" placeholder="Search by name..." value="{{ request('search') }}">
                        <button class="btn btn-primary px-4 fw-bold" type="submit">Search</button>
                    </div>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeIn">
                <div class="card-header bg-white border-bottom px-0 pt-0 pb-0 rounded-top-4">
                    <ul class="nav nav-tabs border-bottom-0 px-4" id="approvalTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold" id="pending-leave-tab" data-bs-toggle="tab" data-bs-target="#pending-leave" type="button" role="tab">
                                Pending Leaves <span class="badge bg-danger ms-1 rounded-pill">{{ $leaveRequests->total() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="pending-att-tab" data-bs-toggle="tab" data-bs-target="#pending-att" type="button" role="tab">
                                Pending Attendances <span class="badge bg-warning text-dark ms-1 rounded-pill">{{ $attendanceCorrections->total() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="history-leave-tab" data-bs-toggle="tab" data-bs-target="#history-leave" type="button" role="tab">
                                Leave Records
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="history-att-tab" data-bs-toggle="tab" data-bs-target="#history-att" type="button" role="tab">
                                Attendance Records
                            </button>
                        </li>
                    </ul>
                </div>
                
                <div class="card-body p-0">
                    <div class="tab-content" id="approvalTabsContent">
                        
                        <!-- Pending Leaves Tab -->
                        <div class="tab-pane fade show active" id="pending-leave" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-premium mb-0 align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Employee</th>
                                            <th>Type & Reason</th>
                                            <th>Date</th>
                                            <th class="pe-4 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($leaveRequests as $leave)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $leave->user->name ?? 'Unknown' }}</div>
                                                <div class="text-secondary small">Submitted: {{ $leave->created_at->format('M d, Y') }}</div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary mb-1">{{ $leave->leaveType->name ?? 'Leave' }}</span>
                                                <div class="small text-secondary text-truncate" style="max-width: 250px;" title="{{ $leave->reason }}">{{ $leave->reason }}</div>
                                            </td>
                                            <td>
                                                <div class="small text-dark fw-semibold">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}</div>
                                            </td>
                                            <td class="pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <form method="POST" action="{{ route('admin.approval.leave.approve', $leave->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm rounded-circle shadow-sm" style="width: 32px; height: 32px;" title="Approve" onclick="return confirm('Approve this leave request?')"><i class="fas fa-check"></i></button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.approval.leave.reject', $leave->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm rounded-circle shadow-sm" style="width: 32px; height: 32px;" title="Reject" onclick="return confirm('Reject this leave request?')"><i class="fas fa-times"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="4" class="text-center py-5 text-muted">No pending leave requests found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top bg-white rounded-bottom-4">
                                {{ $leaveRequests->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                        <!-- Pending Attendances Tab -->
                        <div class="tab-pane fade" id="pending-att" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-premium mb-0 align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Employee</th>
                                            <th>Reason</th>
                                            <th>Date & Times</th>
                                            <th class="pe-4 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($attendanceCorrections as $attendance)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $attendance->user->name ?? 'Unknown' }}</div>
                                                <div class="text-secondary small">Submitted: {{ $attendance->created_at->format('M d, Y') }}</div>
                                            </td>
                                            <td>
                                                <div class="small text-secondary text-truncate" style="max-width: 300px;" title="{{ $attendance->reason }}">{{ $attendance->reason }}</div>
                                            </td>
                                            <td>
                                                <div class="small text-dark fw-semibold">{{ $attendance->request_date ? \Carbon\Carbon::parse($attendance->request_date)->format('M d, Y') : 'N/A' }}</div>
                                                <div class="text-secondary small" style="font-size: 0.75rem;">
                                                    In: <span class="text-dark fw-medium">{{ $attendance->requested_check_in ? \Carbon\Carbon::parse($attendance->requested_check_in)->format('h:i A') : '--:--' }}</span> &bull; 
                                                    Out: <span class="text-dark fw-medium">{{ $attendance->requested_check_out ? \Carbon\Carbon::parse($attendance->requested_check_out)->format('h:i A') : '--:--' }}</span>
                                                </div>
                                            </td>
                                            <td class="pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <form method="POST" action="{{ route('admin.approval.attendance.approve', $attendance->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm rounded-circle shadow-sm" style="width: 32px; height: 32px;" title="Approve" onclick="return confirm('Approve this attendance correction?')"><i class="fas fa-check"></i></button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.approval.attendance.reject', $attendance->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm rounded-circle shadow-sm" style="width: 32px; height: 32px;" title="Reject" onclick="return confirm('Reject this attendance correction?')"><i class="fas fa-times"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="4" class="text-center py-5 text-muted">No pending attendance corrections found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top bg-white rounded-bottom-4">
                                {{ $attendanceCorrections->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                        <!-- Leave History Tab -->
                        <div class="tab-pane fade" id="history-leave" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-premium mb-0 align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Employee</th>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th class="pe-4 text-end">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($leaveHistory as $leave)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $leave->user->name ?? 'Unknown' }}</div>
                                                <div class="text-secondary small">Processed: {{ $leave->updated_at->format('M d, Y') }}</div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $leave->leaveType->name ?? 'Leave' }}</span>
                                            </td>
                                            <td>
                                                <div class="small text-dark fw-semibold">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}</div>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <span class="badge {{ $leave->status == 'approved' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }} px-3 py-2 rounded-pill">
                                                    <i class="fas {{ $leave->status == 'approved' ? 'fa-check' : 'fa-times' }} me-1"></i>{{ ucfirst($leave->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="4" class="text-center py-5 text-muted">No leave records found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top bg-white rounded-bottom-4">
                                {{ $leaveHistory->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                        <!-- Attendance History Tab -->
                        <div class="tab-pane fade" id="history-att" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-premium mb-0 align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Employee</th>
                                            <th>Reason</th>
                                            <th>Date & Times</th>
                                            <th class="pe-4 text-end">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($attendanceHistory as $attendance)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $attendance->user->name ?? 'Unknown' }}</div>
                                                <div class="text-secondary small">Processed: {{ $attendance->updated_at->format('M d, Y') }}</div>
                                            </td>
                                            <td>
                                                <div class="small text-secondary text-truncate" style="max-width: 300px;" title="{{ $attendance->reason }}">{{ $attendance->reason }}</div>
                                            </td>
                                            <td>
                                                <div class="small text-dark fw-semibold">{{ $attendance->request_date ? \Carbon\Carbon::parse($attendance->request_date)->format('M d, Y') : 'N/A' }}</div>
                                                <div class="text-secondary small" style="font-size: 0.75rem;">
                                                    In: <span class="text-dark fw-medium">{{ $attendance->requested_check_in ? \Carbon\Carbon::parse($attendance->requested_check_in)->format('h:i A') : '--:--' }}</span> &bull; 
                                                    Out: <span class="text-dark fw-medium">{{ $attendance->requested_check_out ? \Carbon\Carbon::parse($attendance->requested_check_out)->format('h:i A') : '--:--' }}</span>
                                                </div>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <span class="badge {{ $attendance->status == 'approved' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }} px-3 py-2 rounded-pill">
                                                    <i class="fas {{ $attendance->status == 'approved' ? 'fa-check' : 'fa-times' }} me-1"></i>{{ ucfirst($attendance->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="4" class="text-center py-5 text-muted">No attendance records found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top bg-white rounded-bottom-4">
                                {{ $attendanceHistory->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Optional: Persist active tab across page reloads (helpful for pagination)
        document.addEventListener("DOMContentLoaded", function() {
            var activeTab = localStorage.getItem('activeApprovalTab');
            if (activeTab) {
                var tabTrigger = document.querySelector('button[data-bs-target="' + activeTab + '"]');
                if (tabTrigger) {
                    var tab = new bootstrap.Tab(tabTrigger);
                    tab.show();
                }
            }

            var tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');
            tabButtons.forEach(function(button) {
                button.addEventListener('shown.bs.tab', function(event) {
                    localStorage.setItem('activeApprovalTab', event.target.getAttribute('data-bs-target'));
                });
            });
        });
    </script>
</body>
</html>
