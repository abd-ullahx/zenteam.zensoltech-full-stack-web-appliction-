<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <title>Zen Teams | Admin Dashboard</title>
</head>
<body>
    @include('Admin.header')

<main class="main-content p-3 p-lg-4">
    <div class="container-fluid">
  <header class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight">Approvals</h1>
    <p class="text-sm text-gray-500">Review and approve pending requests</p>
  </header>

  <div class="mb-8 grid grid-cols-3 gap-3">
    <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
      <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full bg-yellow-50 text-yellow-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <div class="text-xl font-bold">24</div>
      <div class="text-xs text-gray-500 leading-tight">Pending Approvals</div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
      <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full bg-green-50 text-green-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <div class="text-xl font-bold">156</div>
      <div class="text-xs text-gray-500 leading-tight">Approved This Month</div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
      <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full bg-red-50 text-red-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <div class="text-xl font-bold">8</div>
      <div class="text-xs text-gray-500 leading-tight">Rejected This Month</div>
    </div>
  </div>

  <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
    <h2 class="mb-4 text-lg font-bold">Pending Requests</h2>

    <div class="space-y-4">
      <div class="rounded-xl border border-gray-100 p-4">
        <div class="mb-3 flex items-center justify-between">
          <div class="flex gap-2">
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">Leave Request</span>
            <span class="flex items-center gap-1 rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">
              <span class="h-2 w-2 rounded-full bg-yellow-400"></span> Pending
            </span>
          </div>
          <div class="flex gap-2">
            <button onclick="approveLeave(1)" class="flex items-center gap-1 rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-emerald-600">
              <span>✓</span> Approve
            </button>
            <button onclick="rejectLeave(1)" class="flex items-center gap-1 rounded-lg bg-red-500 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-red-600">
              <span>✕</span> Reject
            </button>
          </div>
        </div>
        
        <h3 class="font-bold">John Doe</h3>
        <p class="mb-3 text-sm text-gray-500">Sick leave for 2 days</p>
        
        <div class="flex gap-8 text-xs text-gray-400">
          <div>
            <div class="mb-1 uppercase tracking-wider">Date</div>
            <div class="font-bold text-gray-900 italic">2024-06-20 to 2024-06-21</div>
          </div>
          <div>
            <div class="mb-1 uppercase tracking-wider">Submitted On</div>
            <div class="font-bold text-gray-900 italic">2024-06-18</div>
          </div>
        </div>
      </div>

      <div class="rounded-xl border border-gray-100 p-4">
        <div class="mb-3 flex items-center justify-between">
          <div class="flex gap-2">
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600">Attendance Override</span>
            <span class="flex items-center gap-1 rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">
              <span class="h-2 w-2 rounded-full bg-yellow-400"></span> Pending
            </span>
          </div>
          <div class="flex gap-2">
            <button onclick="approveAttendanceCorrection(1)" class="flex items-center gap-1 rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-white">
              <span>✓</span> Approve
            </button>
            <button onclick="rejectAttendanceCorrection(1)" class="flex items-center gap-1 rounded-lg bg-red-500 px-3 py-1.5 text-xs font-bold text-white">
              <span>✕</span> Reject
            </button>
          </div>
        </div>
        
        <h3 class="font-bold">Jane Smith</h3>
        <p class="mb-3 text-sm text-gray-500">Late entry due to emergency</p>
        
        <div class="flex gap-8 text-xs text-gray-400">
          <div>
            <div class="mb-1 uppercase tracking-wider">Date</div>
            <div class="font-bold text-gray-900 italic">2024-06-19</div>
          </div>
          <div>
            <div class="mb-1 uppercase tracking-wider">Submitted On</div>
            <div class="font-bold text-gray-900 italic">2024-06-19</div>
          </div>
        </div>
      </div>

      <div class="rounded-xl border border-gray-100 p-4">
        <div class="mb-3 flex items-center justify-between">
          <div class="flex gap-2">
            <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-600">Role Change</span>
            <span class="flex items-center gap-1 rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">
              <span class="h-2 w-2 rounded-full bg-yellow-400"></span> Pending
            </span>
          </div>
          <div class="flex gap-2">
            <button onclick="approveCandidate(1)" class="flex items-center gap-1 rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-white">
              <span>✓</span> Approve
            </button>
            <button onclick="rejectCandidate(1)" class="flex items-center gap-1 rounded-lg bg-red-500 px-3 py-1.5 text-xs font-bold text-white">
              <span>✕</span> Reject
            </button>
          </div>
        </div>
        
        <h3 class="font-bold">Mike Johnson</h3>
        <p class="mb-3 text-sm text-gray-500">Promotion to Senior Developer</p>
        
        <div class="flex gap-8 text-xs text-gray-400">
          <div>
            <div class="mb-1 uppercase tracking-wider">Date</div>
            <div class="font-bold text-gray-900 italic">2024-07-01</div>
          </div>
          <div>
            <div class="mb-1 uppercase tracking-wider">Submitted On</div>
            <div class="font-bold text-gray-900 italic">2024-06-15</div>
          </div>
        </div>
      </div>
    </div>
  </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Leave Request Actions
function approveLeave(leaveId) {
    if (confirm('Are you sure you want to approve this leave request?')) {
        fetch(`/admin/leave-requests/${leaveId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Leave request approved successfully', 'success');
                location.reload();
            } else {
                showNotification('Error approving leave request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error approving leave request', 'error');
        });
    }
}

function rejectLeave(leaveId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/admin/leave-requests/${leaveId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Leave request rejected successfully', 'success');
                location.reload();
            } else {
                showNotification('Error rejecting leave request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error rejecting leave request', 'error');
        });
    }
}

// Attendance Correction Actions
function approveAttendanceCorrection(correctionId) {
    if (confirm('Are you sure you want to approve this attendance correction?')) {
        fetch(`/admin/attendance-corrections/${correctionId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Attendance correction approved successfully', 'success');
                location.reload();
            } else {
                showNotification('Error approving attendance correction', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error approving attendance correction', 'error');
        });
    }
}

function rejectAttendanceCorrection(correctionId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/admin/attendance-corrections/${correctionId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Attendance correction rejected successfully', 'success');
                location.reload();
            } else {
                showNotification('Error rejecting attendance correction', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error rejecting attendance correction', 'error');
        });
    }
}

// Candidate Application Actions
function approveCandidate(applicationId) {
    if (confirm('Are you sure you want to approve this candidate application?')) {
        fetch(`/admin/candidates/${applicationId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Candidate application approved successfully', 'success');
                location.reload();
            } else {
                showNotification('Error approving candidate application', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error approving candidate application', 'error');
        });
    }
}

function rejectCandidate(applicationId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/admin/candidates/${applicationId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Candidate application rejected successfully', 'success');
                location.reload();
            } else {
                showNotification('Error rejecting candidate application', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error rejecting candidate application', 'error');
        });
    }
}

// Notification helper function
function showNotification(message, type) {
    // Create a simple notification toast
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white font-medium z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>

</body>
</html>