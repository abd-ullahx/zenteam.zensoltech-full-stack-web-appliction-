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
  <div class="mb-8 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold">Reports & Analytics</h1>
      <p class="text-sm text-gray-500">View system-wide reports and analytics</p>
    </div>
    <button class="flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
      <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="box-arrow-down-24"></path></svg>
      Export Report
    </button>
  </div>

  <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
      </div>
      <div class="text-2xl font-bold">1,248</div>
      <div class="text-sm text-gray-500">Total Employees</div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-green-50 text-green-600">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
      </div>
      <div class="text-2xl font-bold">96%</div>
      <div class="text-sm text-gray-500">Avg Attendance</div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      </div>
      <div class="text-2xl font-bold">600</div>
      <div class="text-sm text-gray-500">Leave Days Used</div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-50 text-yellow-600">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
      </div>
      <div class="text-2xl font-bold">5</div>
      <div class="text-sm text-gray-500">Departments</div>
    </div>
  </div>

  <div class="space-y-6">
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <h3 class="mb-6 font-semibold">Employees by Department</h3>
      <div class="relative h-64 w-full border-b border-l border-gray-200">
        <div class="absolute bottom-0 flex w-full items-end justify-around px-4 pb-2">
          <div class="flex flex-col items-center gap-2">
            <div class="w-16 rounded-t bg-indigo-500" style="height: 200px;"></div>
            <span class="text-xs text-gray-500">Engineering</span>
          </div>
          <div class="flex flex-col items-center gap-2">
            <div class="w-16 rounded-t bg-indigo-500" style="height: 140px;"></div>
            <span class="text-xs text-gray-500">Sales</span>
          </div>
          <div class="flex flex-col items-center gap-2">
            <div class="w-16 rounded-t bg-indigo-500" style="height: 90px;"></div>
            <span class="text-xs text-gray-500">Marketing</span>
          </div>
          <div class="flex flex-col items-center gap-2">
            <div class="w-16 rounded-t bg-indigo-500" style="height: 40px;"></div>
            <span class="text-xs text-gray-500">HR</span>
          </div>
          <div class="flex flex-col items-center gap-2">
            <div class="w-16 rounded-t bg-indigo-500" style="height: 65px;"></div>
            <span class="text-xs text-gray-500">Finance</span>
          </div>
        </div>
      </div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <h3 class="mb-6 font-semibold">Attendance Trend</h3>
      <div class="relative h-48 w-full border-b border-l border-gray-100">
        <div class="absolute inset-0 flex flex-col justify-between">
          <div class="border-t border-gray-50 w-full h-0"></div>
          <div class="border-t border-gray-50 w-full h-0"></div>
          <div class="border-t border-gray-50 w-full h-0"></div>
          <div class="border-t border-gray-50 w-full h-0"></div>
        </div>
        <svg class="absolute inset-0 h-full w-full overflow-visible" preserveAspectRatio="none">
          <polyline
            fill="none"
            stroke="#10B981"
            stroke-width="2"
            points="0,20 100,15 200,18 300,10 400,15 500,5"
            class="w-full"
            vector-effect="non-scaling-stroke"
          />
        </svg>
        <div class="absolute -bottom-6 flex w-full justify-between text-[10px] text-gray-400">
          <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
  
  <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
    <h3 class="mb-4 font-semibold text-gray-800">Leave Distribution</h3>
    <div class="relative flex h-64 items-center justify-center">
      <div class="relative h-48 w-48 rounded-full shadow-inner" 
           style="background: conic-gradient(#8b5cf6 0% 50%, #4f46e5 50% 75%, #10b981 75% 85%, #f59e0b 85% 100%);">
        
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 rounded border bg-white px-3 py-1 text-xs font-medium shadow-md">
          Vacation: 312
        </div>
      </div>
      
      <span class="absolute left-4 top-1/2 text-xs font-medium text-indigo-400">Vacation</span>
      <span class="absolute right-8 top-12 text-xs font-medium text-indigo-600">Sick Leave</span>
      <span class="absolute bottom-10 right-10 text-xs font-medium text-emerald-500">Personal</span>
      <span class="absolute bottom-20 right-4 text-xs font-medium text-amber-500">Others</span>
    </div>
  </div>

  <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
    <h3 class="mb-6 font-semibold text-gray-800">Quick Report Actions</h3>
    <div class="space-y-3">
      
      <button class="flex w-full items-center gap-4 rounded-lg border border-gray-50 p-4 text-left transition hover:bg-gray-50 hover:shadow-sm">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-gray-900">Monthly Attendance Report</p>
          <p class="text-xs text-gray-500">Generate monthly attendance summary</p>
        </div>
      </button>

      <button class="flex w-full items-center gap-4 rounded-lg border border-gray-50 p-4 text-left transition hover:bg-gray-50 hover:shadow-sm">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-gray-900">Leave Analysis Report</p>
          <p class="text-xs text-gray-500">Analyze leave patterns and usage</p>
        </div>
      </button>

      <button class="flex w-full items-center gap-4 rounded-lg border border-gray-50 p-4 text-left transition hover:bg-gray-50 hover:shadow-sm">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-gray-900">Workforce Statistics</p>
          <p class="text-xs text-gray-500">View comprehensive workforce data</p>
        </div>
      </button>

      <button class="flex w-full items-center gap-4 rounded-lg border border-gray-50 p-4 text-left transition hover:bg-gray-50 hover:shadow-sm">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-gray-900">Department Performance</p>
          <p class="text-xs text-gray-500">Compare department metrics</p>
        </div>
      </button>

    </div>
  </div>
</div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>