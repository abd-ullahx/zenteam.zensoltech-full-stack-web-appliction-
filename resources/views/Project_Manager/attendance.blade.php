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
<main class="min-h-screen bg-gray-50 p-8 font-sans text-slate-700">
  <div class="max-w-6xl mx-auto">
    
    <header class="mb-8">
      <h1 class="text-2xl font-bold text-slate-800">My Attendance</h1>
      <p class="text-slate-500">View your attendance records and work hours</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      
      <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex justify-between">
        <div>
          <p class="text-slate-400 text-sm">Total Hours</p>
          <h2 class="text-3xl font-semibold mt-1">67.7</h2>
          <p class="text-slate-400 text-xs mt-1">This month</p>
        </div>
        <div class="text-blue-500 opacity-80">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex justify-between">
        <div>
          <p class="text-slate-400 text-sm">Present Days</p>
          <h2 class="text-3xl font-semibold mt-1">5</h2>
          <p class="text-slate-400 text-xs mt-1">On time</p>
        </div>
        <div class="text-emerald-500 opacity-80">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex justify-between">
        <div>
          <p class="text-slate-400 text-sm">Late Days</p>
          <h2 class="text-3xl font-semibold mt-1">2</h2>
          <p class="text-slate-400 text-xs mt-1">After 9:00 AM</p>
        </div>
        <div class="text-orange-400 opacity-80">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex justify-between">
        <div>
          <p class="text-slate-400 text-sm">Attendance Rate</p>
          <h2 class="text-3xl font-semibold mt-1">100%</h2>
          <p class="text-slate-400 text-xs mt-1">This month</p>
        </div>
        <div class="text-emerald-400 opacity-80">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </div>
    </div>

    <section class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
      <div class="p-6 border-b border-slate-50 flex justify-between items-center">
        <h3 class="font-bold text-slate-700">Attendance Records</h3>
        <select class="bg-slate-50 border border-slate-200 text-slate-600 text-sm rounded-lg p-2 focus:outline-none">
          <option>March 2026</option>
        </select>
      </div>
      
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 text-sm font-semibold uppercase tracking-wider">
          <tr>
            <th class="px-6 py-4">Date</th>
            <th class="px-6 py-4">Check In</th>
            <th class="px-6 py-4">Check Out</th>
            <th class="px-6 py-4">Hours</th>
            <th class="px-6 py-4">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          <tr class="hover:bg-slate-50/50 transition-colors">
            <td class="px-6 py-5 text-sm">Tue, Mar 24</td>
            <td class="px-6 py-5 text-sm">09:00 AM</td>
            <td class="px-6 py-5 text-sm">06:00 PM</td>
            <td class="px-6 py-5 text-sm font-medium">9.0 hrs</td>
            <td class="px-6 py-5">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">
                <svg class="mr-1.5 h-2 w-2 fill-emerald-600" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                Present
              </span>
            </td>
          </tr>
          <tr class="hover:bg-slate-50/50 transition-colors">
            <td class="px-6 py-5 text-sm">Mon, Mar 23</td>
            <td class="px-6 py-5 text-sm">09:15 AM</td>
            <td class="px-6 py-5 text-sm">06:05 PM</td>
            <td class="px-6 py-5 text-sm font-medium">8.8 hrs</td>
            <td class="px-6 py-5">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-50 text-orange-600">
                <svg class="mr-1.5 h-2 w-2 fill-orange-600" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                Late
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </section>
  </div>
</main>
</main>
</body>
</html>