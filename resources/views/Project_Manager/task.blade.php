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
   <main class="min-h-screen bg-slate-50 p-8 font-sans text-slate-900">
  <div class="max-w-7xl mx-auto flex justify-between items-start mb-8">
    <div>
      <h1 class="text-3xl font-bold tracking-tight">Tasks</h1>
      <p class="text-slate-500 mt-1">Organize and track your team's tasks</p>
    </div>
    <div class="flex items-center gap-4">
      
      <button 
        onclick="toggleModal(true)"
        class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-semibold transition-colors shadow-sm"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
        New Task
    </button>
    </div>
  </div>

<!-- add task form -->
<div id="modalOverlay" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
  
  <div class="bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
    
    <div class="flex items-center justify-between p-6 border-b border-slate-100">
      <h2 class="text-xl font-bold text-slate-800">Create New Task</h2>
      <button onclick="toggleModal(false)" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
      </button>
    </div>

    <form class="p-6 space-y-4">
      
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1.5">Task Title</label>
        <input type="text" placeholder="Enter task title" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-300">
      </div>

      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1.5">Description</label>
        <textarea rows="3" placeholder="Enter task description" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-300"></textarea>
      </div>

      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1.5">Assign To</label>
        <select class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none text-slate-600">
          <option value="" disabled selected>Select team member</option>
          <option value="emily">Emily Davis</option>
          <option value="david">David Lee</option>
          <option value="sarah">Sarah Johnson</option>
          <option value="mike">Mike Chen</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1.5">Priority</label>
        <select class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-600">
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1.5">Due Date</label>
        <input type="date" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-600">
      </div>

      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1.5">Status</label>
        <select class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-600">
          <option value="todo">To Do</option>
          <option value="inprogress">In Progress</option>
          <option value="done">Done</option>
        </select>
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-sm transition-colors">
          Create Task
        </button>
        <button type="button" onclick="toggleModal(false)" class="flex-1 bg-white border border-slate-200 text-slate-600 font-bold py-3 rounded-lg hover:bg-slate-50 transition-colors">
          Cancel
        </button>
      </div>
      
    </form>
  </div>
</div>



  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <div class="flex flex-col gap-4">
      <div class="bg-slate-200/60 rounded-xl p-3 text-center border border-slate-200">
        <h2 class="font-bold text-slate-700">To Do</h2>
        <span class="text-slate-500 text-sm">2</span>
      </div>
      
      <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-bold text-lg text-slate-800">Write API documentation</h3>
          <span class="px-2 py-0.5 rounded text-xs font-medium bg-orange-50 text-orange-600 border border-orange-100 uppercase">medium</span>
        </div>
        <p class="text-slate-500 text-sm mb-4">Document all API endpoints</p>
        <div class="flex justify-between items-center text-slate-400">
          <div class="flex items-center gap-1.5 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Emily Davis
          </div>
          <div class="flex items-center gap-1.5 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            4/5/2026
          </div>
        </div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm border-l-4 border-l-red-100">
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-bold text-lg text-slate-800">Setup CI/CD pipeline</h3>
          <span class="px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-600 border border-red-100 uppercase">high</span>
        </div>
        <p class="text-slate-500 text-sm mb-4">Configure automated testing and deployment</p>
        <div class="flex justify-between items-center">
          <div class="flex items-center gap-1.5 text-xs text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            David Lee
          </div>
          <div class="flex items-center gap-1.5 text-xs text-red-500 font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="bg-red-50 rounded-full p-0.5 border border-red-200"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            3/27/2026
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-col gap-4">
      <div class="bg-blue-100/40 rounded-xl p-3 text-center border border-blue-100">
        <h2 class="font-bold text-slate-700">In Progress</h2>
        <span class="text-slate-500 text-sm">2</span>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-bold text-lg text-slate-800">Design homepage mockup</h3>
          <span class="px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-600 border border-red-100 uppercase">high</span>
        </div>
        <p class="text-slate-500 text-sm mb-4">Create wireframes and high-fidelity mockups</p>
        <div class="flex justify-between items-center">
          <div class="flex items-center gap-1.5 text-xs text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Sarah Johnson
          </div>
          <div class="flex items-center gap-1.5 text-xs text-red-500 font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="bg-red-50 rounded-full p-0.5 border border-red-200"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            3/28/2026
          </div>
        </div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-bold text-lg text-slate-800">Implement authentication</h3>
          <span class="px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-600 border border-red-100 uppercase">high</span>
        </div>
        <p class="text-slate-500 text-sm mb-4">Set up user login and registration</p>
        <div class="flex justify-between items-center">
          <div class="flex items-center gap-1.5 text-xs text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Mike Chen
          </div>
          <div class="flex items-center gap-1.5 text-xs text-red-500 font-medium">
             <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="bg-red-50 rounded-full p-0.5 border border-red-200"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            3/30/2026
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-col gap-4">
      <div class="bg-emerald-50 rounded-xl p-3 text-center border border-emerald-100">
        <h2 class="font-bold text-slate-700">Done</h2>
        <span class="text-slate-500 text-sm">2</span>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm opacity-90">
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-bold text-lg text-slate-800">User testing session</h3>
          <span class="px-2 py-0.5 rounded text-xs font-medium bg-orange-50 text-orange-600 border border-orange-100 uppercase">medium</span>
        </div>
        <p class="text-slate-500 text-sm mb-4">Conduct usability testing with 10 users</p>
        <div class="flex justify-between items-center text-slate-400">
          <div class="flex items-center gap-1.5 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Sarah Johnson
          </div>
          <div class="flex items-center gap-1.5 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            4/10/2026
          </div>
        </div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm opacity-90">
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-bold text-lg text-slate-800">Database optimization</h3>
          <span class="px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-600 border border-emerald-100 uppercase">low</span>
        </div>
        <p class="text-slate-500 text-sm mb-4">Improve query performance</p>
        <div class="flex justify-between items-center text-slate-400">
          <div class="flex items-center gap-1.5 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Mike Chen
          </div>
          <div class="flex items-center gap-1.5 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            4/15/2026
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

    </main>
</body>

</html>

<script>
  function toggleModal(show) {
    const modal = document.getElementById('modalOverlay');
    if (show) {
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden'; // Prevent scrolling background
    } else {
      modal.classList.add('hidden');
      document.body.style.overflow = 'auto';
    }
  }
</script>