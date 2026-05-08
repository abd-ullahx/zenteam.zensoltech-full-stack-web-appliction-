<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>ZenTeams | Leave Management</title>
    <style>
        .leave-balance-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .leave-balance-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .leave-balance-card .icon-blob {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 80px;
            height: 80px;
            background: currentColor;
            opacity: 0.05;
            border-radius: 50%;
        }

        .table-premium-container {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05);
        }

        .table-premium thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            padding: 1.25rem 1.5rem;
        }

        .table-premium tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f8fafc;
        }

        .status-pill-premium {
            padding: 0.4rem 0.75rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pill-approved { background: #dcfce7; color: #166534; }
        .pill-pending { background: #fef3c7; color: #92400e; }
        .pill-rejected { background: #fee2e2; color: #991b1b; }

        @media (max-width: 768px) {
            .table-premium-container { border-radius: 12px; }
            .table-premium thead { display: none; }
            .table-premium tbody tr { display: block; border-bottom: 8px solid #f8fafc; padding: 1rem; }
            .table-premium tbody td { display: flex; justify-content: space-between; padding: 0.5rem 0; border: none; text-align: right; }
            .table-premium tbody td::before { content: attr(data-label); font-weight: 700; color: #64748b; text-align: left; }
        }
    </style>
</head>

<body class="bg-light">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate__animated animate__fadeInDown">
                <div class="text-center text-md-start">
                    <h1 class="h2 fw-bold text-dark mb-1">Leave Management</h1>
                    <p class="text-secondary mb-0">Track your personal time-off and resource availability</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
                        <i class="fas fa-plus-circle me-2"></i>New Request
                    </button>
                </div>
            </div>

            <!-- Balances Grid -->
            <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
                @foreach($leaveBalances as $balance)
                    <div class="col-6 col-lg-3">
                        <div class="leave-balance-card h-100">
                            @php
                                $color = '#3B82F6';
                                $icon = 'fa-calendar-day';
                                if(stripos($balance->leave_type_name, 'sick') !== false) { $color = '#EF4444'; $icon = 'fa-heart-pulse'; }
                                elseif(stripos($balance->leave_type_name, 'annual') !== false) { $color = '#10B981'; $icon = 'fa-sun'; }
                            @endphp
                            <div class="icon-blob" style="color: {{ $color }}"></div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background: {{ $color }}15; color: {{ $color }}; width: 42px; height: 42px;">
                                    <i class="fas {{ $icon }}"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark">{{ $balance->leave_type_name }}</h6>
                            </div>
                            <div class="h3 fw-bold mb-1">{{ $balance->remaining_days }} <small class="fs-6 fw-normal text-muted">Left</small></div>
                            <div class="progress" style="height: 6px; border-radius: 10px;">
                                <div class="progress-bar" style="background-color: {{ $color }}; width: {{ $balance->total_days > 0 ? ($balance->used_days / $balance->total_days) * 100 : 0 }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 small text-muted fw-medium">
                                <span>Used: {{ $balance->used_days }}</span>
                                <span>Total: {{ $balance->total_days }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Table -->
            <div class="table-premium-container animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Request History</h6>
                    <span class="small text-muted">Showing {{ $leaveRequests->count() }} records</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-premium mb-0" aria-label="Leave History Table">
                        <thead>
                            <tr>
                                <th scope="col">Type</th>
                                <th scope="col">Duration</th>
                                <th scope="col">Days</th>
                                <th scope="col">Reason</th>
                                <th scope="col">Status</th>
                                <th scope="col">Applied On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveRequests as $request)
                            <tr>
                                <td data-label="Type">
                                    <span class="fw-bold text-dark">{{ $request->leaveType->name ?? 'Unknown' }}</span>
                                    @if($request->leaveType && !$request->leaveType->is_paid) <span class="d-block small text-muted">Unpaid</span> @endif
                                </td>
                                <td data-label="Duration">
                                    <span class="fw-bold text-dark">{{ $request->start_date ? $request->start_date->format('M d') : 'N/A' }} - {{ $request->end_date ? $request->end_date->format('M d, Y') : 'N/A' }}</span>
                                </td>
                                <td data-label="Days">
                                    <span class="badge bg-light text-dark border px-3 rounded-pill fw-bold">{{ $request->days_requested }}</span>
                                </td>
                                <td data-label="Reason">
                                    <span class="text-secondary small d-inline-block text-truncate" style="max-width: 200px;" title="{{ $request->reason }}">
                                        {{ $request->reason }}
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <span class="status-pill-premium pill-{{ $request->status }}">
                                        <i class="fas fa-circle small"></i> {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td data-label="Applied On">
                                    <span class="small text-muted">{{ $request->created_at->format('M d, Y h:i A') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="opacity-25 mb-3" alt="No data">
                                    <h6 class="text-muted">No leave applications found</h6>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($leaveRequests->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $leaveRequests->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="applyLeaveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-light border-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">Request Time Off</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('manager.leave.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Category</label>
                            <select class="form-select rounded-3 border-light bg-light" name="leave_type_id" required>
                                <option value="" selected disabled>Select leave type...</option>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-secondary">Start</label>
                                <input type="date" class="form-control rounded-3 border-light bg-light" id="start_date" name="start_date" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-secondary">End</label>
                                <input type="date" class="form-control rounded-3 border-light bg-light" id="end_date" name="end_date" min="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold text-secondary">Reasoning</label>
                            <textarea class="form-control rounded-3 border-light bg-light" name="reason" rows="3" placeholder="Brief explanation for the request..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0 bg-white">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const start = document.getElementById('start_date');
        const end = document.getElementById('end_date');
        if (start && end) {
            start.addEventListener('change', function() {
                end.min = this.value;
                if(end.value && end.value < this.value) end.value = this.value;
            });
        }
    </script>
</body>
</html>