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
 
  

    <header class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
      <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Dashboard</h1>
        <p class="text-slate-500 mt-1">Real-time performance and task analytics</p>
      </div>
      
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-center mb-4">
          <span class="p-2 bg-blue-50 text-blue-600 rounded-xl group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" stroke-width="2"></path></svg>
          </span>
          <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">+16%</span>
        </div>
        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Active Projects</p>
        <h3 class="text-3xl font-bold text-slate-900 mt-1">12</h3>
      </div>

      <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-center mb-4">
          <span class="p-2 bg-indigo-50 text-indigo-600 rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" stroke-width="2"></path></svg>
          </span>
        </div>
        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Tasks Pending</p>
        <h3 class="text-3xl font-bold text-slate-900 mt-1">28</h3>
      </div>

      <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-center mb-4">
          <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round"></path></svg>
          </span>
          <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">+11</span>
        </div>
        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Completed</p>
        <h3 class="text-3xl font-bold text-slate-900 mt-1">45</h3>
      </div>

      <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-center mb-4">
          <span class="p-2 bg-red-50 text-red-600 rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"></path></svg>
          </span>
        </div>
        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider text-red-500">Overdue</p>
        <h3 class="text-3xl font-bold text-slate-900 mt-1">07</h3>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2 bg-white p-8 rounded-3xl border border-slate-200/60 shadow-sm">
        <div class="flex items-center justify-between mb-8">
          <h3 class="text-lg font-bold">Completion Rate</h3>
          <select class="text-xs font-semibold bg-slate-50 border-none rounded-lg focus:ring-0">
            <option>Last 7 Days</option>
            <option>Last 30 Days</option>
          </select>
        </div>
        
        <div class="h-64 flex items-end justify-between relative group/chart">
          <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
            <div class="border-b border-slate-100 w-full h-0"></div>
            <div class="border-b border-slate-100 w-full h-0"></div>
            <div class="border-b border-slate-100 w-full h-0"></div>
            <div class="border-b border-slate-100 w-full h-0"></div>
          </div>

          <div class="flex flex-col items-center gap-4 z-10 w-full">
            <div class="flex items-end gap-1.5 h-48">
              <div class="w-5 bg-blue-500/90 rounded-t-lg transition-all hover:bg-blue-600 h-[60%]"></div>
              <div class="w-5 bg-emerald-400/90 rounded-t-lg transition-all hover:bg-emerald-500 h-[80%]"></div>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Mon</span>
          </div>
          <div class="flex flex-col items-center gap-4 z-10 w-full">
            <div class="flex items-end gap-1.5 h-48">
              <div class="w-5 bg-blue-500/90 rounded-t-lg h-[80%]"></div>
              <div class="w-5 bg-emerald-400/90 rounded-t-lg h-[95%]"></div>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Tue</span>
          </div>
          <div class="flex flex-col items-center gap-4 z-10 w-full">
            <div class="flex items-end gap-1.5 h-48">
              <div class="w-5 bg-blue-500/90 rounded-t-lg h-[40%]"></div>
              <div class="w-5 bg-emerald-400/90 rounded-t-lg h-[55%]"></div>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Wed</span>
          </div>
          <div class="flex flex-col items-center gap-4 z-10 w-full">
            <div class="flex items-end gap-1.5 h-48">
              <div class="w-5 bg-blue-500/90 rounded-t-lg h-[90%]"></div>
              <div class="w-5 bg-emerald-400/90 rounded-t-lg h-[100%]"></div>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Thu</span>
          </div>
          <div class="flex flex-col items-center gap-4 z-10 w-full">
            <div class="flex items-end gap-1.5 h-48">
              <div class="w-5 bg-blue-500/90 rounded-t-lg h-[70%]"></div>
              <div class="w-5 bg-emerald-400/90 rounded-t-lg h-[85%]"></div>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Fri</span>
          </div>
        </div>
      </div>

      <div class="bg-white p-8 rounded-3xl border border-slate-200/60 shadow-sm flex flex-col items-center justify-center">
        <h3 class="text-lg font-bold self-start mb-10">Task Status</h3>
        <div class="relative w-44 h-44 rounded-full flex items-center justify-center" style="background: conic-gradient(#10b981 0% 56%, #3b82f6 56% 91%, #ef4444 91% 100%);">
          <div class="w-32 h-32 bg-white rounded-full flex flex-col items-center justify-center shadow-inner">
            <span class="text-2xl font-black text-slate-800">80</span>
            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Total</span>
          </div>
        </div>
        
        <div class="mt-10 space-y-3 w-full">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
              <span class="text-sm font-medium text-slate-600">Completed</span>
            </div>
            <span class="text-sm font-bold">56%</span>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-2 h-2 rounded-full bg-blue-500"></div>
              <span class="text-sm font-medium text-slate-600">Active</span>
            </div>
            <span class="text-sm font-bold">35%</span>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-2 h-2 rounded-full bg-red-500"></div>
              <span class="text-sm font-medium text-slate-600">Overdue</span>
            </div>
            <span class="text-sm font-bold">9%</span>
          </div>
        </div>
      </div>
    </div>
 
  <section class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
    <h2 class="text-xl font-bold mb-8 text-slate-800">Project Progress</h2>
    
    <div class="space-y-8">
      <div>
        <div class="flex justify-between items-center mb-2">
          <span class="text-sm font-semibold text-slate-600 tracking-tight">Design System</span>
          <span class="text-sm font-bold text-slate-400">85%</span>
        </div>
        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
          <div class="bg-blue-600 h-full w-[85%] rounded-full transition-all duration-500"></div>
        </div>
      </div>

      <div>
        <div class="flex justify-between items-center mb-2">
          <span class="text-sm font-semibold text-slate-600 tracking-tight">Mobile App</span>
          <span class="text-sm font-bold text-slate-400">60%</span>
        </div>
        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
          <div class="bg-blue-600 h-full w-[60%] rounded-full transition-all duration-500"></div>
        </div>
      </div>

      <div>
        <div class="flex justify-between items-center mb-2">
          <span class="text-sm font-semibold text-slate-600 tracking-tight">Website Redesign</span>
          <span class="text-sm font-bold text-slate-400">40%</span>
        </div>
        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
          <div class="bg-blue-600 h-full w-[40%] rounded-full transition-all duration-500"></div>
        </div>
      </div>

      <div>
        <div class="flex justify-between items-center mb-2">
          <span class="text-sm font-semibold text-slate-600 tracking-tight">API Integration</span>
          <span class="text-sm font-bold text-slate-400">95%</span>
        </div>
        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
          <div class="bg-blue-600 h-full w-[95%] rounded-full transition-all duration-500"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
    <h2 class="text-xl font-bold mb-8 text-slate-800">Team Performance Summary</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <p class="text-sm font-medium text-slate-500 mb-2">Average Completion Rate</p>
        <p class="text-3xl font-bold text-slate-900 tracking-tight">87%</p>
      </div>
      
      <div>
        <p class="text-sm font-medium text-slate-500 mb-2">On-Time Delivery</p>
        <p class="text-3xl font-bold text-slate-900 tracking-tight">92%</p>
      </div>

      <div>
        <p class="text-sm font-medium text-slate-500 mb-2">Active Team Members</p>
        <p class="text-3xl font-bold text-slate-900 tracking-tight">15</p>
      </div>
    </div>
  </section>

    </main>
    
</body>
</html>