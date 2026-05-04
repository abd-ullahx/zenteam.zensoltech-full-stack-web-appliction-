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
    <header class="mb-8">
      <h1 class="text-2xl font-bold tracking-tight text-gray-800">Candidate Management</h1>
      <p class="text-sm text-gray-500">Review and approve candidate applications</p>
    </header>

    <div class="mb-6 flex gap-3">
      <div class="relative flex-grow">
        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </span>
        <input 
          type="text" 
          placeholder="Search candidates..." 
          class="w-full rounded-lg border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
        >
      </div>
      <button class="flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg>
        Filter
      </button>
    </div>

    <div class="space-y-4">
      
      <div class="flex items-start justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="flex gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-semibold text-white">A</div>
          <div>
            <h2 class="font-bold text-gray-900">Alice Thompson</h2>
            <p class="mb-4 text-sm text-gray-500 italic">alice.t@example.com</p>
            
            <div class="grid grid-cols-3 gap-8">
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Position</p>
                <p class="text-sm font-semibold text-gray-800">Software Engineer</p>
              </div>
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Experience</p>
                <p class="text-sm font-semibold text-gray-800">5 years</p>
              </div>
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Applied Date</p>
                <p class="text-sm font-semibold text-gray-800">2024-06-10</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="flex flex-col gap-2 w-32">
          <button onclick="approveCandidate(2)" class="flex items-center justify-center gap-1.5 rounded-lg bg-emerald-500 py-2 text-xs font-bold text-white hover:bg-emerald-600 transition-colors">
            <span>✓</span> Approve
          </button>
          <button onclick="rejectCandidate(2)" class="flex items-center justify-center gap-1.5 rounded-lg bg-rose-500 py-2 text-xs font-bold text-white hover:bg-rose-600 transition-colors">
            <span>⊘</span> Reject
          </button>
          <button class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            <span>👁</span> View Profile
          </button>
          <button class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            <span>📄</span> Resume
          </button>
        </div>
      </div>

      <div class="flex items-start justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="flex gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-600 text-lg font-semibold text-white">B</div>
          <div>
            <h2 class="font-bold text-gray-900">Bob Martin</h2>
            <p class="mb-4 text-sm text-gray-500 italic">bob.m@example.com</p>
            
            <div class="grid grid-cols-3 gap-8">
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Position</p>
                <p class="text-sm font-semibold text-gray-800">Product Manager</p>
              </div>
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Experience</p>
                <p class="text-sm font-semibold text-gray-800">7 years</p>
              </div>
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Applied Date</p>
                <p class="text-sm font-semibold text-gray-800">2024-06-12</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="flex flex-col gap-2 w-32">
          <button onclick="approveCandidate(1)" class="flex items-center justify-center gap-1.5 rounded-lg bg-emerald-500 py-2 text-xs font-bold text-white"><span>✓</span> Approve</button>
          <button onclick="rejectCandidate(1)" class="flex items-center justify-center gap-1.5 rounded-lg bg-rose-500 py-2 text-xs font-bold text-white"><span>⊘</span> Reject</button>
          <button class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-700"><span>👁</span> View Profile</button>
          <button class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-700"><span>📄</span> Resume</button>
        </div>
      </div>

      <div class="flex items-start justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="flex gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-500 text-lg font-semibold text-white">C</div>
          <div>
            <h2 class="font-bold text-gray-900">Carol Davis</h2>
            <p class="mb-4 text-sm text-gray-500 italic">carol.d@example.com</p>
            
            <div class="grid grid-cols-3 gap-8">
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Position</p>
                <p class="text-sm font-semibold text-gray-800">UI/UX Designer</p>
              </div>
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Experience</p>
                <p class="text-sm font-semibold text-gray-800">3 years</p>
              </div>
              <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Applied Date</p>
                <p class="text-sm font-semibold text-gray-800">2024-06-15</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="flex flex-col gap-2 w-32">
          <button onclick="approveCandidate(3)" class="flex items-center justify-center gap-1.5 rounded-lg bg-emerald-500 py-2 text-xs font-bold text-white"><span>✓</span> Approve</button>
          <button onclick="rejectCandidate(3)" class="flex items-center justify-center gap-1.5 rounded-lg bg-rose-500 py-2 text-xs font-bold text-white"><span>⊘</span> Reject</button>
          <button class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-700"><span>👁</span> View Profile</button>
          <button class="flex items-center justify-center gap-1.5 rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-700"><span>📄</span> Resume</button>
        </div>
      </div>

    </div>
</main>

<script>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>