<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Zen Teams | Admin Dashboard</title>
</head>
<body>
    @include('Admin.sidebar')
    
  <main class="pt-[90px] lg:ml-[280px] p-6 bg-slate-50 min-h-screen">
  <div class="max-w-7xl mx-auto">
    
    <header class="mb-8">
      <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
      <p class="text-sm text-slate-500">Welcome back, Admin</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm relative overflow-hidden">
        <div class="flex justify-between items-start mb-4">
          <div class="p-2 bg-blue-500 rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
          </div>
          <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+12%</span>
        </div>
        <div class="text-2xl font-bold">1,248</div>
        <div class="text-xs text-slate-400 font-medium uppercase tracking-wider mt-1">Total Users</div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
        <div class="flex justify-between items-start mb-4">
          <div class="p-2 bg-emerald-500 rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
          </div>
          <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded">-4%</span>
        </div>
        <div class="text-2xl font-bold">856</div>
        <div class="text-xs text-slate-400 font-medium uppercase tracking-wider mt-1">Active Employees</div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
        <div class="flex justify-between items-start mb-4">
          <div class="p-2 bg-amber-500 rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded">-2%</span>
        </div>
        <div class="text-2xl font-bold">24</div>
        <div class="text-xs text-slate-400 font-medium uppercase tracking-wider mt-1">Pending Approvals</div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
        <div class="flex justify-between items-start mb-4">
          <div class="p-2 bg-purple-500 rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
          </div>
          <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+6%</span>
        </div>
        <div class="text-2xl font-bold">18</div>
        <div class="text-xs text-slate-400 font-medium uppercase tracking-wider mt-1">Leave Requests</div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      
      <div class="lg:col-span-2 space-y-6">
        
        <section class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
          <div class="flex items-center gap-2 mb-8">
            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
            <h2 class="font-bold text-slate-700">User Growth</h2>
          </div>
          <div class="relative h-64 w-full">
            <svg viewBox="0 0 600 200" class="w-full h-full">
              <path d="M0,150 Q100,120 200,100 T400,60 T600,40" fill="none" stroke="#6366f1" stroke-width="2" />
              <g class="text-[10px] fill-slate-400 uppercase tracking-tighter">
                <text x="0" y="195">Jan</text><text x="120" y="195">Feb</text><text x="240" y="195">Mar</text>
                <text x="360" y="195">Apr</text><text x="480" y="195">May</text><text x="580" y="195">Jun</text>
              </g>
            </svg>
          </div>
        </section>

        <section class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
          <div class="flex items-center gap-2 mb-6">
            <div class="text-indigo-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="font-bold text-slate-800">Attendance Trends</h2>
          </div>
          <div class="flex h-64 border-l border-b border-slate-200 relative pt-4">
            <div class="absolute -left-8 top-0 h-full flex flex-col justify-between text-[10px] text-slate-400 pb-6">
              <span>1000</span><span>750</span><span>500</span><span>250</span><span>0</span>
            </div>
            <div class="flex-1 flex justify-around items-end px-4">
              <div class="flex flex-col items-center gap-2 w-full max-w-[60px]">
                <div class="flex items-end gap-1 h-48 w-full"><div class="bg-emerald-500 w-1/2 h-[85%] rounded-t-sm"></div><div class="bg-red-400 w-1/2 h-[10%] rounded-t-sm"></div></div>
                <span class="text-xs text-slate-500">Mon</span>
              </div>
              <div class="flex flex-col items-center gap-2 w-full max-w-[60px]">
                <div class="flex items-end gap-1 h-48 w-full"><div class="bg-emerald-500 w-1/2 h-[82%] rounded-t-sm"></div><div class="bg-red-400 w-1/2 h-[12%] rounded-t-sm"></div></div>
                <span class="text-xs text-slate-500">Tue</span>
              </div>
              <div class="flex flex-col items-center gap-2 w-full max-w-[60px]">
                <div class="flex items-end gap-1 h-48 w-full"><div class="bg-emerald-500 w-1/2 h-[88%] rounded-t-sm"></div><div class="bg-red-400 w-1/2 h-[8%] rounded-t-sm"></div></div>
                <span class="text-xs text-slate-500">Wed</span>
              </div>
              <div class="flex flex-col items-center gap-2 w-full max-w-[60px]">
                <div class="flex items-end gap-1 h-48 w-full"><div class="bg-emerald-500 w-1/2 h-[84%] rounded-t-sm"></div><div class="bg-red-400 w-1/2 h-[10%] rounded-t-sm"></div></div>
                <span class="text-xs text-slate-500">Thu</span>
              </div>
              <div class="flex flex-col items-center gap-2 w-full max-w-[60px]">
                <div class="flex items-end gap-1 h-48 w-full"><div class="bg-emerald-500 w-1/2 h-[80%] rounded-t-sm"></div><div class="bg-red-400 w-1/2 h-[15%] rounded-t-sm"></div></div>
                <span class="text-xs text-slate-500">Fri</span>
              </div>
            </div>
          </div>
        </section>

      </div>

      <div class="space-y-6">
        
        <section class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
          <h2 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wide">System Alerts</h2>
          <div class="space-y-3">
            <div class="flex items-start gap-3 p-3 bg-amber-50 border border-amber-100 rounded-lg">
              <div class="mt-0.5 text-amber-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>
              <div><h3 class="text-xs font-bold text-amber-900">Pending Approvals</h3><p class="text-[10px] text-amber-700">24 candidate applications awaiting review</p></div>
            </div>
            <div class="flex items-start gap-3 p-3 bg-blue-50 border border-blue-100 rounded-lg">
              <div class="mt-0.5 text-blue-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
              <div><h3 class="text-xs font-bold text-blue-900">System Update</h3><p class="text-[10px] text-blue-700">New features available in v2.1</p></div>
            </div>
          </div>
        </section>

        <section class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
          <h2 class="font-bold text-slate-800 mb-6 text-sm uppercase tracking-wide">Recent Activity</h2>
          <div class="space-y-6">
            <div class="flex items-start gap-3 relative"><div class="mt-1.5 w-2 h-2 rounded-full bg-blue-600 shrink-0"></div><div class="pb-4 border-b border-slate-100 w-full"><p class="text-xs font-semibold text-slate-700">New user registered</p><p class="text-[10px] text-slate-400">John Doe • 5 min ago</p></div></div>
            <div class="flex items-start gap-3 relative"><div class="mt-1.5 w-2 h-2 rounded-full bg-emerald-500 shrink-0"></div><div class="pb-4 border-b border-slate-100 w-full"><p class="text-xs font-semibold text-slate-700">Leave request approved</p><p class="text-[10px] text-slate-400">Jane Smith • 12 min ago</p></div></div>
            <div class="flex items-start gap-3"><div class="mt-1.5 w-2 h-2 rounded-full bg-amber-500 shrink-0"></div><div class="w-full"><p class="text-xs font-semibold text-slate-700">Failed login attempt</p><p class="text-[10px] text-slate-400">Unknown • 1 hour ago</p></div></div>
          </div>
        </section>

        <section class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
          <h2 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wide">Quick Actions</h2>
          <div class="grid grid-cols-2 gap-3">
            <button class="flex flex-col items-center justify-center p-3 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors group">
              <div class="text-indigo-500 mb-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg></div>
              <span class="text-[10px] font-bold text-slate-600">Add User</span>
            </button>
            <button class="flex flex-col items-center justify-center p-3 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors">
              <div class="text-blue-500 mb-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
              <span class="text-[10px] font-bold text-slate-600">Attendance</span>
            </button>
          </div>
        </section>

      </div>
    </div>
  </div>
</main>

    
</body>
</html>