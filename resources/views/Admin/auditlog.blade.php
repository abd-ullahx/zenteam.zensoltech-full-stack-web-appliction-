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
      <h1 class="text-2xl font-bold text-slate-900">Audit Logs</h1>
      <p class="text-sm text-slate-500">Track all system activities and changes</p>
    </header>

    <div class="mb-6 rounded-xl bg-white p-6 shadow-sm border border-slate-100">
      <div class="mb-6 flex flex-wrap gap-3">
        <div class="relative flex-1 min-w-[140px]">
          <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </span>
          <input type="text" placeholder="Search" class="w-full rounded-lg border border-slate-200 py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20" />
        </div>
        
        <select class="rounded-lg border border-slate-200 px-4 py-2 text-sm focus:outline-none bg-white">
          <option>All Actions</option>
          <option>User Created</option>
          <option>Login Failed</option>
        </select>

        <input type="date" class="rounded-lg border border-slate-200 px-4 py-2 text-sm focus:outline-none text-slate-400" />
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead>
            <tr class="text-slate-500 border-b border-slate-50">
              <th class="pb-4 font-medium">Action</th>
              <th class="pb-4 font-medium">User</th>
              <th class="pb-4 font-medium">Target</th>
              <th class="pb-4 font-medium text-right">Timestamp</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr>
              <td class="py-4">
                <div class="flex items-center gap-2">
                  <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                  <span class="font-bold">User Created</span>
                </div>
              </td>
              <td class="py-4 text-slate-400 leading-tight">Admin<br/>User</td>
              <td class="py-4 text-slate-500">John Doe</td>
              <td class="py-4 text-right text-slate-400 leading-tight">2024-06-<br/>20 10:10:45</td>
            </tr>
            <tr>
              <td class="py-4">
                <div class="flex items-center gap-2">
                  <span class="h-2 w-2 rounded-full bg-blue-400"></span>
                  <span class="font-bold">Leave Approved</span>
                </div>
              </td>
              <td class="py-4 text-slate-400 leading-tight">HR<br/>Manager</td>
              <td class="py-4 text-slate-500 font-medium">Jane Smith - Vacation Leave</td>
              <td class="py-4 text-right text-slate-400 leading-tight">2024-06-<br/>20 11:15:22</td>
            </tr>
            <tr>
              <td class="py-4">
                <div class="flex items-center gap-2">
                  <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
                  <span class="font-bold">Role Changed</span>
                </div>
              </td>
              <td class="py-4 text-slate-400 leading-tight">Admin<br/>User</td>
              <td class="py-4 text-slate-500">Mike Johnson - Employee to PM</td>
              <td class="py-4 text-right text-slate-400 leading-tight">2024-06-<br/>20 14:20:10</td>
            </tr>
            <tr>
              <td class="py-4">
                <div class="flex items-center gap-2">
                  <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                  <span class="font-bold">Login Failed</span>
                </div>
              </td>
              <td class="py-4 text-slate-400 leading-tight">Unknown</td>
              <td class="py-4 text-slate-500 italic">admin@example.com</td>
              <td class="py-4 text-right text-slate-400 leading-tight">2024-06-<br/>20 15:45:30</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 h-1.5 w-full rounded-full bg-slate-100 relative">
        <div class="absolute h-full w-2/3 rounded-full bg-slate-400"></div>
      </div>

      <div class="mt-8 flex items-center justify-between">
        <p class="text-xs text-slate-400">Showing 5 of 2,456 logs</p>
        <div class="flex items-center gap-2">
          <button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Previous</button>
          <button class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-xs font-bold text-white">1</button>
          <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-xs font-medium hover:bg-slate-50">2</button>
          <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-xs font-medium hover:bg-slate-50">3</button>
          <button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Next</button>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
        <h3 class="mb-3 font-bold text-slate-800">Total Actions Today</h3>
        <p class="text-sm text-slate-400 leading-relaxed"><span class="block text-slate-500 font-medium">2,456 actions</span> logged</p>
      </div>
      <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
        <h3 class="mb-3 font-bold text-slate-800">Failed Actions</h3>
        <p class="text-sm text-slate-400 leading-relaxed"><span class="block text-slate-500 font-medium">12 failed</span> attempts</p>
      </div>
      <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
        <h3 class="mb-3 font-bold text-slate-800">Active Users</h3>
        <p class="text-sm text-slate-400 leading-relaxed"><span class="block text-slate-500 font-medium">342 users</span> active</p>
      </div>
    </div>
  </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>