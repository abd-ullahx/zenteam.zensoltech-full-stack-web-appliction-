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
    @include('Project_Manager.sidebar')
    <main class="pt-[90px] lg:ml-[280px] p-6">
  <div class="max-w-6xl mx-auto mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Team</h1>
    <p class="text-slate-500 text-sm mt-1">Manage your team members and workload</p>
  </div>

  <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm transition-all hover:shadow-md">
      <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">SJ</div>
        <div>
          <h3 class="font-bold text-slate-800">Sarah Johnson</h3>
          <p class="text-slate-500 text-sm">Senior Designer</p>
        </div>
      </div>
      
      <div class="space-y-3 mb-6 text-slate-500 text-sm">
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          sarah.j@company.com
        </div>
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M8 7h6"/><path d="M8 11h8"/></svg>
          2 active projects
        </div>
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg>
          42 tasks completed
        </div>
      </div>

      <div class="space-y-2">
        <div class="flex justify-between items-center text-xs font-medium">
          <span class="text-slate-500">Workload</span>
          <span class="text-orange-500">85%</span>
        </div>
        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
          <div class="bg-orange-500 h-full rounded-full" style="width: 85%"></div>
        </div>
      </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm transition-all hover:shadow-md">
      <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">MC</div>
        <div>
          <h3 class="font-bold text-slate-800">Mike Chen</h3>
          <p class="text-slate-500 text-sm">Full Stack Developer</p>
        </div>
      </div>
      
      <div class="space-y-3 mb-6 text-slate-500 text-sm">
        <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg> mike.c@company.com</div>
        <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M8 7h6"/><path d="M8 11h8"/></svg> 4 active projects</div>
        <div class="flex items-center gap-2 text-slate-500"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg> 58 tasks completed</div>
      </div>

      <div class="space-y-2">
        <div class="flex justify-between items-center text-xs font-medium">
          <span class="text-slate-500">Workload</span>
          <span class="text-red-500">90%</span>
        </div>
        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
          <div class="bg-red-500 h-full rounded-full" style="width: 90%"></div>
        </div>
      </div>
    </div>


    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm transition-all hover:shadow-md">
      <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">MC</div>
        <div>
          <h3 class="font-bold text-slate-800">Mike Chen</h3>
          <p class="text-slate-500 text-sm">Full Stack Developer</p>
        </div>
      </div>
      
      <div class="space-y-3 mb-6 text-slate-500 text-sm">
        <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg> mike.c@company.com</div>
        <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M8 7h6"/><path d="M8 11h8"/></svg> 4 active projects</div>
        <div class="flex items-center gap-2 text-slate-500"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg> 58 tasks completed</div>
      </div>

      <div class="space-y-2">
        <div class="flex justify-between items-center text-xs font-medium">
          <span class="text-slate-500">Workload</span>
          <span class="text-red-500">60%</span>
        </div>
        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
          <div class="bg-green-500 h-full rounded-full" style="width: 60%"></div>
        </div>
      </div>
    </div>


    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm transition-all hover:shadow-md">
      <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">MC</div>
        <div>
          <h3 class="font-bold text-slate-800">Mike Chen</h3>
          <p class="text-slate-500 text-sm">Full Stack Developer</p>
        </div>
      </div>
      
      <div class="space-y-3 mb-6 text-slate-500 text-sm">
        <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg> mike.c@company.com</div>
        <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M8 7h6"/><path d="M8 11h8"/></svg> 4 active projects</div>
        <div class="flex items-center gap-2 text-slate-500"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg> 58 tasks completed</div>
      </div>

      <div class="space-y-2">
        <div class="flex justify-between items-center text-xs font-medium">
          <span class="text-slate-500">Workload</span>
          <span class="text-red-500">10%</span>
        </div>
        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
          <div class="bg-blue-500 h-full rounded-full" style="width: 10%"></div>
        </div>
      </div>
    </div>

    </div>

  <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
    <h3 class="font-bold text-slate-800 mb-6 text-sm">Team Attendance Overview</h3>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
      <div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-1">Present Today</p>
        <p class="text-lg font-bold text-slate-700">15 / 15</p>
      </div>
      <div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-1">Average Hours</p>
        <p class="text-lg font-bold text-slate-700">8.2 hrs</p>
      </div>
      <div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-1">On Leave</p>
        <p class="text-lg font-bold text-slate-700">0</p>
      </div>
      <div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-1">Late Arrivals</p>
        <p class="text-lg font-bold text-slate-700">2</p>
      </div>
    </div>
  </div>
</main>    
</body>

</html>
