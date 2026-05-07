<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Leave Management</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="pro-heading fs-3 mb-1">Leave Management</h1>
                    <p class="pro-text-muted mb-0">Quantitative analysis of personal time-off and resource availability</p>
                </div>
                <button class="btn btn-primary pro-radius px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
                    <i class="fas fa-plus me-2"></i>Apply Leave
                </button>
            </div>

            <!-- Leave Balances Grid -->
            <div class="row g-3 mb-4">
                @foreach($leaveBalances as $balance)
                    <div class="col-6 col-md-3">
                        <div class="stat-mini-card">
                            @php
                                $iconClass = 'far fa-calendar text-primary';
                                if(stripos($balance->leave_type_name, 'sick') !== false) {
                                    $iconClass = 'fas fa-file-medical text-danger';
                                } elseif(stripos($balance->leave_type_name, 'annual') !== false) {
                                    $iconClass = 'fas fa-plane-departure text-success';
                                }
                            @endphp
                            <i class="{{ $iconClass }}"></i>
                            <div>
                                <div class="pro-text-muted text-truncate" style="max-width: 120px;" title="{{ $balance->leave_type_name }}">
                                    {{ $balance->leave_type_name }}
                                </div>
                                <div class="pro-heading fs-6">
                                    {{ $balance->remaining_days }} <small class="fw-normal text-muted">Left</small>
                                </div>
                                <div class="smaller text-muted mt-1">
                                    Used: {{ $balance->used_days }}/{{ $balance->total_days }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Leave History -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="pro-heading fs-5 mb-0">Request History</h5>
                <span class="pro-text-muted">
                    Showing <strong>{{ $leaveRequests->firstItem() ?? 0 }}–{{ $leaveRequests->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $leaveRequests->total() }}</strong> record{{ $leaveRequests->total() !== 1 ? 's' : '' }}
                </span>
            </div>

            <div class="pro-table-container">
                <table class="pro-table">
                    <thead>
                        <tr>
                            <th>Leave Type</th>
                            <th>Date Range</th>
                            <th class="text-center">Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaveRequests as $request)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $request->leaveType->name }}</div>
                                    @if(!$request->leaveType->is_paid)
                                        <div class="smaller text-muted">Unpaid</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $request->start_date->format('M d, Y') }}</div>
                                    <div class="pro-text-muted smaller">to {{ $request->end_date->format('M d, Y') }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1 pro-radius">{{ $request->days_requested }}</span>
                                </td>
                                <td>
                                    <span class="d-inline-block text-truncate pro-text-muted" style="max-width: 250px;" title="{{ $request->reason }}">
                                        {{ $request->reason }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-chip {{ 
                                        $request->status === 'approved' ? 'chip-active' : 
                                        ($request->status === 'pending' ? 'chip-on-hold' : 
                                        ($request->status === 'rejected' ? 'chip-danger' : 'chip-planning')) 
                                    }}">
                                        <span class="status-dot {{ 
                                            $request->status === 'approved' ? 'dot-active' : 
                                            ($request->status === 'pending' ? 'dot-late' : 'dot-inactive') 
                                        }}"></span>
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="pro-text-muted smaller">
                                        {{ $request->created_at->format('M d, Y') }}<br>
                                        {{ $request->created_at->format('h:i A') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-folder-open fa-2x text-muted mb-3 d-block"></i>
                                    <h6 class="text-muted">No leave requests yet</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($leaveRequests->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $leaveRequests->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Apply Leave Modal -->
    <div class="modal fade" id="applyLeaveModal" tabindex="-1" aria-labelledby="applyLeaveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content pro-modal-content">
                <div class="modal-header pro-modal-header">
                    <h5 class="modal-title fw-bold" id="applyLeaveModalLabel">Apply for Leave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('manager.leave.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="leave_type_id" class="pro-form-label">Leave Type</label>
                            <select class="form-select pro-input" id="leave_type_id" name="leave_type_id" required>
                                <option value="" selected disabled>Select leave type...</option>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="row mb-3 g-3">
                            <div class="col-md-6">
                                <label for="start_date" class="pro-form-label">Start Date</label>
                                <input type="date" class="form-control pro-input" id="start_date" name="start_date" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="end_date" class="pro-form-label">End Date</label>
                                <input type="date" class="form-control pro-input" id="end_date" name="end_date" min="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="reason" class="pro-form-label">Reason for Leave</label>
                            <textarea class="form-control pro-input" id="reason" name="reason" rows="3" placeholder="Please provide a brief reason..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 bg-light rounded-bottom">
                        <button type="button" class="btn btn-outline-secondary pro-radius px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary pro-radius px-4 shadow-sm">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ensure end date is not before start date
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

        if (startDateInput && endDateInput) {
            startDateInput.addEventListener('change', function() {
                endDateInput.min = this.value;
                if(endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            });
        }
    </script>
</body>
</html>