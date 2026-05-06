<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Attendance Corrections</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="fs-2 fw-bold text-dark mb-1">Attendance Corrections</h1>
                <p class="text-muted mb-0">Review and manage attendance correction requests from your team</p>
            </div>

            <!-- Corrections Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Pending Corrections</h5>
                    <span class="badge bg-warning">{{ $corrections->total() }} pending</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light text-muted text-uppercase small">
                                <tr>
                                    <th class="py-3 px-4">Employee</th>
                                    <th class="py-3 px-4">Date</th>
                                    <th class="py-3 px-4">Original</th>
                                    <th class="py-3 px-4">Requested</th>
                                    <th class="py-3 px-4">Reason</th>
                                    <th class="py-3 px-4">Requested</th>
                                    <th class="py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($corrections as $correction)
                                    <tr>
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center">
                                                @if($correction->user->profile_photo)
                                                    <img src="{{ $correction->user->profile_photo_url }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                                        {{ collect(explode(' ', $correction->user->name))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $correction->user->name }}</div>
                                                    <small class="text-muted">{{ $correction->user->employeeProfile?->department ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">{{ $correction->date?->format('M d, Y') ?? 'N/A' }}</td>
                                        <td class="py-3 px-4">
                                            <div class="small">
                                                <div>In: {{ $correction->attendance?->check_in?->format('h:i A') ?? '-' }}</div>
                                                <div>Out: {{ $correction->attendance?->check_out?->format('h:i A') ?? '-' }}</div>
                                                <div>Status: {{ ucfirst($correction->attendance?->status ?? 'N/A') }}</div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="small">
                                                <div>In: {{ $correction->requested_check_in?->format('h:i A') ?? '-' }}</div>
                                                <div>Out: {{ $correction->requested_check_out?->format('h:i A') ?? '-' }}</div>
                                                <div>Status: {{ ucfirst($correction->requested_status) }}</div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <button type="button" class="btn btn-sm btn-outline-info" onclick="showReason('{{ $correction->id }}', '{{ $correction->reason }}')">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                        </td>
                                        <td class="py-3 px-4">
                                            <small class="text-muted">{{ $correction->created_at?->diffForHumans() }}</small>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-success" onclick="approveCorrection({{ $correction->id }})" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger" onclick="rejectCorrection({{ $correction->id }})" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-8">
                                            <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No correction requests</h5>
                                            <p class="text-muted">Your team members haven't submitted any attendance corrections.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($corrections->hasPages())
                    <div class="card-footer bg-white border-top">
                        {{ $corrections->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Reason Modal -->
    <div class="modal fade" id="reasonModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Correction Reason</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="reasonText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Correction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="rejectionForm">
                        @csrf
                        <input type="hidden" id="correctionId" name="correction_id">
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Please provide a reason for rejecting this correction..." required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="submitRejection()">Reject Correction</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showReason(correctionId, reason) {
            document.getElementById('reasonText').textContent = reason;
            new bootstrap.Modal(document.getElementById('reasonModal')).show();
        }

        function approveCorrection(correctionId) {
            if (confirm('Are you sure you want to approve this correction?')) {
                fetch(`/project_manager/attendance/corrections/${correctionId}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error occurred');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error occurred');
                });
            }
        }

        function rejectCorrection(correctionId) {
            document.getElementById('correctionId').value = correctionId;
            new bootstrap.Modal(document.getElementById('rejectionModal')).show();
        }

        function submitRejection() {
            const form = document.getElementById('rejectionForm');
            const formData = new FormData(form);
            
            const correctionId = document.getElementById('correctionId').value;
            
            fetch(`/project_manager/attendance/corrections/${correctionId}/reject`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    rejection_reason: formData.get('rejection_reason')
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('rejectionModal')).hide();
                    location.reload();
                } else {
                    alert(data.message || 'Error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error occurred');
            });
        }
    </script>
</body>
</html>
