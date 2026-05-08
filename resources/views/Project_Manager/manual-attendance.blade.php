<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Attendance Correction</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="pro-heading fs-3 mb-1">Attendance Correction</h1>
                    <p class="pro-text-muted mb-0">Request adjustments for missing check-ins or manual entries</p>
                </div>
                <button class="btn btn-primary pro-radius px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#correctionModal">
                    <i class="fas fa-plus me-2"></i>New Request
                </button>
            </div>

            <!-- Stats Row (Optional, showing status of requests) -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-file-alt text-primary"></i>
                        <div>
                            <div class="pro-text-muted">Total Requests</div>
                            <div class="pro-heading fs-6">{{ $corrections->total() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-clock text-warning"></i>
                        <div>
                            <div class="pro-text-muted">Pending</div>
                            <div class="pro-heading fs-6">{{ $corrections->where('status', 'pending')->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-check-circle text-success"></i>
                        <div>
                            <div class="pro-text-muted">Approved</div>
                            <div class="pro-heading fs-6">{{ $corrections->where('status', 'approved')->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-mini-card">
                        <i class="fas fa-times-circle text-danger"></i>
                        <div>
                            <div class="pro-text-muted">Rejected</div>
                            <div class="pro-heading fs-6">{{ $corrections->where('status', 'rejected')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Correction History -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="pro-heading fs-5 mb-0">My Correction History</h5>
                <span class="pro-text-muted">
                    Showing <strong>{{ $corrections->firstItem() ?? 0 }}–{{ $corrections->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $corrections->total() }}</strong> record{{ $corrections->total() !== 1 ? 's' : '' }}
                </span>
            </div>

            <div class="pro-table-container">
                <div class="table-responsive">
                    <table class="pro-table">
                        <thead>
                            <tr>
                                <th>Requested Date</th>
                                <th>Type</th>
                                <th>Time Range</th>
                                <th>Duration</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Applied On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($corrections as $correction)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $correction->request_date->format('M d, Y') }}</div>
                                        <div class="pro-text-muted smaller">{{ $correction->request_date->format('l') }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border pro-radius smaller">
                                            {{ str_replace('_', ' ', ucfirst($correction->attendance_type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <code class="text-primary fw-bold">{{ $correction->requested_check_in->format('H:i') }}</code>
                                            <i class="fas fa-long-arrow-alt-right text-muted"></i>
                                            <code class="text-primary fw-bold">{{ $correction->requested_check_out->format('H:i') }}</code>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">{{ number_format($correction->requested_duration, 1) }}h</span>
                                    </td>
                                    <td>
                                        <span class="d-inline-block text-truncate pro-text-muted" style="max-width: 250px;" title="{{ $correction->reason }}">
                                            {{ $correction->reason }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-chip {{ 
                                            $correction->status === 'approved' ? 'chip-active' : 
                                            ($correction->status === 'pending' ? 'chip-on-hold' : 
                                            ($correction->status === 'rejected' ? 'chip-danger' : 'chip-planning')) 
                                        }}">
                                            <span class="status-dot {{ 
                                                $correction->status === 'approved' ? 'dot-active' : 
                                                ($correction->status === 'pending' ? 'dot-late' : 'dot-inactive') 
                                            }}"></span>
                                            {{ ucfirst($correction->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="pro-text-muted smaller">
                                            {{ $correction->created_at->format('M d, Y') }}<br>
                                            {{ $correction->created_at->format('h:i A') }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-history fa-2x text-muted mb-3 d-block"></i>
                                        <h6 class="text-muted">No correction requests found</h6>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if($corrections->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $corrections->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Correction Request Modal -->
    <div class="modal fade" id="correctionModal" tabindex="-1" aria-labelledby="correctionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content pro-modal-content">
                <div class="modal-header pro-modal-header">
                    <h5 class="modal-title fw-bold" id="correctionModalLabel">New Attendance Correction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('manager.manual-attendance.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="date" class="pro-form-label">Date of Correction</label>
                            <input type="date" class="form-control pro-input" id="date" name="date" max="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="attendance_type" class="pro-form-label">Attendance Type <span class="text-danger">*</span></label>
                            <select class="form-select pro-input" id="attendance_type" name="attendance_type" required>
                                <option value="" selected disabled>Select attendance type</option>
                                <option value="missed_check_in">Missed Check-in</option>
                                <option value="missed_check_out">Missed Check-out</option>
                                <option value="missed_both">Missed Both</option>
                            </select>
                        </div>
                        
                        <div class="row mb-3 g-3">
                            <div class="col-md-6">
                                <label for="check_in" class="pro-form-label">Check-In Time</label>
                                <input type="time" class="form-control pro-input" id="check_in" name="check_in" required>
                            </div>
                            <div class="col-md-6">
                                <label for="check_out" class="pro-form-label">Check-Out Time</label>
                                <input type="time" class="form-control pro-input" id="check_out" name="check_out" required>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="reason" class="pro-form-label">Reason for Correction</label>
                            <textarea class="form-control pro-input" id="reason" name="reason" rows="3" placeholder="Why is this correction needed? (e.g., Forgot to check in, System error...)" required></textarea>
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
</body>
</html>
