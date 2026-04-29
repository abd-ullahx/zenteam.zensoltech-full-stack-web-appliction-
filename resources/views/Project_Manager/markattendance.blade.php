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

  <div class="w-full max-w-md bg-white rounded-xl shadow-lg border border-gray-100 p-8">
    
    <div class="flex flex-col items-center mb-8">
      <div class="w-16 h-16 bg-teal-50 rounded-full flex items-center justify-center mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <h1 class="text-2xl font-semibold text-gray-800">Manual Attendance Entry</h1>
      <p class="text-sm text-gray-500 mt-1">For missed check-ins or corrections</p>
    </div>

    <form class="space-y-5">
      <div>
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Date</label>
        <input type="date" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all" />
      </div>

      <div>
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Check In Time</label>
        <input type="time" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all" />
      </div>

      <div>
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Check Out Time</label>
        <input type="time" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all" />
      </div>

      <div>
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Reason</label>
        <textarea rows="3" placeholder="Enter reason for manual entry" class="w-full px-4 py-3 border border-gray-200 rounded-lg placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all resize-none"></textarea>
      </div>

      <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold py-3 rounded-lg transition-colors shadow-md">
        Submit Manual Entry
      </button>

      <div class="bg-orange-50 border border-orange-100 rounded-lg py-2 px-4 text-center">
        <p class="text-xs text-orange-400 font-medium italic">
          Manual entries require manager approval
        </p>
      </div>
    </form>
  </div>
  <section class="w-full max-w-4xl mx-auto mt-8 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
  <div class="px-8 py-6">
    <h2 class="text-xl font-semibold text-gray-800">Recent Attendance</h2>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-gray-50 border-y border-gray-100">
          <th class="px-8 py-4 text-xs font-bold text-gray-700 uppercase tracking-wider">Date</th>
          <th class="px-4 py-4 text-xs font-bold text-gray-700 uppercase tracking-wider">Check In</th>
          <th class="px-4 py-4 text-xs font-bold text-gray-700 uppercase tracking-wider">Check Out</th>
          <th class="px-4 py-4 text-xs font-bold text-gray-700 uppercase tracking-wider">Total Hours</th>
          <th class="px-8 py-4 text-xs font-bold text-gray-700 uppercase tracking-wider text-right">Type</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100">
        <tr class="hover:bg-gray-50/50 transition-colors">
          <td class="px-8 py-5 text-sm font-medium text-gray-600">Today</td>
          <td class="px-4 py-5 text-sm text-gray-400">--</td>
          <td class="px-4 py-5 text-sm text-gray-400">--</td>
          <td class="px-4 py-5 text-sm text-gray-400">--</td>
          <td class="px-8 py-5 text-right">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-teal-50 text-teal-600">Auto</span>
          </td>
        </tr>

        <tr class="hover:bg-gray-50/50 transition-colors">
          <td class="px-8 py-5 text-sm font-medium text-gray-600 leading-tight">
            Mon,<br><span class="text-xs text-gray-400">Mar 24</span>
          </td>
          <td class="px-4 py-5 text-sm">
            <div class="text-gray-700">09:00</div>
            <div class="text-[10px] font-bold text-blue-600">AM</div>
          </td>
          <td class="px-4 py-5 text-sm">
            <div class="text-gray-700">06:00</div>
            <div class="text-[10px] font-bold text-blue-600">PM</div>
          </td>
          <td class="px-4 py-5 text-sm text-orange-500 font-medium">9.0 hrs</td>
          <td class="px-8 py-5 text-right">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-teal-50 text-teal-600">Auto</span>
          </td>
        </tr>

        <tr class="hover:bg-gray-50/50 transition-colors">
          <td class="px-8 py-5 text-sm font-medium text-gray-600 leading-tight">
            Fri,<br><span class="text-xs text-gray-400">Mar 21</span>
          </td>
          <td class="px-4 py-5 text-sm">
            <div class="text-gray-700">09:30</div>
            <div class="text-[10px] font-bold text-blue-600">AM</div>
          </td>
          <td class="px-4 py-5 text-sm">
            <div class="text-gray-700">06:15</div>
            <div class="text-[10px] font-bold text-blue-600">PM</div>
          </td>
          <td class="px-4 py-5 text-sm text-orange-500 font-medium">8.8 hrs</td>
          <td class="px-8 py-5 text-right">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-cyan-50 text-cyan-600">Manual</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

</main>
</body>
</html>