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
    <title>Zen Teams | Admin Settings</title>
</head>
<body class="bg-dashboard">
    @include('Admin.header')
    @include('Admin.partials.flash-messages')
    
<main class="main-content p-3 p-lg-4">
    <div class="container-fluid">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Settings</h1>
                    <p class="text-muted mb-0">Configure system-wide settings and preferences</p>
                </div>
            </div>

            <!-- Settings Cards -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="p-2 bg-primary bg-opacity-10 rounded-3 me-3">
                                    <i class="fas fa-building text-primary"></i>
                                </div>
                                <h5 class="card-title mb-0 fw-semibold">Organization Details</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-uppercase">Organization Name</label>
                                    <input type="text" value="ZenTeams" class="form-control" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-uppercase">Tax ID</label>
                                    <input type="text" value="12-3456789" class="form-control" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-uppercase">Address</label>
                                    <input type="text" value="123 Business Street, City, State 12345" class="form-control" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-uppercase">Phone</label>
                                    <input type="text" value="+1 (555) 123-4567" class="form-control" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-uppercase">Email</label>
                                    <input type="email" value="info@zenteams.com" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="p-2 bg-success bg-opacity-10 rounded-3 me-3">
                                    <i class="fas fa-clock text-success"></i>
                                </div>
        <h2 class="text-lg font-semibold">Working Hours</h2>
      </div>

      <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="flex flex-col gap-1.5">
          <label class="text-xs font-bold text-gray-700">Start Time</label>
          <input type="text" value="09:00 AM" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm" />
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="text-xs font-bold text-gray-700">End Time</label>
          <input type="text" value="05:00 PM" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm" />
        </div>
      </div>

      <div>
        <label class="text-xs font-bold text-gray-700 block mb-3">Working Days</label>
        <div class="flex gap-4">
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Mon
          </label>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Tue
          </label>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Wed
          </label>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Thu
          </label>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Fri
          </label>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Sat
          </label>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" /> Sun
          </label>
        </div>
      </div>
    </section>
  </div>

  <main class="min-h-screen bg-gray-50 p-8 text-gray-800 font-sans">
  <div class="max-w-2xl mx-auto space-y-6">
    
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <div class="flex items-center gap-2 mb-6">
        <div class="p-2 bg-indigo-50 rounded-lg">
          <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <h2 class="text-lg font-semibold">Office Locations</h2>
      </div>

      <div class="space-y-4">
        <div class="p-4 border border-gray-100 rounded-xl bg-white flex justify-between items-start">
          <div>
            <h3 class="font-bold text-sm">Main Office</h3>
            <p class="text-gray-500 text-sm">123 Business Street, City</p>
            <p class="text-gray-400 text-xs mt-1">Geo-fence radius: 100 meters</p>
          </div>
          <button class="text-indigo-600 text-xs font-bold hover:underline">Edit</button>
        </div>

        <div class="p-4 border border-gray-100 rounded-xl bg-white flex justify-between items-start">
          <div>
            <h3 class="font-bold text-sm">Branch Office</h3>
            <p class="text-gray-500 text-sm">456 Commerce Avenue, City</p>
            <p class="text-gray-400 text-xs mt-1">Geo-fence radius: 100 meters</p>
          </div>
          <button class="text-indigo-600 text-xs font-bold hover:underline">Edit</button>
        </div>

        <button class="w-full py-3 border-2 border-dashed border-gray-200 rounded-xl text-indigo-600 text-sm font-semibold hover:bg-indigo-50 transition-colors">
          + Add New Location
        </button>
      </div>
    </section>

    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <div class="flex items-center gap-2 mb-6">
        <div class="p-2 bg-indigo-50 rounded-lg">
          <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
          </svg>
        </div>
        <h2 class="text-lg font-semibold">Notification Settings</h2>
      </div>

      <div class="space-y-3">
        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-xl">
          <div>
            <h3 class="font-bold text-sm">Email Notifications</h3>
            <p class="text-gray-400 text-xs">Receive email alerts for important events</p>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
          </label>
        </div>

        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-xl">
          <div>
            <h3 class="font-bold text-sm">Approval Notifications</h3>
            <p class="text-gray-400 text-xs">Get notified about pending approvals</p>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
          </label>
        </div>

        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-xl">
          <div>
            <h3 class="font-bold text-sm">System Alerts</h3>
            <p class="text-gray-400 text-xs">Receive critical system alerts</p>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
          </label>
        </div>
      </div>
    </section>

    <div class="flex justify-end pt-4">
      <button class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-semibold text-sm shadow-md hover:bg-indigo-700 transition-colors flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
        </svg>
        Save Changes
      </button>
    </div>
    
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>