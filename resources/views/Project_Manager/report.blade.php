<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>
<body>

    @include('Project_Manager.sidebar')
    <main class="pt-[90px] lg:ml-[280px] p-6">
<main class="min-h-screen bg-gray-50 p-6 font-sans text-slate-800">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-bold text-slate-900">Reports</h1>
      <p class="text-sm text-slate-500">Analyze project and team performance</p>
    </div>
    <button class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
      </svg>
      Export Report
    </button>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
      <p class="text-sm text-slate-500 font-medium mb-2">Total Projects</p>
      <h2 class="text-3xl font-bold mb-1">24</h2>
      <p class="text-emerald-500 text-sm font-semibold">+12% from last month</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
      <p class="text-sm text-slate-500 font-medium mb-2">Completion Rate</p>
      <h2 class="text-3xl font-bold mb-1">87%</h2>
      <p class="text-emerald-500 text-sm font-semibold">+5% from last month</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
      <p class="text-sm text-slate-500 font-medium mb-2">Team Productivity</p>
      <h2 class="text-3xl font-bold mb-1">92%</h2>
      <p class="text-emerald-500 text-sm font-semibold">+3% from last month</p>
    </div>
  </div>

  <div class="space-y-6">
    
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
      <h3 class="text-md font-bold mb-6">Project Performance</h3>
      <div class="relative h-64 w-full flex items-end justify-between px-4 border-b border-l border-slate-200">
        <div class="flex flex-col items-center gap-1 w-full">
            <div class="flex items-end gap-1 h-40">
                <div class="w-4 bg-emerald-500 rounded-t h-1/2"></div> <div class="w-4 bg-red-500 rounded-t h-1/6"></div>
            </div>
            <span class="text-xs text-slate-400">Jan</span>
        </div>
        <div class="flex flex-col items-center gap-1 w-full">
            <div class="flex items-end gap-1 h-40">
                <div class="w-4 bg-emerald-500 rounded-t h-3/4"></div> <div class="w-4 bg-red-500 rounded-t h-[10%]"></div>
            </div>
            <span class="text-xs text-slate-400">Feb</span>
        </div>
        <div class="flex flex-col items-center gap-1 w-full">
            <div class="flex items-end gap-1 h-40">
                <div class="w-4 bg-emerald-500 rounded-t h-[60%]"></div> <div class="w-4 bg-red-500 rounded-t h-1/4"></div>
            </div>
            <span class="text-xs text-slate-400">Mar</span>
        </div>
        <div class="flex flex-col items-center gap-1 w-full">
            <div class="flex items-end gap-1 h-40">
                <div class="w-4 bg-emerald-500 rounded-t h-[90%]"></div> <div class="w-4 bg-red-500 rounded-t h-[10%]"></div>
            </div>
            <span class="text-xs text-slate-400">Apr</span>
        </div>
        <div class="flex flex-col items-center gap-1 w-full">
            <div class="flex items-end gap-1 h-40">
                <div class="w-4 bg-emerald-500 rounded-t h-[80%]"></div> <div class="w-4 bg-red-500 rounded-t h-[15%]"></div>
            </div>
            <span class="text-xs text-slate-400">May</span>
        </div>
        <div class="flex flex-col items-center gap-1 w-full">
            <div class="flex items-end gap-1 h-40">
                <div class="w-4 bg-emerald-500 rounded-t h-full"></div> <div class="w-4 bg-red-500 rounded-t h-[10%]"></div>
            </div>
            <span class="text-xs text-slate-400">Jun</span>
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-4 text-xs font-medium">
        <div class="flex items-center gap-1"><span class="w-3 h-3 bg-emerald-500 rounded-sm"></span> Completed</div>
        <div class="flex items-center gap-1"><span class="w-3 h-3 bg-red-500 rounded-sm"></span> Delayed</div>
      </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
      <h3 class="text-md font-bold mb-6">Team Productivity Trend</h3>
      <div class="relative h-48 w-full border-b border-l border-slate-200">
        <svg viewBox="0 0 400 100" class="absolute inset-0 h-full w-full overflow-visible">
            <path d="M0,60 Q50,55 100,50 T200,45 T300,55 T400,30" fill="none" stroke="#4f46e5" stroke-width="2" />
            <circle cx="0" cy="60" r="3" fill="white" stroke="#4f46e5" stroke-width="2" />
            <circle cx="133" cy="48" r="3" fill="white" stroke="#4f46e5" stroke-width="2" />
            <circle cx="266" cy="55" r="3" fill="white" stroke="#4f46e5" stroke-width="2" />
            <circle cx="400" cy="30" r="3" fill="white" stroke="#4f46e5" stroke-width="2" />
        </svg>
      </div>
      <div class="flex justify-between mt-2 text-[10px] text-slate-400 px-2">
        <span>Week 1</span>
        <span>Week 2</span>
        <span>Week 3</span>
        <span>Week 4</span>
      </div>
      <div class="flex justify-center gap-4 mt-6 text-xs font-medium text-indigo-600">
        <div class="flex items-center gap-1">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
            Tasks Completed
        </div>
      </div>
    </div>

  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
  
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
    <h3 class="text-lg font-bold text-slate-900 mb-6">Top Performers</h3>
    <ul class="space-y-5">
      <li class="flex justify-between items-center">
        <div class="flex items-center gap-3">
          <span class="text-slate-400 w-4">1.</span>
          <span class="font-medium text-slate-700">Mike Chen</span>
        </div>
        <span class="text-slate-500 text-sm">58 tasks</span>
      </li>
      <li class="flex justify-between items-center">
        <div class="flex items-center gap-3">
          <span class="text-slate-400 w-4">2.</span>
          <span class="font-medium text-slate-700">Jessica Martinez</span>
        </div>
        <span class="text-slate-500 text-sm">63 tasks</span>
      </li>
      <li class="flex justify-between items-center">
        <div class="flex items-center gap-3">
          <span class="text-slate-400 w-4">3.</span>
          <span class="font-medium text-slate-700">David Lee</span>
        </div>
        <span class="text-slate-500 text-sm">47 tasks</span>
      </li>
      <li class="flex justify-between items-center">
        <div class="flex items-center gap-3">
          <span class="text-slate-400 w-4">4.</span>
          <span class="font-medium text-slate-700">Sarah Johnson</span>
        </div>
        <span class="text-slate-500 text-sm">42 tasks</span>
      </li>
    </ul>
  </div>

  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 relative overflow-hidden">
    <h3 class="text-lg font-bold text-slate-900 mb-6">Project Status Summary</h3>
    
    <div class="space-y-6">
      <div>
        <div class="flex justify-between mb-2">
          <span class="text-sm font-medium text-slate-700">On Track</span>
          <span class="text-sm text-slate-500">18 projects</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-2">
          <div class="bg-emerald-500 h-2 rounded-full" style="width: 75%"></div>
        </div>
      </div>

      <div>
        <div class="flex justify-between mb-2">
          <span class="text-sm font-medium text-slate-700">At Risk</span>
          <span class="text-sm text-slate-500">4 projects</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-2">
          <div class="bg-amber-500 h-2 rounded-full" style="width: 17%"></div>
        </div>
      </div>

      <div>
        <div class="flex justify-between mb-2">
          <span class="text-sm font-medium text-slate-700">Delayed</span>
          <span class="text-sm text-slate-500">2 projects</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-2">
          <div class="bg-red-500 h-2 rounded-full" style="width: 8%"></div>
        </div>
      </div>
    </div>

    <div class="absolute bottom-2 right-4 opacity-20 pointer-events-none select-none text-right">
      <p class="text-[10px] text-slate-400">Activate Windows</p>
      <p class="text-[8px] text-slate-400">Go to Settings to activate Windows.</p>
    </div>
  </div>

</div>
</main>
</main>
</body>
</html>