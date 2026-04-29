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
   <main class="min-h-screen bg-gray-50 p-8 font-sans text-gray-700">
  <div class="mb-8 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Leave Management</h1>
      <p class="text-sm text-gray-500">Apply for leaves and track your requests</p>
    </div>
    <button class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
      <span class="text-lg">+</span> Apply Leave
    </button>
  </div>

  <div class="mb-10 grid grid-cols-1 gap-6 md:grid-cols-3">
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-700">Casual Leave</h2>
        <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
      </div>
      <div class="space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-gray-400">Total</span><span class="font-medium">12 days</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Used</span><span class="font-medium">3 days</span></div>
        <div class="mt-4 flex justify-between border-t pt-2">
          <span class="text-gray-400">Remaining</span>
          <span class="text-xl font-bold text-blue-600">9 days</span>
        </div>
      </div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-700">Sick Leave</h2>
        <svg class="h-5 w-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
      </div>
      <div class="space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-gray-400">Total</span><span class="font-medium">10 days</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Used</span><span class="font-medium">2 days</span></div>
        <div class="mt-4 flex justify-between border-t pt-2">
          <span class="text-gray-400">Remaining</span>
          <span class="text-xl font-bold text-emerald-600">8 days</span>
        </div>
      </div>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-700">Annual Leave</h2>
        <svg class="h-5 w-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
      </div>
      <div class="space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-gray-400">Total</span><span class="font-medium">20 days</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Used</span><span class="font-medium">5 days</span></div>
        <div class="mt-4 flex justify-between border-t pt-2">
          <span class="text-gray-400">Remaining</span>
          <span class="text-xl font-bold text-emerald-500">15 days</span>
        </div>
      </div>
    </div>
  </div>

  <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
    <div class="border-b border-gray-100 p-6">
      <h2 class="text-lg font-semibold text-slate-800">Leave Requests</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-slate-600 uppercase text-xs font-bold">
          <tr>
            <th class="px-6 py-4">Leave Type</th>
            <th class="px-6 py-4">Start Date</th>
            <th class="px-6 py-4">End Date</th>
            <th class="px-6 py-4 text-center">Days</th>
            <th class="px-6 py-4">Reason</th>
            <th class="px-6 py-4">Status</th>
            <th class="px-6 py-4">Applied On</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 font-medium">Casual Leave</td>
            <td class="px-6 py-4 text-gray-600">Apr 5, 2026</td>
            <td class="px-6 py-4 text-gray-600">Apr 7, 2026</td>
            <td class="px-6 py-4 text-center text-gray-600">3</td>
            <td class="px-6 py-4 text-gray-600">Personal work</td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600 ring-1 ring-inset ring-emerald-200">
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                Approved
              </span>
            </td>
            <td class="px-6 py-4 text-gray-500">Mar 20</td>
          </tr>
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 font-medium">Sick Leave</td>
            <td class="px-6 py-4 text-gray-600">Mar 15, 2026</td>
            <td class="px-6 py-4 text-gray-600">Mar 16, 2026</td>
            <td class="px-6 py-4 text-center text-gray-600">2</td>
            <td class="px-6 py-4 text-gray-600">Medical checkup</td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600 ring-1 ring-inset ring-emerald-200">
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                Approved
              </span>
            </td>
            <td class="px-6 py-4 text-gray-500">Mar 14</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</main>
</main>
</body>
</html>