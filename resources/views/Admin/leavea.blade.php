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
      <h1 class="text-2xl font-bold tracking-tight text-slate-800">Leave Management</h1>
      <p class="text-sm text-slate-500">Manage leave policies and requests</p>
    </div>
    <button class="flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 shadow-sm">
      <span class="text-lg">+</span> Add Policy
    </button>
  </div>

  <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
    <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-orange-50 text-orange-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
      </div>
      <div class="text-3xl font-bold text-slate-800">18</div>
      <div class="text-sm font-medium text-slate-400">Pending Requests</div>
    </div>

    <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
      </div>
      <div class="text-3xl font-bold text-slate-800">124</div>
      <div class="text-sm font-medium text-slate-400">Approved This Month</div>
    </div>

    <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-red-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
      </div>
      <div class="text-3xl font-bold text-slate-800">6</div>
      <div class="text-sm font-medium text-slate-400">Rejected This Month</div>
    </div>
  </div>

  <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
    <h2 class="mb-6 text-lg font-bold text-slate-800">Leave Requests</h2>
    
    <div class="space-y-4">
      <div class="relative rounded-xl border border-slate-100 p-5 transition hover:border-indigo-100">
        <div class="flex items-start justify-between">
          <div class="flex gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 font-bold text-white">J</div>
            <div>
              <h3 class="font-bold text-slate-800">John Doe</h3>
              <span class="inline-block rounded-full bg-indigo-50 px-3 py-0.5 text-xs font-semibold text-indigo-600">Sick Leave</span>
            </div>
          </div>
          <div class="flex flex-col items-end gap-2">
            <span class="rounded bg-orange-50 px-3 py-1 text-xs font-bold text-orange-500">Pending</span>
            <div class="flex gap-2">
              <button class="rounded-lg bg-emerald-500 px-4 py-1.5 text-sm font-bold text-white shadow-md hover:bg-emerald-600">Approve</button>
              <button class="rounded-lg bg-red-500 px-4 py-1.5 text-sm font-bold text-white shadow-md hover:bg-red-600">Reject</button>
            </div>
          </div>
        </div>
        
        <div class="mt-6 grid grid-cols-3 gap-4 text-sm">
          <div>
            <p class="text-slate-400">Start Date</p>
            <p class="font-bold text-slate-700">2024-06-25</p>
          </div>
          <div>
            <p class="text-slate-400">End Date</p>
            <p class="font-bold text-slate-700">2024-06-26</p>
          </div>
          <div>
            <p class="text-slate-400">Duration</p>
            <p class="font-bold text-slate-700">2 days</p>
          </div>
        </div>
        <div class="mt-4">
          <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Reason</p>
          <p class="text-sm text-slate-600">Medical appointment</p>
        </div>
      </div>

      <div class="relative rounded-xl border border-slate-100 p-5 bg-slate-50/30">
        <div class="flex items-start justify-between">
          <div class="flex gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 font-bold text-white">J</div>
            <div>
              <h3 class="font-bold text-slate-800">Jane Smith</h3>
              <span class="inline-block rounded-full bg-blue-50 px-3 py-0.5 text-xs font-semibold text-blue-600">Vacation</span>
            </div>
          </div>
          <span class="rounded bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-600">Approved</span>
        </div>
        <div class="mt-6 grid grid-cols-3 gap-4 text-sm">
          <div>
            <p class="text-slate-400">Start Date</p>
            <p class="font-bold text-slate-700">2024-07-01</p>
          </div>
          <div>
            <p class="text-slate-400">End Date</p>
            <p class="font-bold text-slate-700">2024-07-05</p>
          </div>
          <div>
            <p class="text-slate-400">Duration</p>
            <p class="font-bold text-slate-700">5 days</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-8 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
  <h2 class="mb-6 text-lg font-bold text-slate-800">Leave Policies</h2>

  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead>
        <tr class="border-b border-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-400">
          <th class="pb-4 pl-2">Leave Type</th>
          <th class="pb-4">Days Per Year</th>
          <th class="pb-4">Carry Forward</th>
          <th class="pb-4 text-right pr-4">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        <tr class="group hover:bg-slate-50/50 transition-colors">
          <td class="py-4 pl-2 font-medium text-slate-700">Sick Leave</td>
          <td class="py-4 text-slate-600">12</td>
          <td class="py-4">
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-600">Yes</span>
          </td>
          <td class="py-4 text-right pr-2">
            <button class="rounded-md border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Edit</button>
          </td>
        </tr>

        <tr class="group hover:bg-slate-50/50 transition-colors">
          <td class="py-4 pl-2 font-medium text-slate-700">Vacation</td>
          <td class="py-4 text-slate-600">20</td>
          <td class="py-4">
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-600">Yes</span>
          </td>
          <td class="py-4 text-right pr-2">
            <button class="rounded-md border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Edit</button>
          </td>
        </tr>

        <tr class="group hover:bg-slate-50/50 transition-colors">
          <td class="py-4 pl-2 font-medium text-slate-700">Personal Leave</td>
          <td class="py-4 text-slate-600">5</td>
          <td class="py-4">
            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">No</span>
          </td>
          <td class="py-4 text-right pr-2">
            <button class="rounded-md border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Edit</button>
          </td>
        </tr>

        <tr class="group hover:bg-slate-50/50 transition-colors">
          <td class="py-4 pl-2 font-medium text-slate-700">Maternity Leave</td>
          <td class="py-4 text-slate-600">90</td>
          <td class="py-4">
            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">No</span>
          </td>
          <td class="py-4 text-right pr-2">
            <button class="rounded-md border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Edit</button>
          </td>
        </tr>

        <tr class="group hover:bg-slate-50/50 transition-colors">
          <td class="py-4 pl-2 font-medium text-slate-700">Paternity Leave</td>
          <td class="py-4 text-slate-600">15</td>
          <td class="py-4">
            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">No</span>
          </td>
          <td class="py-4 text-right pr-2">
            <button class="rounded-md border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Edit</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>