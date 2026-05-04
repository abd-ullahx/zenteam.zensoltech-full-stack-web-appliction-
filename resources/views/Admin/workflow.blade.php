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
    
    <header class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Workflow Management</h1>
        <p class="text-sm text-slate-500">Configure approval workflows and stages</p>
      </div>
      <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 text-sm font-semibold transition-colors shadow-sm">
        <span class="text-lg leading-none">+</span> Create Workflow
      </button>
    </header>

    <div class="space-y-4 mb-10">
      
      <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <div class="flex justify-between items-start mb-6">
          <div class="flex gap-4">
            <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
            </div>
            <div>
              <h2 class="font-bold text-slate-800">Candidate Onboarding</h2>
              <p class="text-xs text-slate-400">12 active processes</p>
            </div>
          </div>
          <div class="flex gap-3 text-slate-400">
            <button class="hover:text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            <button class="hover:text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Application</div>
          <div class="h-px bg-slate-200 w-8"></div>
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Review</div>
          <div class="h-px bg-slate-200 w-8"></div>
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Interview</div>
          <div class="h-px bg-slate-200 w-8"></div>
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Offer</div>
        </div>
      </section>

      <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <div class="flex justify-between items-start mb-6">
          <div class="flex gap-4">
            <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
               <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div>
              <h2 class="font-bold text-slate-800">Leave Approval</h2>
              <p class="text-xs text-slate-400">18 active processes</p>
            </div>
          </div>
          <div class="flex gap-3 text-slate-400">
            <button class="hover:text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            <button class="hover:text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Request</div>
          <div class="h-px bg-slate-200 w-8"></div>
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Manager Review</div>
          <div class="h-px bg-slate-200 w-8"></div>
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">HR Approval</div>
          <div class="h-px bg-slate-200 w-8"></div>
          <div class="bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium flex-1 text-center">Approved</div>
        </div>
      </section>

    </div>

    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
      <h3 class="font-bold text-slate-800 mb-4">Workflow Rules</h3>
      
      <div class="space-y-4">
        <div class="flex items-center justify-between p-4 border border-slate-100 rounded-xl bg-slate-50/50">
          <div>
            <p class="text-sm font-bold text-slate-700">Auto-approve leaves less than 2 days</p>
            <p class="text-xs text-slate-500">Automatically approve leave requests for 1-2 days without manager review</p>
          </div>
          <div class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full bg-indigo-600 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
            <span class="translate-x-5 pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 ml-0.5"></span>
          </div>
        </div>

        <div class="flex items-center justify-between p-4 border border-slate-100 rounded-xl bg-slate-50/50">
          <div>
            <p class="text-sm font-bold text-slate-700">Require HR approval for role changes</p>
            <p class="text-xs text-slate-500">All role changes must be approved by HR department</p>
          </div>
          <div class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full bg-indigo-600 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
            <span class="translate-x-5 pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 ml-0.5"></span>
          </div>
        </div>
      </div>
    </section>

  </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>